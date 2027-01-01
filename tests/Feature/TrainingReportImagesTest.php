<?php

namespace Tests\Feature;

use App\Models\File;
use App\Models\Training;
use App\Models\TrainingReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Js;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TrainingReportImagesTest extends TestCase
{
    use RefreshDatabase;

    private Training $training;

    private User $mentor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->training = $this->makeTraining();
        $this->mentor = $this->makeMentor($this->training);
    }

    protected function tearDown(): void
    {
        Storage::deleteDirectory('public/');
        parent::tearDown();
    }

    private function makeTraining(): Training
    {
        return Training::factory()->create([
            'user_id' => User::factory()->create()->id,
            'status' => 2,
        ]);
    }

    private function makeMentor(Training $training): User
    {
        $mentor = User::factory()->create();
        $mentor->roleAssignments()->create(['role' => 'mentor', 'area_id' => $training->area->id]);
        $training->mentors()->attach($mentor, ['expire_at' => now()->addYear()]);

        return $mentor;
    }

    private function makeReport(Training $training, User $author, string $content): TrainingReport
    {
        return TrainingReport::factory()->create([
            'training_id' => $training->id,
            'written_by_id' => $author->id,
            'content' => $content,
            'contentimprove' => null,
            'draft' => false,
        ]);
    }

    /**
     * Upload an image the way the editor does, and return its URL.
     */
    private function uploadImage(User $user): string
    {
        return $this->actingAs($user)
            ->postJson(route('file.store'), ['file' => UploadedFile::fake()->image('chart.png')])
            ->assertOk()
            ->json('url');
    }

    private function saveReport(TrainingReport $report, User $user, string $content, ?string $contentimprove = null): void
    {
        $this->actingAs($user)
            ->patch(route('training.report.update', $report), [
                'report_date' => now()->format('d/m/Y'),
                'content' => $content,
                'contentimprove' => $contentimprove,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();
    }

    #[Test]
    public function the_student_can_view_images_in_both_fields_of_a_new_report(): void
    {
        $contentUrl = $this->uploadImage($this->mentor);
        $improveUrl = $this->uploadImage($this->mentor);

        $this->actingAs($this->training->user)->get($contentUrl)->assertForbidden();

        $this->actingAs($this->mentor)
            ->post(route('training.report.store', $this->training), [
                'report_date' => now()->format('d/m/Y'),
                'content' => "Before\n![chart]({$contentUrl}#w=50)\nAfter",
                'contentimprove' => "![chart]({$improveUrl})",
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(2, TrainingReport::sole()->attachments()->count());
        $this->actingAs($this->training->user)->get($contentUrl)->assertOk();
        $this->actingAs($this->training->user)->get($improveUrl)->assertOk();
        $this->actingAs(User::factory()->create())->get($contentUrl)->assertForbidden();
    }

    #[Test]
    public function images_are_shown_in_the_text_with_their_width_and_not_listed_as_attachments(): void
    {
        $url = $this->uploadImage($this->mentor);
        $report = $this->makeReport($this->training, $this->mentor, 'Text');
        $this->saveReport($report, $this->mentor, "![chart]({$url}#w=50)");

        $this->actingAs($this->training->user)
            ->get(route('training.show', $this->training))
            ->assertOk()
            ->assertSee('<img src="' . $url . '#w=50" alt="chart" />', false)
            ->assertDontSee('chart.png');

        // Once the image is removed from the text, it's listed so that it can be deleted
        $this->saveReport($report, $this->mentor, 'Text');

        $this->actingAs($this->mentor)
            ->get(route('training.report.edit', $report))
            ->assertOk()
            ->assertSee('chart.png');
    }

    #[Test]
    public function saving_a_report_again_attaches_its_images_once(): void
    {
        $url = $this->uploadImage($this->mentor);
        $report = $this->makeReport($this->training, $this->mentor, 'Text');

        $this->saveReport($report, $this->mentor, "![chart]({$url}) ![chart]({$url}#w=20)");
        $this->saveReport($report, $this->mentor, "![chart]({$url}#w=75)");

        $this->assertSame(1, $report->attachments()->count());
    }

    #[Test]
    public function a_file_the_author_cannot_view_is_not_shared_through_a_report(): void
    {
        $url = $this->uploadImage($this->makeMentor($this->makeTraining()));
        $report = $this->makeReport($this->training, $this->mentor, 'Text');

        $this->saveReport($report, $this->mentor, "![chart]({$url})");

        $this->assertSame(0, $report->attachments()->count());
        $this->actingAs($this->mentor)->get($url)->assertForbidden();
        $this->actingAs($this->training->user)->get($url)->assertForbidden();
    }

    #[Test]
    public function an_image_can_be_used_in_reports_for_different_students(): void
    {
        $otherTraining = $this->makeTraining();
        $otherTraining->mentors()->attach($this->mentor, ['expire_at' => now()->addYear()]);
        $report = $this->makeReport($this->training, $this->mentor, 'Text');
        $otherReport = $this->makeReport($otherTraining, $this->mentor, 'Text');

        $url = $this->uploadImage($this->mentor);
        $this->saveReport($report, $this->mentor, "![chart]({$url})");
        $this->saveReport($otherReport, $this->mentor, "![chart]({$url})");

        $this->actingAs($this->training->user)->get($url)->assertOk();
        $this->actingAs($otherTraining->user)->get($url)->assertOk();

        // Deleting the attachment from one report leaves the image in the other
        $this->actingAs($this->mentor)
            ->deleteJson(route('training.object.attachment.delete', $report->attachments()->sole()))
            ->assertOk();

        $this->actingAs($this->training->user)->get($url)->assertForbidden();
        $this->actingAs($otherTraining->user)->get($url)->assertOk();

        $this->actingAs($this->mentor)
            ->deleteJson(route('training.object.attachment.delete', $otherReport->attachments()->sole()))
            ->assertOk();

        Storage::assertMissing(File::sole()->full_path);
    }

    #[Test]
    public function only_users_who_may_upload_files_are_offered_image_uploads(): void
    {
        $buddy = User::factory()->create();
        $buddy->roleAssignments()->create(['role' => 'buddy', 'area_id' => $this->training->area->id]);
        $this->training->mentors()->attach($buddy, ['expire_at' => now()->addYear()]);

        $this->actingAs($this->mentor)
            ->get(route('training.report.create', $this->training))
            ->assertOk()
            ->assertSee('var imageUploadUrl = ' . Js::from(route('file.store')), false);

        $this->actingAs($buddy)
            ->get(route('training.report.create', $this->training))
            ->assertOk()
            ->assertSee('var imageUploadUrl = null', false);
    }

    #[Test]
    public function images_over_ten_megabytes_are_rejected(): void
    {
        $this->actingAs($this->mentor)
            ->postJson(route('file.store'), ['file' => UploadedFile::fake()->image('chart.png')->size(10241)])
            ->assertJsonValidationErrorFor('file');
    }
}
