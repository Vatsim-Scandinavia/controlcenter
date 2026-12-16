<?php

namespace App\Console\Commands;

use anlutro\LaravelSettings\Facade as Setting;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use App\Notifications\InactivityNotification;
use App\Services\AtcActivityService;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

class UpdateAtcActivity extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:atc:activity {user?*} {--dry-run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update activity status for users';

    /**
     * Execute the console command.
     */
    public function handle(AtcActivityService $atcActivityService): int
    {
        // Arguments and options
        $this->info('Starting activity checks ...');
        $optionalUserIdFilter = $this->argument('user');

        $dryRun = false;
        if ($this->option('dry-run') != null) {
            $dryRun = true;
        }

        // Get users with an active row that counts, and the rows whose hours and grace period lapsed
        $activeUsers = $atcActivityService->activeControllers($optionalUserIdFilter)->load(['atcActivity', 'visitingEndorsements.areas']);
        $atcActivitiesToSetAsInactive = $activeUsers->flatMap(fn (User $user): Collection => $atcActivityService->lapsedActivity($user));

        if ($dryRun) {
            $this->info('[DRY RUN] We would have made ' . $atcActivitiesToSetAsInactive->count() . ' areas inactive');
            $this->info('[DRY RUN] Specifically: ' . $atcActivitiesToSetAsInactive->pluck('id'));

            return Command::SUCCESS;
        }

        // Execute updates on relevant areas
        $this->info('Making ' . $atcActivitiesToSetAsInactive->count() . ' areas inactive');
        AtcActivity::whereIn('id', $atcActivitiesToSetAsInactive->pluck('id'))->update(['atc_active' => false]);

        // Only once if all areas are counted as one, per area if counted per area
        if (Setting::get('atcActivityBasedOnTotalHours', true)) {

            $sentToUsers = collect();
            foreach ($atcActivitiesToSetAsInactive as $atcActivity) {

                // Skip if already sent to this user
                if ($sentToUsers->contains($atcActivity->user->id)) {
                    continue;
                }

                // Send one notification to the user going inactive
                $atcActivity->user->notify(new InactivityNotification($atcActivity->user));
                $sentToUsers->push($atcActivity->user->id);
            }
        } else {
            foreach ($atcActivitiesToSetAsInactive as $atcActivity) {
                // Send notification(s) to all users who went inactive per area
                $atcActivity->user->notify(new InactivityNotification($atcActivity->user, $atcActivity->area));
            }
        }

        return Command::SUCCESS;
    }
}
