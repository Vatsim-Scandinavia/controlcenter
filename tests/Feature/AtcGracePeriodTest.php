<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use App\Notifications\AtcSoonInactiveNotification;
use App\Notifications\InactivityNotification;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class AtcGracePeriodTest extends TestCase
{
    use CreatesVisitors, RefreshDatabase;

    private const MIGRATION = 'migrations/2026_12_16_234601_replace_start_of_grace_period_with_grace_until_on_atc_activities.php';

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('atcActivityGracePeriod', 12);
        Setting::set('atcActivityRequirement', 10);
    }

    private function createActivity(?CarbonInterface $graceUntil, float $hours = 0): AtcActivity
    {
        $user = User::factory()->member()->create(['rating' => VatsimRating::C1]);

        return AtcActivity::create([
            'user_id' => $user->id,
            'area_id' => Area::factory()->create()->id,
            'hours' => $hours,
            'atc_active' => true,
            'grace_until' => $graceUntil,
        ]);
    }

    #[Test]
    public function the_migration_backfills_grace_until_from_the_start_and_the_setting(): void
    {
        $this->freezeSecond();
        $migration = require database_path(self::MIGRATION);
        $migration->down();

        $user = User::factory()->create();
        $start = now()->subMonths(2);
        DB::table('atc_activities')->insert([
            ['user_id' => $user->id, 'area_id' => Area::factory()->create()->id, 'hours' => 0, 'start_of_grace_period' => $start, 'atc_active' => true],
            ['user_id' => $user->id, 'area_id' => Area::factory()->create()->id, 'hours' => 0, 'start_of_grace_period' => null, 'atc_active' => true],
        ]);

        $migration->up();

        $this->assertEqualsCanonicalizing(
            [$start->copy()->addMonths(12)->toDateTimeString(), null],
            AtcActivity::pluck('grace_until')->map(fn (?CarbonInterface $graceUntil): ?string => $graceUntil?->toDateTimeString())->all()
        );
    }

    #[Test]
    public function lowering_the_setting_does_not_shorten_a_running_grace_period(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', true);
        $activity = $this->createActivity(now()->addMonths(6));

        Setting::set('atcActivityGracePeriod', 1);

        $this->assertTrue($activity->user->isAtcActive());
    }

    #[Test]
    public function granting_a_grace_period_creates_a_missing_row_active_with_no_hours(): void
    {
        $this->freezeSecond();
        $user = User::factory()->create();
        $area = Area::factory()->create();

        $activity = AtcActivity::grantGracePeriod($user, $area, now()->addDays(30));

        $this->assertTrue($activity->fresh()->atc_active);
        $this->assertEquals(0, $activity->fresh()->hours);
        $this->assertTrue($activity->fresh()->grace_until->equalTo(now()->addDays(30)));
    }

    #[Test]
    public function granting_a_grace_period_reactivates_a_row_and_keeps_a_longer_one(): void
    {
        $this->freezeSecond();
        $longer = $this->createActivity(now()->addMonths(6), hours: 5);
        $shorter = $this->createActivity(now()->addDay());
        $longer->update(['atc_active' => false]);

        AtcActivity::grantGracePeriod($longer->user, $longer->area, now()->addDays(30));
        AtcActivity::grantGracePeriod($shorter->user, $shorter->area, now()->addDays(30));

        $this->assertTrue($longer->fresh()->atc_active);
        $this->assertEquals(5, $longer->fresh()->hours);
        $this->assertTrue($longer->fresh()->grace_until->equalTo(now()->addMonths(6)));
        $this->assertTrue($shorter->fresh()->grace_until->equalTo(now()->addDays(30)));
        $this->assertSame(2, AtcActivity::count());
    }

    /**
     * @return array<string, array{bool, string, bool}>
     */
    public static function inactivityCheckProvider(): array
    {
        return [
            'per area, in grace' => [false, '+1 day', true],
            'per area, grace ended' => [false, '-1 day', false],
            'total hours, in grace' => [true, '+1 day', true],
            'total hours, grace ended' => [true, '-1 day', false],
        ];
    }

    #[Test]
    #[DataProvider('inactivityCheckProvider')]
    public function the_inactivity_check_keeps_a_row_active_only_while_in_grace(bool $basedOnTotalHours, string $graceUntil, bool $expectedActive): void
    {
        Notification::fake();
        Setting::set('atcActivityBasedOnTotalHours', $basedOnTotalHours);
        $activity = $this->createActivity(now()->modify($graceUntil));

        $this->artisan('update:atc:activity')->assertSuccessful();

        $this->assertSame($expectedActive, $activity->refresh()->atc_active);
        $expectedActive
            ? Notification::assertNothingSent()
            : Notification::assertSentTo($activity->user, InactivityNotification::class);
    }

    /**
     * With a 12 month grace period the reminder starts when 7 months have
     * passed, so when 5 months or less are left.
     *
     * @return array<string, array{?string, bool}>
     */
    public static function reminderProvider(): array
    {
        return [
            'no grace period' => [null, true],
            '4 months left' => ['+4 months', true],
            '6 months left' => ['+6 months', false],
        ];
    }

    #[Test]
    #[DataProvider('reminderProvider')]
    public function the_inactivity_reminder_waits_until_most_of_the_grace_period_has_passed(?string $graceUntil, bool $expectReminder): void
    {
        Notification::fake();
        Setting::set('atcActivityInactivityReminder', 5);
        $activity = $this->createActivity($graceUntil === null ? null : now()->modify($graceUntil), hours: 1);

        $this->artisan('send:atcinactivityreminder')->assertSuccessful();

        $expectReminder
            ? Notification::assertSentTo($activity->user, AtcSoonInactiveNotification::class)
            : Notification::assertNothingSent();
    }

    #[Test]
    public function the_inactivity_reminder_skips_activity_that_no_longer_counts(): void
    {
        Notification::fake();
        Setting::set('atcActivityInactivityReminder', 5);
        $area = Area::factory()->create();
        $departedMember = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'ZZZZ', 'subdivision' => null]);
        $formerVisitor = $this->createVisitor($area, endorsementAttributes: ['revoked' => true]);

        foreach ([$departedMember, $formerVisitor] as $user) {
            AtcActivity::create(['user_id' => $user->id, 'area_id' => $area->id, 'hours' => 1, 'atc_active' => true]);
        }

        $this->artisan('send:atcinactivityreminder')->assertSuccessful();

        Notification::assertNothingSent();
    }
}
