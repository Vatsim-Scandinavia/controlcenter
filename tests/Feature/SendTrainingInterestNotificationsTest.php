<?php

namespace Tests\Feature;

use App\Helpers\TrainingStatus;
use App\Models\Area;
use App\Models\Training;
use App\Models\TrainingInterest;
use App\Models\User;
use App\Notifications\TrainingClosedNotification;
use App\Notifications\TrainingInterestNotification;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SendTrainingInterestNotificationsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Training $training;

    private TrainingInterest $interest;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();

        $deadline = Carbon::parse('2026-12-04 12:00:24');

        $this->user = User::factory()->create();
        $this->training = Training::factory()->for($this->user)->for(Area::factory())->create([
            'status' => TrainingStatus::IN_QUEUE,
            'created_at' => $deadline->copy()->subDays(60),
        ]);
        $this->interest = TrainingInterest::factory()->for($this->training)->create([
            'deadline' => $deadline,
            'created_at' => $deadline->copy()->subDays(14),
            'updated_at' => $deadline->copy()->subDays(14),
        ]);
    }

    private function runAt(string $time): void
    {
        $this->travelTo(Carbon::parse($time));
        $this->artisan('send:traininginterest')->assertSuccessful();
    }

    private function remindersSent(): int
    {
        return Notification::sent($this->user, TrainingInterestNotification::class)
            ->filter(fn (TrainingInterestNotification $notification) => (fn () => $this->reminder)->call($notification))
            ->count();
    }

    /**
     * The scheduler runs daily around 12:00, a few seconds before or after the deadline's time of day.
     *
     * @return array<string, array{string}>
     */
    public static function schedulerSecondsProvider(): array
    {
        return [
            'before deadline time of day' => ['12:00:05'],
            'after deadline time of day' => ['12:00:40'],
        ];
    }

    #[Test]
    #[DataProvider('schedulerSecondsProvider')]
    public function sends_exactly_one_reminder_while_interest_is_pending(string $schedulerTime): void
    {
        for ($day = Carbon::parse('2026-11-21'); $day->lt('2026-12-04'); $day->addDay()) {
            $this->runAt($day->toDateString() . ' ' . $schedulerTime);
        }

        $this->assertSame(1, $this->remindersSent());
    }

    #[Test]
    public function sends_reminder_when_six_days_remain(): void
    {
        $this->runAt('2026-11-28 12:00:05');

        $this->assertSame(1, $this->remindersSent());
    }

    #[Test]
    public function does_not_send_reminder_twice_on_the_same_day(): void
    {
        $this->runAt('2026-11-28 09:00:00');
        $this->runAt('2026-11-28 12:00:05');

        $this->assertSame(1, $this->remindersSent());
    }

    #[Test]
    public function does_not_send_reminder_after_confirmation(): void
    {
        $this->interest->update(['confirmed_at' => Carbon::parse('2026-11-25 10:00:00')]);

        $this->runAt('2026-11-28 12:00:05');

        Notification::assertNothingSent();
    }

    #[Test]
    public function closes_training_when_deadline_has_passed(): void
    {
        $this->runAt('2026-12-04 12:00:40');

        $this->assertSame(TrainingStatus::CLOSED_BY_SYSTEM, $this->training->fresh()->status);
        Notification::assertSentTo($this->user, TrainingClosedNotification::class);
    }

    #[Test]
    public function follows_up_on_the_most_recent_interest_request(): void
    {
        TrainingInterest::factory()->for($this->training)->create([
            'deadline' => Carbon::parse('2026-10-20 12:00:24'),
            'created_at' => Carbon::parse('2026-10-06 12:00:24'),
            'updated_at' => Carbon::parse('2026-10-06 12:00:24'),
        ]);

        $this->runAt('2026-11-28 12:00:05');

        $this->assertSame(TrainingStatus::IN_QUEUE, $this->training->fresh()->status);
        $this->assertSame(1, $this->remindersSent());
    }
}
