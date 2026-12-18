<?php

namespace App\Console\Commands;

use App\Helpers\LogName;
use App\Helpers\TrainingStatus;
use App\Models\AtcActivity;
use App\Models\Training;
use App\Models\User;
use App\Notifications\TrainingClosedNotification;
use App\Services\ActivityLogService;
use App\Services\AtcActivityService;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;

class UpdateMemberDetails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:member:details';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Function updates members data depeninding to user\' VATSIM data.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(AtcActivityService $atcActivityService): void
    {
        $mentors = User::allWithRole('mentor');

        $this->info('Detaching mentors who no longer are in subdivision...');
        $count = 0;

        // Start the loop
        foreach ($mentors as $mentor) {
            if ($mentor->isInDivision() || $mentor->isVisiting()) {
                continue;
            }

            // Remove any active trainings and training roles
            $mentor->teaches()->detach();

            // Remove training role assignments (delete per-model so each revocation is logged)
            $mentor->roleAssignments()->get()->each->delete();
            $mentor->save();

            $count++;
        }

        $this->info($count . ' users affected.');

        // Get active trainings
        $trainings = Training::where('status', '>=', TrainingStatus::IN_QUEUE)->where('type', '!=', 5)->get();

        $this->info('Closing trainings for those who left division...');
        $count = 0;

        foreach ($trainings as $training) {
            if ($training->user->isInDivision()) {
                continue;
            }

            // Detach mentors before closing the training
            $training->mentors()->detach();

            // Close the training. Suppress automatic model-event logging here:
            // the closure is recorded explicitly below, so the LogsActivity trait
            // would only add a duplicate entry for this bulk maintenance write.
            activity()->withoutLogging(function () use ($training) {
                $training->updateStatus(TrainingStatus::CLOSED_BY_SYSTEM);
                $training->closed_reason = 'The student has left or is no longer part of our division.';
                $training->save();
            });

            // Notify student of closure
            $training->user->notify(new TrainingClosedNotification($training, TrainingStatus::CLOSED_BY_SYSTEM, 'Student has left the division.'));

            // Log the closure
            ActivityLogService::warning(LogName::Training, 'Closed training request ' . $training->id . ' due to student leaving division');

            $count++;
        }

        $this->info($count . ' trainings affected.');

        // Make users who left division inactive
        $this->info('Making users who left division inactive...');
        $count = 0;

        $membersNotInDivision = User::whereNot(fn (Builder $query): Builder => $query->inDivision())->get();
        $activeMembersNotInDivision = $atcActivityService->activeControllers($membersNotInDivision->pluck('id')->toArray());

        $activeMembersNotInDivision->each(function ($member) use (&$count) {

            // Set as ATC Inactive
            $atcActivitiesToSetAsInactive = $member->atcActivity->where('atc_active', true);
            AtcActivity::whereIn('id', $atcActivitiesToSetAsInactive->pluck('id'))->update(['atc_active' => false]);

            $count++;
        });

        $this->info($count . ' users affected.');

        $this->info('Done');
    }
}
