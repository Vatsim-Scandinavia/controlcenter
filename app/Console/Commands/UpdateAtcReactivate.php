<?php

namespace App\Console\Commands;

use anlutro\LaravelSettings\Facade as Setting;
use App\Services\AtcActivityService;
use Illuminate\Console\Command;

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
     */
    public function handle(AtcActivityService $atcActivityService): int
    {
        if (! Setting::get('atcActivityAllowReactivation')) {
            $this->error('This command is only available when reactivation setting is enabled');

            return Command::FAILURE;
        }

        $count = $atcActivityService->reactivateQualifyingActivity();

        $this->info('Successfully reactivated ' . $count . ' users/records!');

        return Command::SUCCESS;
    }
}
