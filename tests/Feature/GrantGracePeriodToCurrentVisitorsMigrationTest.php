<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\Endorsement;
use App\Models\User;
use App\Notifications\InactivityNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class GrantGracePeriodToCurrentVisitorsMigrationTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('app.mode', 'subdivision');
        Config::set('app.owner_code', 'SCA');
        Setting::set('trainingSubDivisions', 'SCA,ABC');
    }

    private function runMigration(): void
    {
        (require database_path('migrations/2026_12_16_235637_grant_grace_period_to_current_visitors.php'))->up();
    }

    #[Test]
    public function a_current_visitor_gets_an_active_row_with_30_days_of_grace_in_each_endorsed_area(): void
    {
        $this->freezeSecond();
        $endorsedAreas = Area::factory()->count(2)->create();
        $otherArea = Area::factory()->create();
        $visitor = $this->createVisitor($endorsedAreas);

        $this->runMigration();

        $activities = AtcActivity::where('user_id', $visitor->id)->get();
        $this->assertEqualsCanonicalizing($endorsedAreas->pluck('id')->all(), $activities->pluck('area_id')->all());
        $this->assertFalse($activities->contains('area_id', $otherArea->id));
        foreach ($activities as $activity) {
            $this->assertTrue($activity->atc_active);
            $this->assertEquals(0, $activity->hours);
            $this->assertTrue($activity->grace_until->equalTo(now()->addDays(30)));
        }
        $this->assertTrue($visitor->isAtcActive($endorsedAreas->first()));
    }

    /**
     * @return array<string, array{int, bool}>
     */
    public static function graceExpiryProvider(): array
    {
        return [
            'still active after 29 days' => [29, true],
            'inactive after 31 days' => [31, false],
        ];
    }

    #[Test]
    #[DataProvider('graceExpiryProvider')]
    public function the_grace_period_ends_after_30_days(int $daysLater, bool $expectedActive): void
    {
        Notification::fake();
        Setting::set('atcActivityRequirement', 10);
        Setting::set('atcActivityBasedOnTotalHours', false);
        $visitor = $this->createVisitor(Area::factory()->create());

        $this->runMigration();
        $this->travel($daysLater)->days();
        $this->artisan('update:atc:activity')->assertSuccessful();

        $this->assertSame($expectedActive, $visitor->fresh()->isAtcActive());
        $expectedActive
            ? Notification::assertNotSentTo($visitor, InactivityNotification::class)
            : Notification::assertSentTo($visitor, InactivityNotification::class);
    }

    #[Test]
    public function an_existing_inactive_row_is_reactivated_and_keeps_its_hours(): void
    {
        $this->freezeSecond();
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'hours' => 3, 'atc_active' => false]);

        $this->runMigration();

        $activity = AtcActivity::where('user_id', $visitor->id)->sole();
        $this->assertTrue($activity->atc_active);
        $this->assertEquals(3, $activity->hours);
        $this->assertTrue($activity->grace_until->equalTo(now()->addDays(30)));
    }

    #[Test]
    public function a_longer_grace_period_is_kept(): void
    {
        $this->freezeSecond();
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'atc_active' => true, 'grace_until' => now()->addMonths(6)]);

        $this->runMigration();

        $this->assertTrue(AtcActivity::where('user_id', $visitor->id)->sole()->grace_until->equalTo(now()->addMonths(6)));
    }

    /**
     * @return array<string, array{array<string, mixed>, array<string, mixed>}>
     */
    public static function notAVisitorProvider(): array
    {
        return [
            'member' => [['subdivision' => 'SCA'], []],
            'accepted subdivision' => [['subdivision' => 'ABC'], []],
            'rated below S1' => [['rating' => VatsimRating::OBS], []],
            'revoked endorsement' => [[], ['revoked' => true]],
            'expired endorsement' => [[], ['expired' => true]],
        ];
    }

    /**
     * @param  array<string, mixed>  $userAttributes
     * @param  array<string, mixed>  $endorsementAttributes
     */
    #[Test]
    #[DataProvider('notAVisitorProvider')]
    public function no_row_is_granted_to_a_user_who_is_not_a_current_visitor(array $userAttributes, array $endorsementAttributes): void
    {
        $user = $this->createVisitor(Area::factory()->create(), $userAttributes, $endorsementAttributes);

        $this->runMigration();

        $this->assertFalse(AtcActivity::where('user_id', $user->id)->exists());
    }

    #[Test]
    public function no_row_is_granted_for_another_endorsement_type(): void
    {
        $area = Area::factory()->create();
        $user = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'ZZZZ', 'subdivision' => null]);
        Endorsement::factory()->create(['user_id' => $user->id, 'type' => 'EXAMINER', 'revoked' => false, 'expired' => false])->areas()->attach($area->id);

        $this->runMigration();

        $this->assertFalse(AtcActivity::where('user_id', $user->id)->exists());
    }

    #[Test]
    public function running_the_migration_twice_keeps_one_row(): void
    {
        $visitor = $this->createVisitor(Area::factory()->create());

        $this->runMigration();
        $this->runMigration();

        $this->assertSame(1, AtcActivity::where('user_id', $visitor->id)->count());
    }
}
