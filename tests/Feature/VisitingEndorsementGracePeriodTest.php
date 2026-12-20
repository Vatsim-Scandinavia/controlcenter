<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\Endorsement;
use App\Models\Rating;
use App\Models\User;
use App\Models\VisitingEndorsement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

/**
 * Creating a Visiting endorsement starts the Visitor grace period in each
 * area it covers.
 */
class VisitingEndorsementGracePeriodTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('atcActivityBasedOnTotalHours', false);
    }

    private function createDirector(): User
    {
        $director = User::factory()->create();
        $director->roleAssignments()->create(['role' => 'director', 'area_id' => null]);

        return $director;
    }

    private function createOutsider(VatsimRating $rating = VatsimRating::C1): User
    {
        return User::factory()->create(['rating' => $rating, 'division' => 'ZZZZ', 'subdivision' => null]);
    }

    /**
     * @param  array<int, Area>  $areas
     */
    private function storeVisitingEndorsement(User $visitor, array $areas): void
    {
        $this->actingAs($this->createDirector())
            ->post(route('endorsements.store'), [
                'endorsementType' => VisitingEndorsement::TYPE,
                'user' => $visitor->id,
                'ratingGRP' => Rating::factory()->create()->id,
                'areas' => collect($areas)->pluck('id')->all(),
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();
    }

    #[Test]
    public function a_new_visitor_gets_30_days_of_grace_in_each_endorsed_area(): void
    {
        $this->freezeSecond();
        $areas = Area::factory()->count(2)->create();
        $otherArea = Area::factory()->create();
        $visitor = $this->createOutsider();

        $this->storeVisitingEndorsement($visitor, $areas->all());

        $activities = AtcActivity::where('user_id', $visitor->id)->get();
        $this->assertEqualsCanonicalizing($areas->pluck('id')->all(), $activities->pluck('area_id')->all());
        foreach ($activities as $activity) {
            $this->assertTrue($activity->atc_active);
            $this->assertTrue($activity->grace_until->equalTo(now()->addDays(30)));
        }
        $visitor = $visitor->fresh();
        $this->assertTrue($visitor->isAtcActive($areas->first()));
        $this->assertFalse($visitor->isAtcActive($otherArea));
    }

    #[Test]
    public function replacing_a_visiting_endorsement_starts_the_grace_period_in_each_new_area(): void
    {
        $this->freezeSecond();
        $keptArea = Area::factory()->create();
        $newArea = Area::factory()->create();
        $visitor = $this->createVisitor($keptArea);
        AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $keptArea->id, 'hours' => 40, 'atc_active' => true]);

        $this->actingAs($this->createDirector())
            ->get(route('endorsements.delete', $visitor->endorsements()->first()->id))
            ->assertRedirect();
        $this->assertFalse($visitor->fresh()->isAtcActive($keptArea));

        $this->storeVisitingEndorsement($visitor, [$keptArea, $newArea]);

        $activities = AtcActivity::where('user_id', $visitor->id)->get()->keyBy('area_id');
        $this->assertEqualsCanonicalizing([$keptArea->id, $newArea->id], $activities->keys()->all());
        $this->assertEquals(40, $activities[$keptArea->id]->hours);
        $this->assertTrue($activities[$newArea->id]->grace_until->equalTo(now()->addDays(30)));
        $visitor = $visitor->fresh();
        $this->assertTrue($visitor->isAtcActive($keptArea));
        $this->assertTrue($visitor->isAtcActive($newArea));
    }

    #[Test]
    public function a_returning_visitors_old_inactive_row_is_reactivated_with_grace(): void
    {
        $this->freezeSecond();
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area, endorsementAttributes: ['expired' => true]);
        $activity = AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'hours' => 2, 'atc_active' => false]);

        $this->storeVisitingEndorsement($visitor, [$area]);

        $activity->refresh();
        $this->assertTrue($activity->atc_active);
        $this->assertEquals(2, $activity->hours);
        $this->assertTrue($activity->grace_until->equalTo(now()->addDays(30)));
        $this->assertTrue($visitor->fresh()->isAtcActive($area));
    }

    #[Test]
    public function a_longer_grace_period_is_kept(): void
    {
        $this->freezeSecond();
        $area = Area::factory()->create();
        $visitor = $this->createOutsider();
        $activity = AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'atc_active' => false, 'grace_until' => now()->addMonths(6)]);

        $this->storeVisitingEndorsement($visitor, [$area]);

        $activity->refresh();
        $this->assertTrue($activity->atc_active);
        $this->assertTrue($activity->grace_until->equalTo(now()->addMonths(6)));
    }

    #[Test]
    public function a_member_or_observer_gets_no_grace_period(): void
    {
        $area = Area::factory()->create();
        $member = User::factory()->member()->create(['rating' => VatsimRating::C1]);
        $observer = $this->createOutsider(VatsimRating::OBS);

        $this->storeVisitingEndorsement($member, [$area]);
        $this->storeVisitingEndorsement($observer, [$area]);

        $this->assertFalse(AtcActivity::whereIn('user_id', [$member->id, $observer->id])->exists());
    }

    #[Test]
    public function a_failed_grace_period_does_not_leave_a_visiting_endorsement_behind(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createOutsider();
        AtcActivity::saving(function (): never {
            throw new RuntimeException('Grace period failed.');
        });
        AtcActivity::creating(function (): never {
            throw new RuntimeException('Grace period failed.');
        });

        $this->actingAs($this->createDirector())
            ->post(route('endorsements.store'), [
                'endorsementType' => VisitingEndorsement::TYPE,
                'user' => $visitor->id,
                'ratingGRP' => Rating::factory()->create()->id,
                'areas' => [$area->id],
            ])
            ->assertServerError();

        $this->assertFalse(Endorsement::where('user_id', $visitor->id)->exists());
        $this->assertDatabaseCount('area_endorsement', 0);
    }
}
