<?php

namespace App\Console\Commands;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\LogName;
use App\Helpers\TrainingStatus;
use App\Models\AtcActivity;
use App\Models\Training;
use App\Models\User;
use App\Notifications\TrainingClosedNotification;
use App\Services\ActivityLogService;
use Illuminate\Console\Command;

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
     *
     * Visitors are never in our division, so the left-division sweep keeps
     * their activity in the areas their Visiting endorsement covers.
     *
     * @return void
     */
    public function handle()
    {
        $mentors = User::allWithRole('mentor');

        if (config('app.mode') == 'subdivision') {
            $divisions = array_map('trim', explode(',', Setting::get('trainingSubDivisions')));
        } else {
            $divisions = [config('app.owner_code')];
        }

        $this->info('Detaching mentors who no longer are in subdivision...');
        $count = 0;

        // Start the loop
        foreach ($mentors as $mentor) {
            if (config('app.mode') == 'subdivision' && in_array($mentor->subdivision, $divisions) || $mentor->isVisiting()) {
                continue;
            } elseif (config('app.mode') == 'division' && $mentor->division == config('app.owner_code')) {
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
            if (config('app.mode') == 'subdivision' && in_array($training->user->subdivision, $divisions)) {
                continue;
            } elseif (config('app.mode') == 'division' && $training->user->division == config('app.owner_code')) {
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

        $membersNotInDivision = User::whereNotIn(config('app.mode'), $divisions)->get();
        $activeMembersNotInDivision = User::getActiveAtcMembers($membersNotInDivision->pluck('id')->toArray())
            ->load(['atcActivity', 'endorsements.areas']);

        $activeMembersNotInDivision->each(function (User $member) use (&$count): void {
            $atcActivitiesToSetAsInactive = $member->atcActivity
                ->where('atc_active', true)
                ->whereNotIn('area_id', $member->visitingAreas()->pluck('id'));

            if ($atcActivitiesToSetAsInactive->isEmpty()) {
                return;
            }

            // Set as ATC Inactive
            AtcActivity::whereIn('id', $atcActivitiesToSetAsInactive->pluck('id'))->update(['atc_active' => false]);

            $count++;
        });

        $this->info($count . ' users affected.');

        $this->info('Done');
    }
}
