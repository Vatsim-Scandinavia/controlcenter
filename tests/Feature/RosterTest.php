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

class RosterTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    private const ACTIVE_VISITOR = '<i class="far fa-check-circle"></i> Visiting';

    private const INACTIVE_VISITOR = '<i class="fas fa-times-circle"></i> Visiting<span class="d-none">Inactive</span>';

    private const ACTIVE_MEMBER = '<i class="fas fa-check-circle"></i><span class="d-none">Yes</span>';

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('atcActivityBasedOnTotalHours', false);
    }

    private function createActivity(User $user, Area $area, bool $active, float $hoursInPeriod = 0): void
    {
        AtcActivity::create([
            'user_id' => $user->id,
            'area_id' => $area->id,
            'atc_active' => $active,
            'hours' => $active ? 40 : 0,
            'hours_in_period' => $hoursInPeriod,
            'last_online' => now()->subDays(2),
        ]);
    }

    private function getRoster(Area $area): TestResponse
    {
        return $this->actingAs(User::factory()->create())
            ->get(route('roster', $area))
            ->assertOk();
    }

    #[Test]
    public function an_active_member_is_listed_with_the_areas_hours(): void
    {
        $area = Area::factory()->create();
        $member = User::factory()->member()->create();
        $this->createActivity($member, $area, active: true, hoursInPeriod: 37);

        $this->getRoster($area)
            ->assertSee($member->name)
            ->assertSee(self::ACTIVE_MEMBER, false)
            ->assertSee('<span data-sort="37">37 h</span>', false)
            ->assertSee('2 days ago')
            ->assertDontSee('</i> Visiting', false);
    }

    #[Test]
    public function members_without_an_active_row_in_the_area_are_not_listed(): void
    {
        $area = Area::factory()->create();
        $inactive = User::factory()->member()->create();
        $this->createActivity($inactive, $area, active: false);
        $elsewhere = User::factory()->member()->create();
        $this->createActivity($elsewhere, Area::factory()->create(), active: true);
        $departed = User::factory()->create(['division' => 'ZZZZ', 'subdivision' => null]);
        $this->createActivity($departed, $area, active: true);

        $this->getRoster($area)
            ->assertDontSee($inactive->name)
            ->assertDontSee($elsewhere->name)
            ->assertDontSee($departed->name);
    }

    #[Test]
    public function an_active_visitor_is_shown_as_active_and_visiting(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        $this->createActivity($visitor, $area, active: true, hoursInPeriod: 12);

        $this->getRoster($area)
            ->assertSee($visitor->name)
            ->assertSee('bg-success', false)
            ->assertSee(self::ACTIVE_VISITOR, false)
            ->assertSee('<span data-sort="12">12 h</span>', false);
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
            ->assertSee(self::INACTIVE_VISITOR, false);
    }

    #[Test]
    public function a_visitor_with_an_expired_endorsement_is_listed_as_inactive_and_visiting(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area, endorsementAttributes: ['expired' => true]);
        $this->createActivity($visitor, $area, active: true);

        $this->getRoster($area)
            ->assertSee($visitor->name)
            ->assertDontSee('bg-success', false)
            ->assertSee(self::INACTIVE_VISITOR, false);
    }

    #[Test]
    public function a_visitor_with_a_revoked_endorsement_is_not_listed(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area, endorsementAttributes: ['revoked' => true]);
        $this->createActivity($visitor, $area, active: true);

        $this->getRoster($area)->assertDontSee($visitor->name);
    }

    #[Test]
    public function a_visitor_is_inactive_on_the_roster_of_an_area_whose_endorsement_expired(): void
    {
        $endedArea = Area::factory()->create();
        $activeArea = Area::factory()->create();
        $visitor = $this->createVisitor($endedArea, endorsementAttributes: ['expired' => true]);
        $this->grantVisitingEndorsement($visitor, $activeArea);
        $this->createActivity($visitor, $endedArea, active: true);
        $this->createActivity($visitor, $activeArea, active: true);

        $this->getRoster($endedArea)->assertSee(self::INACTIVE_VISITOR, false);
        $this->getRoster($activeArea)->assertSee(self::ACTIVE_VISITOR, false);
    }

    #[Test]
    public function a_member_with_a_visiting_endorsement_in_another_area_has_no_visiting_label(): void
    {
        $area = Area::factory()->create();
        $member = $this->createVisitor(Area::factory()->create(), User::factory()->member()->make()->only(config('app.mode')));
        $this->createActivity($member, $area, active: true);

        $this->getRoster($area)
            ->assertSee($member->name)
            ->assertSee(self::ACTIVE_MEMBER, false)
            ->assertDontSee('</i> Visiting', false);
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
        $this->createActivity(User::factory()->member()->create(), $area, active: true);
        $this->createActivity($this->createVisitor($area), $area, active: true);
        $this->createActivity($this->createVisitor($area), $area, active: false);
    }

    private function countRosterQueries(Area $area): int
    {
        $this->actingAs(User::factory()->create());
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->get(route('roster', $area))->assertOk();

        DB::disableQueryLog();

        return count(DB::getQueryLog());
    }
}
