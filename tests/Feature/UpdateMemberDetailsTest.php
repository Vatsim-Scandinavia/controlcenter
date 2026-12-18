<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class UpdateMemberDetailsTest extends TestCase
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

    private function createActiveController(?string $subdivision): AtcActivity
    {
        $user = User::factory()->create(['rating' => VatsimRating::C1, 'subdivision' => $subdivision]);

        return AtcActivity::create([
            'user_id' => $user->id,
            'area_id' => Area::factory()->create()->id,
            'hours' => 20,
            'atc_active' => true,
        ]);
    }

    #[Test]
    public function the_sweep_leaves_activity_alone_and_leaving_the_division_stops_it_counting(): void
    {
        $ownerActivity = $this->createActiveController('SCA');
        $acceptedActivity = $this->createActiveController('ABC');
        $departedActivity = $this->createActiveController('XYZ');

        $this->artisan('update:member:details')->assertSuccessful();

        $this->assertTrue($ownerActivity->refresh()->atc_active);
        $this->assertTrue($acceptedActivity->refresh()->atc_active);
        $this->assertTrue($departedActivity->refresh()->atc_active);
        $this->assertTrue($ownerActivity->user->isAtcActive());
        $this->assertTrue($acceptedActivity->user->isAtcActive());
        $this->assertFalse($departedActivity->user->isAtcActive());
    }

    #[Test]
    public function a_visitor_keeps_their_activity_in_their_endorsed_area(): void
    {
        $visitorActivity = $this->createActiveController('XYZ');
        $this->grantVisitingEndorsement($visitorActivity->user, $visitorActivity->area);

        $this->artisan('update:member:details')->assertSuccessful();

        $this->assertTrue($visitorActivity->refresh()->atc_active);
        $this->assertTrue($visitorActivity->user->fresh()->isAtcActive($visitorActivity->area));
    }

    #[Test]
    public function the_sweep_keeps_mentors_in_the_division_and_removes_others(): void
    {
        $acceptedMentor = User::factory()->create(['subdivision' => 'ABC']);
        $acceptedMentor->roleAssignments()->create(['role' => 'mentor', 'area_id' => Area::factory()->create()->id]);
        $departedMentor = User::factory()->create(['subdivision' => 'XYZ']);
        $departedMentor->roleAssignments()->create(['role' => 'mentor', 'area_id' => Area::factory()->create()->id]);

        $this->artisan('update:member:details')->assertSuccessful();

        $this->assertTrue($acceptedMentor->roleAssignments()->exists());
        $this->assertFalse($departedMentor->roleAssignments()->exists());
    }
}
