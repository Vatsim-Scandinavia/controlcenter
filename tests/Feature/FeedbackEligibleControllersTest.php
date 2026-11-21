<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\TrainingStatus;
use App\Helpers\VatsimRating;
use App\Livewire\FeedbackTable;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\Feedback;
use App\Models\Training;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesRoleAssignedUsers;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

class FeedbackEligibleControllersTest extends TestCase
{
    use CreatesRoleAssignedUsers;
    use CreatesVisitors;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('app.mode', 'division');
        Config::set('app.owner_code', 'VATSCA');
        Setting::set('atcActivityBasedOnTotalHours', false);
        Setting::set('feedbackEnabled', true);
    }

    /**
     * Creates a visitor endorsed in a fresh area, ATC active there unless told otherwise.
     */
    private function makeVisitor(bool $atcActive = true): User
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);

        if ($atcActive) {
            AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'atc_active' => true]);
        }

        return $visitor;
    }

    #[Test]
    public function a_non_controller_does_not_appear_in_the_eligible_list(): void
    {
        $bystander = User::factory()->create(['rating' => VatsimRating::OBS, 'division' => 'ZZZZ']);

        $eligible = User::getFeedbackEligibleControllers();

        $this->assertFalse($eligible->contains('id', $bystander->id));
    }

    #[Test]
    public function an_active_member_appears_in_the_eligible_list(): void
    {
        $area = Area::factory()->create();
        $member = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'VATSCA']);
        AtcActivity::create(['user_id' => $member->id, 'area_id' => $area->id, 'atc_active' => true]);

        $eligible = User::getFeedbackEligibleControllers();

        $this->assertTrue($eligible->contains('id', $member->id));
    }

    #[Test]
    public function a_trainee_in_active_training_without_activity_appears_in_the_eligible_list(): void
    {
        $trainee = User::factory()->create(['rating' => VatsimRating::S1, 'division' => 'VATSCA']);
        Training::factory()->create([
            'user_id' => $trainee->id,
            'area_id' => Area::factory()->create()->id,
            'status' => TrainingStatus::ACTIVE_TRAINING->value,
        ]);

        $eligible = User::getFeedbackEligibleControllers();

        $this->assertTrue($eligible->contains('id', $trainee->id));
    }

    #[Test]
    public function the_visitor_appears_in_the_feedback_create_form(): void
    {
        $visitor = $this->makeVisitor();

        $requester = User::factory()->create();

        $response = $this->actingAs($requester)->get(route('feedback'));

        $response->assertOk();
        $response->assertViewHas('controllers', function ($controllers) use ($visitor) {
            return $controllers->contains('id', $visitor->id);
        });
    }

    #[Test]
    public function the_visitor_appears_in_the_feedback_table_edit_controllers(): void
    {
        $visitor = $this->makeVisitor();

        Livewire::actingAs($this->admin())
            ->test(FeedbackTable::class)
            ->set('showReferenceOptions', true)
            ->assertViewHas('editControllers', fn ($controllers) => $controllers->contains('id', $visitor->id));
    }

    #[Test]
    public function submitting_feedback_for_a_visitor_succeeds(): void
    {
        $visitor = $this->makeVisitor();

        $submitter = User::factory()->create();

        $response = $this->actingAs($submitter)->post(route('feedback.store'), [
            'controller' => $visitor->id,
            'feedback' => 'Great handoffs today.',
        ]);

        $response->assertSessionDoesntHaveErrors('controller');
        $this->assertDatabaseHas('feedback', [
            'reference_user_id' => $visitor->id,
        ]);
    }

    #[Test]
    public function a_visitor_with_no_activity_does_not_appear_in_the_eligible_list(): void
    {
        $visitor = $this->makeVisitor(atcActive: false);

        $this->assertFalse(User::getFeedbackEligibleControllers()->contains('id', $visitor->id));
    }

    #[Test]
    public function submitting_feedback_for_a_visitor_with_no_activity_fails_validation(): void
    {
        $visitor = $this->makeVisitor(atcActive: false);
        $submitter = User::factory()->create();

        $response = $this->actingAs($submitter)->post(route('feedback.store'), [
            'controller' => $visitor->id,
            'feedback' => 'Great handoffs today.',
        ]);

        $response->assertSessionHasErrors('controller');
    }

    #[Test]
    public function submitting_feedback_for_a_non_controller_fails_validation(): void
    {
        $bystander = User::factory()->create(['rating' => VatsimRating::OBS, 'division' => 'ZZZZ']);
        $submitter = User::factory()->create();

        $response = $this->actingAs($submitter)->post(route('feedback.store'), [
            'controller' => $bystander->id,
            'feedback' => 'Great handoffs today.',
        ]);

        $response->assertSessionHasErrors('controller');
        $this->assertDatabaseMissing('feedback', [
            'reference_user_id' => $bystander->id,
        ]);
    }

    #[Test]
    public function editing_feedback_to_reference_a_non_controller_fails_validation(): void
    {
        $area = Area::factory()->create();
        $moderator = $this->moderatorFor($area);

        $feedback = Feedback::factory()->uncorrelated()->create(['area_id' => $area->id]);
        $bystander = User::factory()->create(['rating' => VatsimRating::OBS, 'division' => 'ZZZZ']);

        $response = $this->actingAs($moderator)->patch(route('feedback.update', $feedback), [
            'controller' => $bystander->id,
            'position' => '',
        ]);

        $response->assertSessionHasErrors('controller');
    }

    #[Test]
    public function editing_feedback_keeps_a_controller_who_is_no_longer_eligible(): void
    {
        $area = Area::factory()->create();
        $moderator = $this->moderatorFor($area);
        $formerController = User::factory()->create(['rating' => VatsimRating::C1, 'division' => 'ZZZZ']);
        $feedback = Feedback::factory()->uncorrelated()->create([
            'area_id' => $area->id,
            'reference_user_id' => $formerController->id,
        ]);

        $response = $this->actingAs($moderator)->patch(route('feedback.update', $feedback), [
            'controller' => $formerController->id,
            'position' => '',
        ]);

        $response->assertSessionDoesntHaveErrors('controller');
    }
}
