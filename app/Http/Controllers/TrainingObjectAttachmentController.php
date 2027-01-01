<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\TrainingObject;
use App\Models\TrainingObjectAttachment;
use App\Models\TrainingReport;
use App\Rules\TrainingAttachmentType;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Controller for object handling the attachments for trainings
 */
class TrainingObjectAttachmentController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @return false|string
     *
     * @throws AuthorizationException
     */
    public function store(Request $request, TrainingObject $trainingObject)
    {
        $this->authorize('create', TrainingObjectAttachment::class);

        $data = $request->validate([
            'file' => ['required', 'file', new TrainingAttachmentType],
            'hidden' => 'nullable',
        ]);

        $attachment_ids = self::saveAttachments($request, $trainingObject);

        if ($request->expectsJson()) {
            return json_encode([
                'id' => $attachment_ids,
                'message' => 'File(s) successfully uploaded',
            ]);
        }

        return redirect()->back()->withSuccess('Attachment successfully addded');
    }

    /**
     * Display the specified resource.
     *
     * @return RedirectResponse|Redirector
     *
     * @throws AuthorizationException
     */
    public function show(TrainingObjectAttachment $attachment)
    {
        $this->authorize('view', $attachment);

        return redirect(route('file.get', ['file' => $attachment->file]));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return false|string
     *
     * @throws AuthorizationException
     */
    public function destroy(Request $request, TrainingObjectAttachment $attachment)
    {
        $this->authorize('delete', $attachment);

        $attachment->delete();

        // The same image can be used in several reports
        if ($attachment->file->attachments()->doesntExist()) {
            Storage::delete($attachment->file->full_path);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Attachment successfully deleted']);
        }

        return redirect()->back()->withSuccess('Attachment successfully deleted');
    }

    /**
     * @return array
     */
    public static function saveAttachments(Request $request, TrainingObject $object)
    {
        foreach ($request->files as $file) {
            if (! is_iterable($file)) {
                $file_id = FileController::saveFile($file);

                $object->attachments()->create([
                    'file_id' => $file_id,
                    'hidden' => false, // We hardcode this to false for now
                ]);
            } else {
                foreach ($file as $file2) {
                    $file_id = FileController::saveFile($file2);

                    $object->attachments()->create([
                        'file_id' => $file_id,
                        'hidden' => false, // We hardcode this to false for now
                    ]);
                }
            }
        }

        return $object->fresh()->attachments()->pluck('id')->toArray();
    }

    /**
     * Attach the files the report text refers to, so everyone who can view the report can view them.
     */
    public static function attachInlineFiles(TrainingReport $report): void
    {
        preg_match_all('~/files/([0-9a-f]{40})~', $report->content . "\n" . $report->contentimprove, $matches);

        File::whereIn('id', $matches[1])
            ->whereNotIn('id', $report->attachments()->select('file_id'))
            ->get()
            // Never share a file that the user couldn't open themselves
            ->filter(fn (File $file) => Auth::user()->can('view', $file))
            ->each(fn (File $file) => $report->attachments()->create(['file_id' => $file->id, 'hidden' => false]));
    }
}
