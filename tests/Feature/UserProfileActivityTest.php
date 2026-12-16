<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesRoleAssignedUsers;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class UserProfileActivityTest extends TestCase
{
    use CreatesRoleAssignedUsers;
    use CreatesVisitors;
    use RefreshDatabase;

    private const ACTIVE = '<i class="fas fa-circle-check text-success"></i>';

    private const INACTIVE = '<i class="fas fa-circle-xmark text-danger"></i>';

    private const VISITING_BADGE = '<span class="badge bg-secondary">Visiting</span>';

    /**
     * A Visitor whose endorsement has a rating, as the profile lists it.
     */
    private function createRatedVisitor(Area $area): User
    {
        $visitor = $this->createVisitor($area);
        $visitor->endorsements()->first()->ratings()->attach(Rating::factory()->create());

        return $visitor;
    }

    private function getProfile(User $user): TestResponse
    {
        return $this->actingAs($this->admin())
            ->get(route('user.show', $user))
            ->assertOk();
    }

    #[Test]
    public function an_inactive_visitor_is_shown_as_inactive_and_visiting(): void
    {
        $visitor = $this->createRatedVisitor(Area::factory()->create());

        $this->getProfile($visitor)
            ->assertSee(self::INACTIVE, false)
            ->assertDontSee(self::ACTIVE, false)
            ->assertSee(self::VISITING_BADGE, false);
    }

    #[Test]
    public function an_active_visitor_is_shown_as_active_and_visiting(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', false);
        $area = Area::factory()->create();
        $visitor = $this->createRatedVisitor($area);
        AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'hours' => 40, 'atc_active' => true]);

        $this->getProfile($visitor)
            ->assertSee(self::ACTIVE, false)
            ->assertSee(self::VISITING_BADGE, false);
    }

    #[Test]
    public function a_visitor_keeps_the_visiting_badge_after_expiry_until_revoked(): void
    {
        $visitor = $this->createRatedVisitor(Area::factory()->create());
        $visitor->visitingEndorsements()->update(['expired' => true]);

        $this->getProfile($visitor)
            ->assertSee(self::INACTIVE, false)
            ->assertSee(self::VISITING_BADGE, false);

        $visitor->visitingEndorsements()->update(['revoked' => true]);

        $this->getProfile($visitor->fresh())->assertDontSee(self::VISITING_BADGE, false);
    }

    #[Test]
    public function an_active_member_has_no_visiting_badge(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', false);
        $member = User::factory()->member()->create();
        AtcActivity::create(['user_id' => $member->id, 'area_id' => Area::factory()->create()->id, 'hours' => 40, 'atc_active' => true]);

        $this->getProfile($member)
            ->assertSee(self::ACTIVE, false)
            ->assertDontSee(self::VISITING_BADGE, false);
    }

    #[Test]
    public function a_visitor_who_joined_the_division_has_no_visiting_badge(): void
    {
        $member = $this->createRatedVisitor(Area::factory()->create());
        $member->update(User::factory()->member()->make()->only(['division', 'subdivision']));

        $this->assertTrue($member->fresh()->isInDivision());
        $this->getProfile($member)->assertDontSee(self::VISITING_BADGE, false);
    }

    #[Test]
    public function in_per_area_mode_an_area_where_a_visitors_activity_does_not_count_is_shown_inactive(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', false);
        $endorsedArea = Area::factory()->create(['name' => 'Endorsed']);
        $otherArea = Area::factory()->create(['name' => 'Other']);
        $visitor = $this->createRatedVisitor($endorsedArea);
        AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $otherArea->id, 'hours' => 40, 'atc_active' => true]);

        $this->getProfile($visitor)
            ->assertSee(self::INACTIVE . ' 0 hours', false)
            ->assertSeeInOrder(['<i class="far fa-circle-xmark text-danger"></i>', 'Other: 40h'], false)
            ->assertDontSee('<i class="far fa-circle-check text-success"></i>', false);
    }
}
