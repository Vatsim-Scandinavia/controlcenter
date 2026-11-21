<?php

namespace App\Console\Commands;

use anlutro\LaravelSettings\Facade as Setting;
use App\Models\AtcActivity;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;

class UpdateAtcReactivate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:atc:reactivate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set users that meet ATC hours to active state again';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        if (! Setting::get('atcActivityAllowReactivation')) {
            $this->error('This command is only available when reactivation setting is enabled');

            return Command::FAILURE;
        }

        $count = 0;

        if (Setting::get('atcActivityBasedOnTotalHours', true)) {

            $inactiveUsers = User::with(['atcActivity', 'endorsements.areas'])->whereHas('atcActivity', function (Builder $query): void {
                $query->where('atc_active', false);
            })->get();

            foreach ($inactiveUsers as $user) {
                $totalHours = $user->atcActivity->sum('hours');
                $trackedActivityIds = $user->trackedAtcActivity()->modelKeys();

                if ($totalHours >= Setting::get('atcActivityRequirement') && $trackedActivityIds !== []) {
                    AtcActivity::whereIn('id', $trackedActivityIds)->update(['atc_active' => 1]);
                    $count++;
                }
            }

        } else {

            $atcHourRecords = AtcActivity::with('user.endorsements.areas')
                ->where('atc_active', false)
                ->where('hours', '>=', Setting::get('atcActivityRequirement'))
                ->get();
            foreach ($atcHourRecords as $record) {
                if ($record->user->tracksAtcActivityInArea($record->area_id)) {
                    $record->atc_active = true;
                    $record->save();
                    $count++;
                }
            }

        }

        $this->info('Successfully reactivated ' . $count . ' users/records!');

        return Command::SUCCESS;
    }
}
