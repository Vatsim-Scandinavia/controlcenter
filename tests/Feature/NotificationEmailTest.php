<?php

namespace Tests\Feature;

use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\Rating;
use App\Models\Training;
use App\Models\TrainingExamination;
use App\Models\TrainingInterest;
use App\Models\TrainingReport;
use App\Models\User;
use App\Notifications\InactiveOnlineStaffNotification;
use App\Notifications\MentorExaminationNotification;
use App\Notifications\TrainingCreatedNotification;
use App\Notifications\TrainingExamNotification;
use App\Notifications\TrainingInterestNotification;
use App\Notifications\TrainingReportNotification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Slightly ad-hoc feature test specifically for e-mail notifications.
 */
class NotificationEmailTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Area $area;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();

        $this->area = Area::factory()->create();
        $this->user = User::factory()->create([
            'email' => 'personal@example.com',
            'setting_workmail_address' => 'work@example.com',
        ]);
    }

    /**
     * Test a few different notifications to ensure they are sent to the personal email.
     *
     * Limited to notifications that follow the same pattern of taking a training and a related model.
     */
    #[Test]
    #[DataProvider('personalEmailNotificationProvider')]
    public function sends_notification_to_personal_email(string $notificationClass, string $relatedModelClass): void
    {
        $training = Training::factory()->for($this->user)->for($this->area)->create();
        $relatedModel = $relatedModelClass::factory()->for($training)->create();

        $this->user->notify(new $notificationClass($training, $relatedModel));

        Notification::assertSentTo(
            $this->user,
            $notificationClass,
            function ($notification, $channels, $notifiable) {
                $mailData = $notification->toMail($notifiable);
                $this->assertEquals('personal@example.com', $mailData->to[0]['address']);
                $this->assertNotEquals('work@example.com', $mailData->to[0]['address']);

                return true;
            }
        );
    }

    public static function personalEmailNotificationProvider(): array
    {
        return [
            'training report' => [TrainingReportNotification::class, TrainingReport::class],
            'training interest' => [TrainingInterestNotification::class, TrainingInterest::class],
            'training examination' => [TrainingExamNotification::class, TrainingExamination::class],
        ];
    }

    #[Test]
    public function training_notification_lists_both_facility_and_vatsim_ratings(): void
    {
        $training = Training::factory()
            ->has(Rating::factory(['vatsim_rating' => VatsimRating::S2, 'name' => 'TST-S2']))
            ->for($this->user)->for($this->area)->create();
        $training->ratings()->save(Rating::factory()->create(['vatsim_rating' => null, 'name' => 'TST-MAE']));

        $this->user->notify(new TrainingCreatedNotification($training->fresh()));

        Notification::assertSentTo(
            $this->user,
            TrainingCreatedNotification::class,
            function ($notification, $channels, $notifiable) {
                $this->assertStringContainsString('TST-S2 + TST-MAE', $notification->toMail($notifiable)->render());

                return true;
            }
        );
    }

    #[Test]
    public function sends_training_request_to_personal_email_and_bcc_to_work_email(): void
    {
        $anotherArea = Area::factory()->create();

        $staffReceivesBcc = User::factory()->create([
            'email' => 'staff.personal@example.com',
            'setting_workmail_address' => 'staff.work@example.com',
            'setting_notify_newreq' => true,
        ]);
        $staffReceivesBcc->roleAssignments()->create(['role' => 'moderator', 'area_id' => $this->area->id]);

        // Staff member who should NOT receive BCC (wrong area)
        $staffWrongArea = User::factory()->create(['setting_notify_newreq' => true]);
        $staffWrongArea->roleAssignments()->create(['role' => 'moderator', 'area_id' => $anotherArea->id]);

        // Staff member who should NOT receive BCC (notification setting disabled)
        $staffNoNotify = User::factory()->create(['setting_notify_newreq' => false]);
        $staffNoNotify->roleAssignments()->create(['role' => 'moderator', 'area_id' => $this->area->id]);

        $training = Training::factory()->for($this->user)->for($this->area)->create();

        $this->user->notify(new TrainingCreatedNotification($training));

        Notification::assertSentTo(
            $this->user,
            TrainingCreatedNotification::class,
            function ($notification, $channels, $notifiable) {
                $mailData = $notification->toMail($notifiable);
                $this->assertEquals('personal@example.com', $mailData->to[0]['address']);

                // Assert that the correct staff member is in the BCCs with their work email,
                // yet is not in the BCCs with their personal email.
                $this->assertTrue(collect($mailData->bcc)->contains('address', 'staff.work@example.com'));
                $this->assertTrue(collect($mailData->bcc)->doesntContain('address', 'staff.personal@example.com'));

                return true;
            }
        );

        // Assert notification was NOT sent to other staff members
        Notification::assertNotSentTo($staffWrongArea, TrainingCreatedNotification::class);
        Notification::assertNotSentTo($staffNoNotify, TrainingCreatedNotification::class);
    }

    #[Test]
    public function bccs_directors_who_opted_in_to_new_request_notifications(): void
    {
        $director = User::factory()->create([
            'setting_workmail_address' => 'director@example.com',
        ]);
        $director->setting_notify_newreq = true;
        $director->save();
        $director->roleAssignments()->create(['role' => 'director', 'area_id' => $this->area->id]);

        $outsider = User::factory()->create([
            'setting_workmail_address' => 'outsider@example.com',
        ]);
        $outsider->setting_notify_newreq = true;
        $outsider->save();
        $outsider->roleAssignments()->create(['role' => 'moderator', 'area_id' => Area::factory()->create()->id]);

        $training = Training::factory()->for($this->user)->for($this->area)->create();

        $this->user->notify(new TrainingCreatedNotification($training));

        Notification::assertSentTo(
            $this->user,
            TrainingCreatedNotification::class,
            function ($notification, $channels, $notifiable) {
                $bccAddresses = collect($notification->toMail($notifiable)->bcc)->pluck('address');

                $this->assertContains('director@example.com', $bccAddresses);
                $this->assertNotContains('outsider@example.com', $bccAddresses);

                return true;
            }
        );
    }

    #[Test]
    public function inactive_online_staff_notification_hides_staff_addresses_in_bcc(): void
    {
        $staff = $this->createStaffWithWorkEmails();

        $mail = (new InactiveOnlineStaffNotification($staff, $this->user, 'ENGM_TWR', now()))->toMail($this->user);

        $this->assertStaffOnlyInBcc($mail);
    }

    #[Test]
    public function mentor_examination_notification_hides_mentor_addresses_in_bcc(): void
    {
        $mentors = $this->createStaffWithWorkEmails();
        $training = Training::factory()->for($this->user)->for($this->area)->create();
        $examination = TrainingExamination::factory()->for($training)->create();

        $mail = (new MentorExaminationNotification($mentors, $this->user, $examination))->toMail($this->user);

        $this->assertStaffOnlyInBcc($mail);
    }

    #[Test]
    public function bcc_only_staff_notification_is_delivered_to_every_recipient(): void
    {
        config(['mail.default' => 'array']);
        $staff = $this->createStaffWithWorkEmails();

        (new InactiveOnlineStaffNotification($staff, $this->user, 'ENGM_TWR', now()))
            ->toMail($this->user)
            ->send(app('mailer'));

        $sentMessages = app('mailer')->getSymfonyTransport()->messages();
        $this->assertCount(1, $sentMessages);

        $email = $sentMessages->first()->getOriginalMessage();
        $this->assertEmpty($email->getTo());
        $this->assertEmpty($email->getCc());
        $this->assertEqualsCanonicalizing(
            ['first.staff@example.com', 'second.staff@example.com'],
            collect($sentMessages->first()->getEnvelope()->getRecipients())->map->getAddress()->all()
        );
    }

    /**
     * @return Collection<int, User>
     */
    private function createStaffWithWorkEmails(): Collection
    {
        return User::factory()->createMany([
            ['email' => 'first.personal@example.com', 'setting_workmail_address' => 'first.staff@example.com'],
            ['email' => 'second.personal@example.com', 'setting_workmail_address' => 'second.staff@example.com'],
        ]);
    }

    /**
     * Assert that staff addresses are only exposed as BCC, so recipients cannot see each other.
     */
    private function assertStaffOnlyInBcc(Mailable $mail): void
    {
        $this->assertEmpty($mail->to);
        $this->assertEmpty($mail->cc);
        $this->assertEqualsCanonicalizing(
            ['first.staff@example.com', 'second.staff@example.com'],
            collect($mail->bcc)->pluck('address')->all()
        );
    }
}
