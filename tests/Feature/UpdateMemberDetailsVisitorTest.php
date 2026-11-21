<?php

namespace Tests\Feature;

use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

/**
 * A Visitor is not in the owning division, so the "users who left division"
 * sweep in update:member:details would otherwise deactivate them the night
 * after UpdateAtcHours activated them.
 */
class UpdateMemberDetailsVisitorTest extends TestCase
{
    use CreatesVisitors;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('app.mode', 'division');
        Config::set('app.owner_code', 'VATSCA');
    }

    private function makeControllerOutsideDivision(): User
    {
        return User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'VATEUD']);
    }

    private function makeActiveActivity(User $user, Area $area): AtcActivity
    {
        return AtcActivity::create([
            'user_id' => $user->id,
            'area_id' => $area->id,
            'hours' => 10,
            'atc_active' => true,
        ]);
    }

    #[Test]
    public function a_visitor_keeps_their_active_atc_activity(): void
    {
        $area = Area::factory()->create();
        $visitor = $this->makeControllerOutsideDivision();
        $this->grantVisitingEndorsement($visitor, $area);
        $activity = $this->makeActiveActivity($visitor, $area);

        $this->artisan('update:member:details')->assertSuccessful();

        $this->assertTrue((bool) $activity->refresh()->atc_active);
    }

    #[Test]
    public function a_visitors_activity_outside_their_endorsed_areas_is_deactivated(): void
    {
        $endorsedArea = Area::factory()->create();
        $otherArea = Area::factory()->create();
        $visitor = $this->makeControllerOutsideDivision();
        $this->grantVisitingEndorsement($visitor, $endorsedArea);
        $endorsedActivity = $this->makeActiveActivity($visitor, $endorsedArea);
        $otherActivity = $this->makeActiveActivity($visitor, $otherArea);

        $this->artisan('update:member:details')->assertSuccessful();

        $this->assertTrue((bool) $endorsedActivity->refresh()->atc_active);
        $this->assertFalse((bool) $otherActivity->refresh()->atc_active);
    }

    #[Test]
    public function a_controller_without_a_visiting_endorsement_who_left_the_division_is_still_deactivated(): void
    {
        $area = Area::factory()->create();
        $departedMember = $this->makeControllerOutsideDivision();
        $activity = $this->makeActiveActivity($departedMember, $area);

        $this->artisan('update:member:details')->assertSuccessful();

        $this->assertFalse((bool) $activity->refresh()->atc_active);
    }

    /**
     * Adds an active controller outside the division too, as the sweep only
     * narrows by user id when it has a real target.
     */
    #[Test]
    public function a_member_still_in_the_division_keeps_their_active_atc_activity(): void
    {
        $area = Area::factory()->create();
        $member = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'VATSCA']);
        $activity = $this->makeActiveActivity($member, $area);

        $this->makeActiveActivity($this->makeControllerOutsideDivision(), $area);

        $this->artisan('update:member:details')->assertSuccessful();

        $this->assertTrue((bool) $activity->refresh()->atc_active);
    }
}
