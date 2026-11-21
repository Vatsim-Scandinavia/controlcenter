<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class RosterVisitorStatusTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('atcActivityBasedOnTotalHours', false);
    }

    #[Test]
    public function an_active_visitor_is_shown_as_active_and_visiting(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        $this->createActivity($visitor, $area, active: true);

        $this->getRoster($area)
            ->assertSee($visitor->name)
            ->assertSee('bg-success', false)
            ->assertSee('<i class="far fa-check-circle"></i> Visiting', false);
    }

    #[Test]
    public function an_inactive_visitor_is_shown_as_inactive_and_visiting(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        $this->createActivity($visitor, $area, active: false);

        $this->getRoster($area)
            ->assertSee($visitor->name)
            ->assertDontSee('bg-success', false)
            ->assertSee('<i class="fas fa-times-circle"></i> Visiting<span class="d-none">Inactive</span>', false);
    }

    #[Test]
    public function a_visitor_with_an_expired_endorsement_is_shown_as_inactive_and_visiting(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area, endorsementAttributes: ['expired' => true]);

        $this->getRoster($area)
            ->assertSee($visitor->name)
            ->assertDontSee('bg-success', false)
            ->assertSee('<i class="fas fa-times-circle"></i> Visiting<span class="d-none">Inactive</span>', false);
    }

    #[Test]
    public function an_active_member_is_shown_as_active_without_the_visiting_label(): void
    {
        $area = Area::factory()->create();
        $member = User::factory()->create();
        $this->createActivity($member, $area, active: true);

        $this->getRoster($area)
            ->assertSee($member->name)
            ->assertSee('<i class="fas fa-check-circle"></i><span class="d-none">Yes</span>', false)
            ->assertDontSee('</i> Visiting', false);
    }

    #[Test]
    public function a_member_with_a_visiting_endorsement_in_another_area_has_no_visiting_label(): void
    {
        $area = Area::factory()->create();
        $member = $this->createVisitor(Area::factory()->create(), ['division' => 'VATSCA']);
        $this->createActivity($member, $area, active: true);

        $this->getRoster($area)
            ->assertSee($member->name)
            ->assertSee('<i class="fas fa-check-circle"></i><span class="d-none">Yes</span>', false)
            ->assertDontSee('</i> Visiting', false);
    }

    #[Test]
    public function a_visitor_with_an_expired_endorsement_is_inactive_on_that_roster_while_active_in_another_area(): void
    {
        $endedArea = Area::factory()->create();
        $activeArea = Area::factory()->create();
        $visitor = $this->createVisitor($endedArea, endorsementAttributes: ['expired' => true]);
        $this->grantVisitingEndorsement($visitor, $activeArea);
        $this->createActivity($visitor, $endedArea, active: false);
        $this->createActivity($visitor, $activeArea, active: true);

        $this->getRoster($endedArea)
            ->assertSee($visitor->name)
            ->assertDontSee('bg-success', false)
            ->assertSee('<i class="fas fa-times-circle"></i> Visiting<span class="d-none">Inactive</span>', false);
    }

    #[Test]
    public function an_active_visitor_shows_their_hours_in_the_period(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        $this->createActivity($visitor, $area, active: true, hoursInPeriod: 37);

        $this->getRoster($area)
            ->assertSee($visitor->name)
            ->assertSee('<span data-sort="37">37 h</span>', false);
    }

    #[Test]
    public function the_roster_query_count_does_not_grow_with_rows(): void
    {
        $area = Area::factory()->create();
        $this->createRosterRows($area);
        $queriesForOneSet = $this->countRosterQueries($area);

        $this->createRosterRows($area);
        $this->createRosterRows($area);

        $this->assertSame($queriesForOneSet, $this->countRosterQueries($area));
    }

    /**
     * Adds an active Member, an active Visitor and an inactive Visitor to the roster.
     */
    private function createRosterRows(Area $area): void
    {
        $this->createActivity(User::factory()->create(), $area, active: true);
        $this->createActivity($this->createVisitor($area), $area, active: true);
        $this->createActivity($this->createVisitor($area), $area, active: false);
    }

    private function countRosterQueries(Area $area): int
    {
        $viewer = User::factory()->create();
        $this->actingAs($viewer);
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->get(route('roster', $area))->assertOk();

        DB::disableQueryLog();

        return count(DB::getQueryLog());
    }

    private function createActivity(User $user, Area $area, bool $active, float $hoursInPeriod = 0): void
    {
        AtcActivity::create([
            'user_id' => $user->id,
            'area_id' => $area->id,
            'atc_active' => $active,
            'hours' => $active ? 40 : 0,
            'hours_in_period' => $hoursInPeriod,
        ]);
    }

    private function getRoster(Area $area): TestResponse
    {
        return $this->actingAs(User::factory()->create())
            ->get(route('roster', $area))
            ->assertOk();
    }
}
