<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use App\Notifications\InactivityNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

/**
 * The inactivity check and reactivation only judge rows that count, so a
 * Visitor's hours outside their endorsed areas and a departed member's rows
 * neither keep anyone active nor trigger notifications.
 */
class InactivityCheckAndReactivationTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
        Setting::set('atcActivityRequirement', 10);
        Setting::set('atcActivityAllowReactivation', true);
    }

    /**
     * @return array<string, array{bool}>
     */
    public static function activityModes(): array
    {
        return [
            'per area' => [false],
            'total hours' => [true],
        ];
    }

    private function createActivity(User $user, Area $area, bool $active, float $hours): AtcActivity
    {
        return AtcActivity::create([
            'user_id' => $user->id,
            'area_id' => $area->id,
            'hours' => $hours,
            'atc_active' => $active,
        ]);
    }

    #[Test]
    public function hours_outside_a_visitors_endorsed_area_do_not_keep_them_active(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', true);
        $endorsedArea = Area::factory()->create();
        $otherArea = Area::factory()->create();
        $visitor = $this->createVisitor($endorsedArea);
        $endorsedActivity = $this->createActivity($visitor, $endorsedArea, active: true, hours: 2);
        $otherActivity = $this->createActivity($visitor, $otherArea, active: true, hours: 40);

        $this->artisan('update:atc:activity')->assertSuccessful();

        $this->assertFalse($endorsedActivity->refresh()->atc_active);
        $this->assertTrue($otherActivity->refresh()->atc_active, 'Rows that do not count are left alone');
        $this->assertFalse($visitor->fresh()->isAtcActive());
        Notification::assertSentToTimes($visitor, InactivityNotification::class, 1);
    }

    #[Test]
    public function reactivation_does_not_undo_the_inactivity_check_with_hours_that_do_not_count(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', true);
        $endorsedArea = Area::factory()->create();
        $visitor = $this->createVisitor($endorsedArea);
        $endorsedActivity = $this->createActivity($visitor, $endorsedArea, active: true, hours: 2);
        $this->createActivity($visitor, Area::factory()->create(), active: true, hours: 40);

        $this->artisan('update:atc:activity')->assertSuccessful();
        $this->artisan('update:atc:reactivate')->assertSuccessful();
        $this->artisan('update:atc:activity')->assertSuccessful();

        $this->assertFalse($endorsedActivity->refresh()->atc_active);
        Notification::assertSentToTimes($visitor, InactivityNotification::class, 1);
    }

    #[Test]
    #[DataProvider('activityModes')]
    public function a_user_who_left_the_division_is_not_checked_or_notified(bool $basedOnTotalHours): void
    {
        Setting::set('atcActivityBasedOnTotalHours', $basedOnTotalHours);
        $departed = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'ZZZZ', 'subdivision' => null]);
        $activity = $this->createActivity($departed, Area::factory()->create(), active: true, hours: 0);

        $this->artisan('update:atc:activity')->assertSuccessful();

        $this->assertTrue($activity->refresh()->atc_active);
        $this->assertFalse($departed->isAtcActive());
        Notification::assertNothingSent();
    }

    #[Test]
    #[DataProvider('activityModes')]
    public function reactivation_does_not_make_a_former_visitor_active(bool $basedOnTotalHours): void
    {
        Setting::set('atcActivityBasedOnTotalHours', $basedOnTotalHours);
        $area = Area::factory()->create();
        $formerVisitor = $this->createVisitor($area, endorsementAttributes: ['expired' => true]);
        $activity = $this->createActivity($formerVisitor, $area, active: false, hours: 40);

        $this->artisan('update:atc:reactivate')->assertSuccessful();

        $this->assertFalse($activity->refresh()->atc_active);
        $formerVisitor = $formerVisitor->fresh();
        $this->assertFalse($formerVisitor->isAtcActive($area));
        $this->assertFalse($formerVisitor->isAllowedToControlOnline($area));
    }

    #[Test]
    #[DataProvider('activityModes')]
    public function reactivation_reactivates_a_current_visitor_and_a_member(bool $basedOnTotalHours): void
    {
        Setting::set('atcActivityBasedOnTotalHours', $basedOnTotalHours);
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        $member = User::factory()->member()->create(['rating' => VatsimRating::C1]);
        $visitorActivity = $this->createActivity($visitor, $area, active: false, hours: 40);
        $memberActivity = $this->createActivity($member, $area, active: false, hours: 40);
        $unendorsedActivity = $this->createActivity($visitor, Area::factory()->create(), active: false, hours: 0);

        $this->artisan('update:atc:reactivate')->assertSuccessful();

        $this->assertFalse($unendorsedActivity->refresh()->atc_active);
        $this->assertTrue($visitorActivity->refresh()->atc_active);
        $this->assertTrue($memberActivity->refresh()->atc_active);
        $this->assertTrue($visitor->fresh()->isAtcActive($area));
        $this->assertTrue($member->fresh()->isAtcActive($area));
    }

    #[Test]
    public function total_hours_reactivation_only_counts_hours_in_a_visitors_endorsed_areas(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', true);
        $endorsedArea = Area::factory()->create();
        $visitor = $this->createVisitor($endorsedArea);
        $endorsedActivity = $this->createActivity($visitor, $endorsedArea, active: false, hours: 2);
        $this->createActivity($visitor, Area::factory()->create(), active: false, hours: 40);

        $this->artisan('update:atc:reactivate')->assertSuccessful();

        $this->assertFalse($endorsedActivity->refresh()->atc_active);
    }

    #[Test]
    public function reactivation_and_activity_checks_share_defaults_when_the_settings_are_unset(): void
    {
        Setting::forget('atcActivityBasedOnTotalHours');
        Setting::forget('atcActivityRequirement');
        $area = Area::factory()->create();
        $member = User::factory()->member()->create(['rating' => VatsimRating::C1]);
        $activity = $this->createActivity($member, $area, active: false, hours: 2);

        $this->artisan('update:atc:reactivate')->assertSuccessful();

        $this->assertFalse($activity->refresh()->atc_active);
        $this->assertFalse($member->fresh()->isAtcActive($area));
    }
}
