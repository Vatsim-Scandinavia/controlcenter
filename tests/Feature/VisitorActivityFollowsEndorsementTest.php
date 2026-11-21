<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\Endorsement;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

/**
 * A Visitor's activity only counts in the areas their current Visiting
 * endorsement covers. Once the endorsement ends, their activity there must
 * stop granting access at once and must not be reactivated.
 */
class VisitorActivityFollowsEndorsementTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('app.mode', 'division');
        Config::set('app.owner_code', 'VATSCA');
        Setting::set('atcActivityRequirement', 10);
        Setting::set('atcActivityAllowReactivation', true);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function endingAttributes(): array
    {
        return [
            'revoked' => ['revoked'],
            'expired' => ['expired'],
        ];
    }

    #[Test]
    #[DataProvider('endingAttributes')]
    public function ending_a_visiting_endorsement_deactivates_activity_in_its_areas(string $endingAttribute): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        $activity = $this->createActivity($visitor, $area, active: true);

        $this->endVisiting($visitor, $endingAttribute);

        $this->assertFalse((bool) $activity->refresh()->atc_active);
        $this->assertFalse($visitor->fresh()->isAllowedToControlOnline($area));
    }

    #[Test]
    public function ending_one_visiting_endorsement_keeps_activity_in_areas_another_still_covers(): void
    {
        $endedArea = Area::factory()->create();
        $coveredArea = Area::factory()->create();
        $visitor = $this->createVisitor($endedArea);
        $this->grantVisitingEndorsement($visitor, $coveredArea);
        $endedActivity = $this->createActivity($visitor, $endedArea, active: true);
        $coveredActivity = $this->createActivity($visitor, $coveredArea, active: true);

        $endorsement = $visitor->endorsements()->whereHas('areas', fn (Builder $query): Builder => $query->where('areas.id', $endedArea->id))->first();
        $endorsement->forceFill(['revoked' => true])->save();

        $this->assertFalse((bool) $endedActivity->refresh()->atc_active);
        $this->assertTrue((bool) $coveredActivity->refresh()->atc_active);
    }

    #[Test]
    public function ending_a_members_visiting_endorsement_keeps_their_activity(): void
    {
        $area = Area::factory()->create();
        $member = $this->createVisitor($area, ['division' => 'VATSCA']);
        $activity = $this->createActivity($member, $area, active: true);

        $this->endVisiting($member, 'revoked');

        $this->assertTrue((bool) $activity->refresh()->atc_active);
    }

    #[Test]
    public function revoking_a_facility_endorsement_does_not_touch_activity(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        $activity = $this->createActivity($visitor, $area, active: true);
        $facility = Endorsement::factory()->create(['user_id' => $visitor->id, 'type' => 'FACILITY']);

        $facility->forceFill(['revoked' => true])->save();

        $this->assertTrue((bool) $activity->refresh()->atc_active);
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

    #[Test]
    #[DataProvider('activityModes')]
    public function reactivation_skips_a_former_visitor(bool $basedOnTotalHours): void
    {
        Setting::set('atcActivityBasedOnTotalHours', $basedOnTotalHours);
        $area = Area::factory()->create();
        $formerVisitor = $this->createVisitor($area, endorsementAttributes: ['expired' => true]);
        $activity = $this->createActivity($formerVisitor, $area, active: false);

        $this->artisan('update:atc:reactivate')->assertSuccessful();

        $this->assertFalse((bool) $activity->refresh()->atc_active);
    }

    #[Test]
    #[DataProvider('activityModes')]
    public function reactivation_still_reactivates_a_current_visitor_and_a_member(bool $basedOnTotalHours): void
    {
        Setting::set('atcActivityBasedOnTotalHours', $basedOnTotalHours);
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        $member = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'VATSCA']);
        $visitorActivity = $this->createActivity($visitor, $area, active: false);
        $memberActivity = $this->createActivity($member, $area, active: false);

        $this->artisan('update:atc:reactivate')->assertSuccessful();

        $this->assertTrue((bool) $visitorActivity->refresh()->atc_active);
        $this->assertTrue((bool) $memberActivity->refresh()->atc_active);
    }

    #[Test]
    public function total_hours_reactivation_only_reactivates_a_visitors_endorsed_areas(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', true);
        $endorsedArea = Area::factory()->create();
        $otherArea = Area::factory()->create();
        $visitor = $this->createVisitor($endorsedArea);
        $endorsedActivity = $this->createActivity($visitor, $endorsedArea, active: false);
        $otherActivity = $this->createActivity($visitor, $otherArea, active: false);

        $this->artisan('update:atc:reactivate')->assertSuccessful();

        $this->assertTrue((bool) $endorsedActivity->refresh()->atc_active);
        $this->assertFalse((bool) $otherActivity->refresh()->atc_active);
    }

    #[Test]
    public function replacing_a_visiting_endorsement_starts_the_grace_period_in_each_new_area(): void
    {
        $this->freezeSecond();
        Setting::set('atcActivityAllowReactivation', false);
        Setting::set('atcActivityBasedOnTotalHours', false);
        $keptArea = Area::factory()->create();
        $newArea = Area::factory()->create();
        $visitor = $this->createVisitor($keptArea);
        $this->createActivity($visitor, $keptArea, active: true);
        $director = $this->createDirector();

        $this->actingAs($director)
            ->get(route('endorsements.delete', $visitor->endorsements()->first()->id))
            ->assertRedirect();
        $this->assertFalse(AtcActivity::where('user_id', $visitor->id)->value('atc_active'));

        $this->storeVisitingEndorsement($director, $visitor, [$keptArea, $newArea]);

        $activities = AtcActivity::where('user_id', $visitor->id)->get();
        $this->assertEqualsCanonicalizing([$keptArea->id, $newArea->id], $activities->pluck('area_id')->all());
        foreach ($activities as $activity) {
            $this->assertTrue($activity->atc_active);
            $this->assertTrue($activity->start_of_grace_period->equalTo(AtcActivity::visitorGracePeriodStart()));
        }
        $this->assertEquals(0, $activities->firstWhere('area_id', $newArea->id)->hours);
        $visitor = $visitor->fresh();
        $this->assertTrue($visitor->isAllowedToControlOnline($keptArea));
        $this->assertTrue($visitor->isAllowedToControlOnline($newArea));
    }

    #[Test]
    public function a_returning_visitors_old_inactive_row_is_reactivated_with_a_grace_period(): void
    {
        $this->freezeSecond();
        Setting::set('atcActivityBasedOnTotalHours', false);
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area, endorsementAttributes: ['expired' => true]);
        $activity = AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'hours' => 2, 'atc_active' => false]);

        $this->storeVisitingEndorsement($this->createDirector(), $visitor, [$area]);

        $activity->refresh();
        $this->assertTrue($activity->atc_active);
        $this->assertEquals(2, $activity->hours);
        $this->assertTrue($activity->start_of_grace_period->equalTo(AtcActivity::visitorGracePeriodStart()));
        $this->assertSame(1, AtcActivity::where('user_id', $visitor->id)->count());
        $this->assertTrue($visitor->fresh()->isAllowedToControlOnline($area));
    }

    #[Test]
    public function a_later_grace_period_start_is_kept_when_a_visiting_endorsement_is_created(): void
    {
        $this->freezeSecond();
        $area = Area::factory()->create();
        $visitor = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'ZZZZ']);
        $activity = AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'atc_active' => false, 'start_of_grace_period' => now()]);

        $this->storeVisitingEndorsement($this->createDirector(), $visitor, [$area]);

        $activity->refresh();
        $this->assertTrue($activity->atc_active);
        $this->assertTrue($activity->start_of_grace_period->equalTo(now()));
    }

    #[Test]
    public function creating_a_members_visiting_endorsement_does_not_start_a_grace_period(): void
    {
        $area = Area::factory()->create();
        $member = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'VATSCA']);

        $this->storeVisitingEndorsement($this->createDirector(), $member, [$area]);

        $this->assertFalse(AtcActivity::where('user_id', $member->id)->exists());
    }

    #[Test]
    public function creating_a_visiting_endorsement_for_an_observer_does_not_start_a_grace_period(): void
    {
        $area = Area::factory()->create();
        $observer = User::factory()->create(['rating' => VatsimRating::OBS, 'division' => 'ZZZZ']);

        $this->storeVisitingEndorsement($this->createDirector(), $observer, [$area]);

        $this->assertFalse(AtcActivity::where('user_id', $observer->id)->exists());
    }

    #[Test]
    public function a_failed_grace_period_start_does_not_leave_a_visiting_endorsement_behind(): void
    {
        $area = Area::factory()->create();
        $visitor = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'ZZZZ']);
        AtcActivity::saving(function (): never {
            throw new RuntimeException('Grace period start failed.');
        });

        $this->actingAs($this->createDirector())
            ->post(route('endorsements.store'), [
                'endorsementType' => 'VISITING',
                'user' => $visitor->id,
                'ratingGRP' => Rating::factory()->create()->id,
                'areas' => [$area->id],
            ])
            ->assertServerError();

        $this->assertFalse(Endorsement::where('user_id', $visitor->id)->exists());
        $this->assertDatabaseCount('area_endorsement', 0);
    }

    private function createDirector(): User
    {
        $director = User::factory()->create();
        $director->roleAssignments()->create(['role' => 'director', 'area_id' => null]);

        return $director;
    }

    /**
     * @param  array<int, Area>  $areas
     */
    private function storeVisitingEndorsement(User $actor, User $visitor, array $areas): void
    {
        $this->actingAs($actor)
            ->post(route('endorsements.store'), [
                'endorsementType' => 'VISITING',
                'user' => $visitor->id,
                'ratingGRP' => Rating::factory()->create()->id,
                'areas' => collect($areas)->pluck('id')->all(),
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();
    }

    private function createActivity(User $user, Area $area, bool $active): AtcActivity
    {
        return AtcActivity::create([
            'user_id' => $user->id,
            'area_id' => $area->id,
            'hours' => 40,
            'atc_active' => $active,
        ]);
    }

    private function endVisiting(User $user, string $endingAttribute): void
    {
        $user->endorsements()->where('type', 'VISITING')->first()->forceFill([$endingAttribute => true])->save();
    }
}
