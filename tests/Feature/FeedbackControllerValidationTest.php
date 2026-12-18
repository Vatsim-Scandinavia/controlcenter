<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\Feedback;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesRoleAssignedUsers;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

/**
 * Feedback may only name a controller allowed to control online, checked
 * on the server, not only in the picker.
 */
class FeedbackControllerValidationTest extends TestCase
{
    use CreatesRoleAssignedUsers;
    use CreatesVisitors;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('atcActivityBasedOnTotalHours', false);
        Setting::set('feedbackEnabled', true);
    }

    private function createVisitorWithActivity(bool $active): User
    {
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        AtcActivity::create(['user_id' => $visitor->id, 'area_id' => $area->id, 'hours' => 40, 'atc_active' => $active]);

        return $visitor;
    }

    private function createBystander(): User
    {
        return User::factory()->create(['rating' => VatsimRating::OBS, 'division' => 'ZZZZ', 'subdivision' => null]);
    }

    #[Test]
    public function feedback_for_an_active_visitor_is_accepted(): void
    {
        $visitor = $this->createVisitorWithActivity(active: true);

        $this->actingAs(User::factory()->create())
            ->post(route('feedback.store'), ['controller' => $visitor->id, 'feedback' => 'Great handoffs today.'])
            ->assertSessionDoesntHaveErrors();

        $this->assertDatabaseHas('feedback', ['reference_user_id' => $visitor->id]);
    }

    #[Test]
    public function feedback_for_an_inactive_visitor_is_rejected(): void
    {
        $visitor = $this->createVisitorWithActivity(active: false);

        $this->actingAs(User::factory()->create())
            ->post(route('feedback.store'), ['controller' => $visitor->id, 'feedback' => 'Great handoffs today.'])
            ->assertSessionHasErrors('controller');

        $this->assertDatabaseMissing('feedback', ['reference_user_id' => $visitor->id]);
    }

    #[Test]
    public function feedback_for_a_user_who_does_not_control_is_rejected(): void
    {
        $bystander = $this->createBystander();

        $this->actingAs(User::factory()->create())
            ->post(route('feedback.store'), ['controller' => $bystander->id, 'feedback' => 'Great handoffs today.'])
            ->assertSessionHasErrors('controller');
    }

    #[Test]
    public function feedback_without_a_controller_is_accepted(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('feedback.store'), ['feedback' => 'Great handoffs today.'])
            ->assertSessionDoesntHaveErrors();

        $this->assertDatabaseHas('feedback', ['feedback' => 'Great handoffs today.', 'reference_user_id' => null]);
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function nonScalarControllerProvider(): array
    {
        return [
            'list' => [['1']],
            'map' => [['id' => '1']],
        ];
    }

    #[Test]
    #[DataProvider('nonScalarControllerProvider')]
    public function a_non_scalar_controller_is_a_validation_error_when_submitting(mixed $controller): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('feedback.store'), ['controller' => $controller, 'feedback' => 'Great handoffs today.'])
            ->assertRedirect()
            ->assertSessionHasErrors('controller');
    }

    #[Test]
    #[DataProvider('nonScalarControllerProvider')]
    public function a_non_scalar_controller_is_a_validation_error_when_editing(mixed $controller): void
    {
        $area = Area::factory()->create();
        $feedback = Feedback::factory()->uncorrelated()->create(['area_id' => $area->id]);

        $this->actingAs($this->moderatorFor($area))
            ->patch(route('feedback.update', $feedback), ['controller' => $controller, 'position' => ''])
            ->assertRedirect()
            ->assertSessionHasErrors('controller');
    }

    #[Test]
    public function editing_feedback_to_name_a_user_who_does_not_control_is_rejected(): void
    {
        $area = Area::factory()->create();
        $feedback = Feedback::factory()->uncorrelated()->create(['area_id' => $area->id]);

        $this->actingAs($this->moderatorFor($area))
            ->patch(route('feedback.update', $feedback), ['controller' => $this->createBystander()->id, 'position' => ''])
            ->assertSessionHasErrors('controller');
    }

    #[Test]
    public function editing_feedback_keeps_a_controller_who_is_no_longer_allowed_to_control_online(): void
    {
        $area = Area::factory()->create();
        $formerController = $this->createVisitorWithActivity(active: false);
        $feedback = Feedback::factory()->uncorrelated()->create(['area_id' => $area->id, 'reference_user_id' => $formerController->id]);

        $position = Position::factory()->create();

        $this->actingAs($this->moderatorFor($area))
            ->patch(route('feedback.update', $feedback), ['controller' => $formerController->id, 'position' => $position->callsign])
            ->assertSessionDoesntHaveErrors();

        $this->assertSame($formerController->id, $feedback->refresh()->reference_user_id);
        $this->assertSame($position->id, $feedback->reference_position_id);
    }

    #[Test]
    public function editing_feedback_keeps_its_controller_when_sent_as_json(): void
    {
        $area = Area::factory()->create();
        $formerController = $this->createVisitorWithActivity(active: false);
        $feedback = Feedback::factory()->uncorrelated()->create(['area_id' => $area->id, 'reference_user_id' => $formerController->id]);

        $position = Position::factory()->create();

        $this->actingAs($this->moderatorFor($area))
            ->patchJson(route('feedback.update', $feedback), ['controller' => $formerController->id, 'position' => $position->callsign])
            ->assertSessionDoesntHaveErrors();

        $this->assertSame($formerController->id, $feedback->refresh()->reference_user_id);
        $this->assertSame($position->id, $feedback->reference_position_id);
    }
}
