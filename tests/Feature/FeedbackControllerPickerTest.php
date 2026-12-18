<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\TrainingStatus;
use App\Helpers\VatsimRating;
use App\Livewire\FeedbackTable;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\Training;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesRoleAssignedUsers;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

/**
 * Both feedback pickers offer the controllers allowed to control online.
 */
class FeedbackControllerPickerTest extends TestCase
{
    use CreatesRoleAssignedUsers;
    use CreatesVisitors;
    use RefreshDatabase;

    /**
     * @var array<string, User>
     */
    private array $controllers;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('atcActivityBasedOnTotalHours', false);
        Setting::set('feedbackEnabled', true);

        $area = Area::factory()->create();

        $activeVisitor = $this->createVisitor($area);
        AtcActivity::create(['user_id' => $activeVisitor->id, 'area_id' => $area->id, 'hours' => 40, 'atc_active' => true]);
        $activeMember = User::factory()->member()->create(['rating' => VatsimRating::C1]);
        AtcActivity::create(['user_id' => $activeMember->id, 'area_id' => $area->id, 'hours' => 40, 'atc_active' => true]);
        $trainee = User::factory()->member()->create(['rating' => VatsimRating::S1]);
        Training::factory()->create(['user_id' => $trainee->id, 'area_id' => $area->id, 'status' => TrainingStatus::ACTIVE_TRAINING]);

        $this->controllers = [
            'active visitor' => $activeVisitor,
            'active member' => $activeMember,
            'trainee' => $trainee,
            'inactive visitor' => $this->createVisitor($area),
            'bystander' => User::factory()->create(['rating' => VatsimRating::OBS]),
        ];
    }

    /**
     * @param  Collection<int, User>  $offered
     */
    private function assertOffersAllowedControllers(Collection $offered): void
    {
        $this->assertEqualsCanonicalizing(
            ['active visitor', 'active member', 'trainee'],
            collect($this->controllers)->filter(fn (User $user): bool => $offered->contains('id', $user->id))->keys()->all()
        );
    }

    #[Test]
    public function the_create_form_offers_controllers_allowed_to_control_online(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('feedback'))
            ->assertOk()
            ->assertViewHas('controllers', function (Collection $offered): bool {
                $this->assertOffersAllowedControllers($offered);

                return true;
            });
    }

    #[Test]
    public function the_feedback_table_edit_picker_offers_controllers_allowed_to_control_online(): void
    {
        Livewire::actingAs($this->admin())
            ->test(FeedbackTable::class)
            ->set('showReferenceOptions', true)
            ->assertViewHas('editControllers', function (Collection $offered): bool {
                $this->assertOffersAllowedControllers($offered);

                return true;
            });
    }
}
