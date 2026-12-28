<?php

namespace Tests\Feature;

use App\Helpers\TrainingStatus;
use App\Helpers\VatsimRating;
use App\Models\ActivityLog;
use App\Models\Rating;
use App\Models\Training;
use App\Models\TrainingActivity;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

class TrainingApplicationDateTest extends TestCase
{
    use RefreshDatabase;

    private Rating $rating;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-06-15 12:00:00');
        $this->rating = Rating::factory()->create(['vatsim_rating' => VatsimRating::S1->value]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createTraining(array $attributes = []): Training
    {
        $training = Training::factory()->create([
            'user_id' => User::factory()->create()->id,
            'area_id' => 1,
            'type' => Training::TYPE_STANDARD,
            'status' => TrainingStatus::IN_QUEUE,
            'created_at' => '2026-06-01 09:30:00',
            'started_at' => null,
            'closed_at' => null,
            ...$attributes,
        ]);
        $training->ratings()->attach($this->rating);

        return $training;
    }

    private function userWithRole(string $role, int $areaId = 1): User
    {
        $user = User::factory()->create();
        $user->roleAssignments()->create(['role' => $role, 'area_id' => $areaId]);

        return $user;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function submitEdit(Training $training, array $data, ?User $user = null): TestResponse
    {
        return $this->actingAs($user ?? $this->userWithRole('moderator'))
            ->patch(route('training.update.request', $training), [
                'type' => Training::TYPE_STANDARD,
                'ratings' => [$this->rating->id],
                ...$data,
            ]);
    }

    private function dateActivities(Training $training): int
    {
        return TrainingActivity::where('training_id', $training->id)->where('type', 'APPLICATION_DATE')->count();
    }

    #[Test]
    public function edit_form_shows_the_current_application_date(): void
    {
        $this->actingAs($this->userWithRole('moderator'))
            ->get(route('training.edit', $this->createTraining()))
            ->assertOk()
            ->assertSee('name="application_date" value="01/06/2026"', false)
            ->assertSee('maxDate: "2026-06-15"', false);
    }

    #[Test]
    public function moderator_can_backdate_the_application_and_the_time_of_day_is_kept(): void
    {
        $training = $this->createTraining();

        $this->submitEdit($training, ['application_date' => '10/03/2026'])
            ->assertSessionHasNoErrors()
            ->assertRedirect($training->path());

        $this->assertSame('2026-03-10 09:30:00', $training->fresh()->created_at->toDateTimeString());
    }

    #[Test]
    public function a_change_is_shown_in_the_timeline_and_activities_report_and_logged(): void
    {
        $training = $this->createTraining();
        $moderator = $this->userWithRole('moderator');

        $this->submitEdit($training, ['application_date' => '10/03/2026'], $moderator);

        $activity = TrainingActivity::where('training_id', $training->id)->where('type', 'APPLICATION_DATE')->sole();
        $this->assertSame($moderator->id, $activity->triggered_by_id);
        $this->assertTrue(ActivityLog::where('description', 'like', '%Old Application date: 01/06/2026 ― New Application date: 10/03/2026%')->exists());

        $expected = ['Application date changed from', '01/06/2026', 'to', '10/03/2026'];
        $this->get($training->path())->assertOk()->assertSeeTextInOrder($expected);

        $admin = User::factory()->create();
        $admin->roleAssignments()->create(['role' => 'admin', 'area_id' => null]);
        $this->actingAs($admin)->get(route('reports.activities'))->assertOk()->assertSeeTextInOrder($expected);
    }

    #[Test]
    public function the_date_is_not_changed_when_the_timeline_entry_can_not_be_saved(): void
    {
        $training = $this->createTraining();
        TrainingActivity::creating(fn () => throw new RuntimeException('Timeline unavailable'));

        $this->submitEdit($training, ['application_date' => '10/03/2026'])->assertServerError();

        $this->assertSame('2026-06-01 09:30:00', $training->fresh()->created_at->toDateTimeString());
    }

    #[Test]
    public function an_unchanged_or_omitted_date_leaves_the_timestamp_alone(): void
    {
        $training = $this->createTraining();

        $this->submitEdit($training, ['application_date' => '01/06/2026'])->assertSessionHasNoErrors();
        $this->submitEdit($training, [])->assertSessionHasNoErrors();

        $this->assertSame('2026-06-01 09:30:00', $training->fresh()->created_at->toDateTimeString());
        $this->assertSame(0, $this->dateActivities($training));
    }

    #[Test]
    public function backdating_moves_the_training_ahead_in_the_queue(): void
    {
        $first = $this->createTraining(['created_at' => '2026-05-01 09:30:00']);
        $second = $this->createTraining();
        $moderator = $this->userWithRole('moderator');

        $this->submitEdit($second, ['application_date' => '10/03/2026'], $moderator);

        $ids = $this->actingAs($moderator)->get(route('requests'))->assertOk()
            ->viewData('openTrainings')->pluck('id')->intersect([$first->id, $second->id])->values()->all();
        $this->assertSame([$second->id, $first->id], $ids);
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function invalidDates(): array
    {
        return [
            'future' => [[], '16/06/2026'],
            'after start' => [['status' => TrainingStatus::ACTIVE_TRAINING, 'started_at' => '2026-06-05 10:00:00'], '06/06/2026'],
            'after close' => [['status' => TrainingStatus::CLOSED_BY_STAFF, 'closed_at' => '2026-06-05 10:00:00'], '06/06/2026'],
            'wrong format' => [[], '2026-03-10'],
            'impossible date' => [[], '31/02/2026'],
            'empty' => [[], ''],
        ];
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    #[Test]
    #[DataProvider('invalidDates')]
    public function an_invalid_date_is_rejected_without_changing_the_training(array $attributes, string $date): void
    {
        $training = $this->createTraining($attributes);

        $this->submitEdit($training, ['application_date' => $date])->assertSessionHasErrors('application_date');

        $this->assertSame('2026-06-01 09:30:00', $training->fresh()->created_at->toDateTimeString());
        $this->assertTrue($training->fresh()->ratings->contains($this->rating));
        $this->assertSame(0, $this->dateActivities($training));
    }

    #[Test]
    public function moving_to_today_never_stores_a_time_in_the_future(): void
    {
        $training = $this->createTraining(['created_at' => '2026-06-01 20:00:00']);

        $this->submitEdit($training, ['application_date' => '15/06/2026'])->assertSessionHasNoErrors();

        $this->assertSame('2026-06-15 12:00:00', $training->fresh()->created_at->toDateTimeString());
    }

    #[Test]
    public function trainings_with_inconsistent_historic_dates_can_still_be_edited(): void
    {
        $training = $this->createTraining(['status' => TrainingStatus::ACTIVE_TRAINING, 'started_at' => '2026-05-01 10:00:00']);

        $this->submitEdit($training, ['application_date' => '01/06/2026', 'englishOnly' => 'true'])->assertSessionHasNoErrors();

        $this->assertTrue((bool) $training->fresh()->english_only_training);
    }

    #[Test]
    public function mentors_students_and_moderators_of_other_areas_cannot_change_the_date(): void
    {
        $training = $this->createTraining();

        foreach ([$this->userWithRole('mentor'), $training->user, $this->userWithRole('moderator', 2)] as $user) {
            $this->submitEdit($training, ['application_date' => '10/03/2026'], $user)->assertForbidden();
        }

        $this->assertSame('2026-06-01 09:30:00', $training->fresh()->created_at->toDateTimeString());
    }
}
