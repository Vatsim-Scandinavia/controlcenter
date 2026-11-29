<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use App\Notifications\InactivityNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class SeedVisitorGracePeriodActivityMigrationTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    private function runMigration(): void
    {
        (require database_path('migrations/2026_11_21_231120_seed_grace_period_activity_for_current_visitors.php'))->up();
    }

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('app.mode', 'division');
        Config::set('app.owner_code', 'VATSCA');
    }

    #[Test]
    public function a_current_visitor_gets_an_active_30_day_grace_period_row_in_each_endorsed_area(): void
    {
        $this->freezeSecond();
        Setting::set('atcActivityGracePeriod', 12);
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
            $this->assertTrue($activity->start_of_grace_period->equalTo(now()->subMonths(12)->addDays(30)));
        }
        $this->assertTrue($visitor->isAllowedToControlOnline($endorsedAreas->first()));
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
    public function the_seeded_grace_period_ends_after_30_days(int $daysLater, bool $expectedActive): void
    {
        Notification::fake();
        Setting::set('atcActivityGracePeriod', 12);
        Setting::set('atcActivityRequirement', 10);
        Setting::set('atcActivityBasedOnTotalHours', false);
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);

        $this->runMigration();
        $this->travel($daysLater)->days();
        $this->artisan('update:atc:activity')->assertExitCode(0);

        $this->assertSame($expectedActive, AtcActivity::where('user_id', $visitor->id)->value('atc_active') == true);
        $expectedActive
            ? Notification::assertNotSentTo($visitor, InactivityNotification::class)
            : Notification::assertSentTo($visitor, InactivityNotification::class);
    }

    #[Test]
    public function an_existing_inactive_row_is_reactivated_with_a_30_day_grace_period(): void
    {
        $this->freezeSecond();
        Setting::set('atcActivityGracePeriod', 12);
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'hours' => 3, 'atc_active' => false]);

        $this->runMigration();

        $activities = AtcActivity::where('user_id', $visitor->id)->get();
        $this->assertCount(1, $activities);
        $this->assertTrue($activities->first()->atc_active);
        $this->assertTrue($activities->first()->start_of_grace_period->equalTo(now()->subMonths(12)->addDays(30)));
        $this->assertEquals(3, $activities->first()->hours);
    }

    #[Test]
    public function an_existing_longer_grace_period_is_reset_to_30_days(): void
    {
        $this->freezeSecond();
        Setting::set('atcActivityGracePeriod', 12);
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'atc_active' => true, 'start_of_grace_period' => now()]);

        $this->runMigration();

        $this->assertTrue(AtcActivity::where('user_id', $visitor->id)->first()->start_of_grace_period->equalTo(now()->subMonths(12)->addDays(30)));
    }

    #[Test]
    public function a_division_member_with_a_visiting_endorsement_is_not_seeded(): void
    {
        $area = Area::factory()->create();
        $member = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'VATSCA']);
        $this->grantVisitingEndorsement($member, $area);

        $this->runMigration();

        $this->assertFalse(AtcActivity::where('user_id', $member->id)->exists());
    }

    /**
     * @return array<string, array{VatsimRating, array<string, mixed>}>
     */
    public static function nonCurrentVisitorProvider(): array
    {
        return [
            'revoked endorsement' => [VatsimRating::C1, ['revoked' => true]],
            'expired endorsement' => [VatsimRating::C1, ['expired' => true]],
            'non-visiting endorsement' => [VatsimRating::C1, ['type' => 'EXAMINER']],
            'rated below S1' => [VatsimRating::OBS, []],
        ];
    }

    /**
     * @param  array<string, mixed>  $endorsementAttributes
     */
    #[Test]
    #[DataProvider('nonCurrentVisitorProvider')]
    public function no_row_is_seeded_for_a_user_who_is_not_a_current_rated_visitor(VatsimRating $rating, array $endorsementAttributes): void
    {
        $area = Area::factory()->create();
        $user = $this->createVisitor($area, ['rating' => $rating], $endorsementAttributes);

        $this->runMigration();

        $this->assertFalse(AtcActivity::where('user_id', $user->id)->exists());
    }

    #[Test]
    public function running_the_migration_twice_does_not_duplicate_rows(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);

        $this->runMigration();
        $this->runMigration();

        $this->assertSame(1, AtcActivity::where('user_id', $visitor->id)->count());
    }
}
