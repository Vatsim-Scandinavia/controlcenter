<?php

namespace Tests\Feature;

use App\Models\File;
use App\Models\Training;
use App\Models\TrainingObjectAttachment;
use App\Models\TrainingReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class TrainingObjectAttachmentTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private $report;

    private $user;

    /**
     * Provide report to use throughout the tests
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['id' => 10000005]);
        $this->report = TrainingReport::factory()->create([
            'training_id' => Training::factory()->create([
                'user_id' => $this->user->id,
            ])->id,
            'written_by_id' => User::factory()->create([
                'id' => 10000001,
            ])->id,
        ]);

        $this->report->author->roleAssignments()->create(['role' => 'moderator', 'area_id' => $this->report->training->area->id]);
    }

    /**
     * Automatically delete the files that were uploaded during the tests.
     *
     * @throws \Throwable
     */
    protected function tearDown(): void
    {
        Storage::deleteDirectory('/public');
        parent::tearDown();
    }

    #[Test]
    public function mentor_can_upload_an_attachment()
    {
        $this->withoutExceptionHandling();
        $mentor = $this->report->author;
        $file = UploadedFile::fake()->image($this->faker->word . '.jpg');

        $response = $this->actingAs($mentor)->postJson(route('training.object.attachment.store', ['trainingObjectType' => 'report', 'trainingObject' => $this->report]), ['file' => $file]);
        $id = $response->json('id');

        $this->assertDatabaseHas('training_object_attachments', ['id' => $id]);
        $attachments = TrainingObjectAttachment::find($id);
        Storage::disk('test')->assertExists($attachments->first()->file->full_path);
    }

    #[Test]
    public function mentor_can_attach_an_alias_file_to_an_existing_report(): void
    {
        $aliases = ".tr Turn right heading $1\n.tl Turn left heading $1\n";
        $file = UploadedFile::fake()->createWithContent('aliases.txt', $aliases)->mimeType('text/troff');

        $this->actingAs($this->report->author)
            ->postJson(route('training.object.attachment.store', ['trainingObjectType' => 'report', 'trainingObject' => $this->report]), ['file' => $file])
            ->assertOk();

        $attachment = $this->report->attachments()->sole();
        $this->assertSame($aliases, Storage::get($attachment->file->full_path));
    }

    #[Test]
    #[TestWith(['text/troff'])]
    #[TestWith(['text/x-troff'])]
    #[TestWith(['application/x-troff'])]
    #[TestWith(['text/csv'])]
    #[TestWith(['text/markdown'])]
    #[TestWith(['text/x-log'])]
    public function mentor_can_include_a_text_file_when_creating_a_report(string $mimeType): void
    {
        $training = $this->report->training;
        $file = UploadedFile::fake()->create('notes.TXT', 5, $mimeType);

        $this->actingAs($this->report->author)
            ->post(route('training.report.store', ['training' => $training]), [
                'report_date' => today()->format('d/m/Y'),
                'content' => 'Report with notes.',
                'files' => [$file],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('training.show', $training));

        $report = $training->reports()->whereKeyNot($this->report->id)->sole();
        $this->assertSame('notes.TXT', $report->attachments()->sole()->file->name);
    }

    #[Test]
    #[TestWith(['aliases.pdf', 'text/troff'])]
    #[TestWith(['notes.csv', 'text/csv'])]
    #[TestWith(['notes.md', 'text/markdown'])]
    #[TestWith(['notes.txt', 'text/html'])]
    #[TestWith(['aliases.txt', 'application/octet-stream'])]
    public function unsupported_attachment_types_are_rejected(string $name, string $mimeType): void
    {
        $file = UploadedFile::fake()->create($name, 5, $mimeType);

        $this->actingAs($this->report->author)
            ->postJson(route('training.object.attachment.store', ['trainingObjectType' => 'report', 'trainingObject' => $this->report]), ['file' => $file])
            ->assertJsonValidationErrors('file');

        $this->assertDatabaseCount('training_object_attachments', 0);
    }

    #[Test]
    public function student_cant_upload_an_attachment()
    {
        $student = $this->user;
        $file = UploadedFile::fake()->image($this->faker->word);

        $response = $this->actingAs($student)->postJson(route('training.object.attachment.store', ['trainingObjectType' => 'report', 'trainingObject' => $this->report]), ['file' => $file]);
        $response->assertStatus(403);
        $id = $response->json('id');

        $this->assertDatabaseMissing('training_object_attachments', ['id' => $id]);
        $this->assertNull(File::find($id));
    }

    #[Test]
    public function mentor_can_see_attachments()
    {
        $mentor = $this->report->author;
        $file = UploadedFile::fake()->image($this->faker->word . '.jpg');

        $id = $this->actingAs($mentor)
            ->postJson(route('training.object.attachment.store', ['trainingObjectType' => 'report', 'trainingObject' => $this->report]), ['file' => $file])
            ->json('id')[0];

        $this->followingRedirects()->get(route('training.object.attachment.show', ['attachment' => $id]))
            ->assertStatus(200);
    }

    #[Test]
    public function student_can_see_not_hidden_attachment()
    {
        $student = $this->report->training->user;
        $file = UploadedFile::fake()->image($this->faker->word . '.jpg');

        // We force-update report to not be a draft
        $this->report->update(['draft' => 0]);

        $id = $this->actingAs($this->report->author)
            ->postJson(route('training.object.attachment.store', ['trainingObjectType' => 'report', 'trainingObject' => $this->report]), ['file' => $file])
            ->json('id')[0];

        $this->actingAs($student)->followingRedirects()
            ->get(route('training.object.attachment.show', ['attachment' => $id]))
            ->assertStatus(200);
    }

    #[Test]
    public function mentor_can_access_hidden_attachment()
    {
        $mentor = $this->report->author;
        $file = UploadedFile::fake()->image($this->faker->word . '.jpg');

        $id = $this->actingAs($mentor)
            ->postJson(route('training.object.attachment.store', ['trainingObjectType' => 'report', 'trainingObject' => $this->report, 'hidden' => true]), ['file' => $file])
            ->json('id')[0];

        $this->actingAs($mentor)->followingRedirects()
            ->get(route('training.object.attachment.show', ['attachment' => $id]))
            ->assertStatus(200);
    }

    #[Test]
    public function test_director_can_delete_attachment(): void
    {
        $mentor = $this->report->author;
        $file = UploadedFile::fake()->image($this->faker->word . '.jpg');

        $id = $this->actingAs($mentor)
            ->postJson(route('training.object.attachment.store', ['trainingObjectType' => 'report', 'trainingObject' => $this->report]), ['file' => $file])
            ->json('id')[0];

        $attachment = TrainingObjectAttachment::findOrFail($id);

        $director = User::factory()->create();
        $director->roleAssignments()->create(['role' => 'director', 'area_id' => null]);

        $this->assertTrue($director->can('delete', $attachment));
        $this->assertTrue($director->can('create', TrainingObjectAttachment::class));
    }
}
