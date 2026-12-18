<?php

use anlutro\LaravelSettings\Facade as Setting;
use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Store when a grace period ends instead of when it started.
     *
     * Readers used to add atcActivityGracePeriod months to the start each
     * time. Storing the end fixes it at grant time, so a later change to the
     * setting no longer moves running grace periods.
     */
    public function up(): void
    {
        Schema::table('atc_activities', function (Blueprint $table): void {
            $table->timestamp('grace_until')->nullable()->after('start_of_grace_period');
        });

        $months = $this->gracePeriodMonths();

        DB::table('atc_activities')->whereNotNull('start_of_grace_period')
            ->chunkById(500, function ($activities) use ($months): void {
                foreach ($activities as $activity) {
                    DB::table('atc_activities')->where('id', $activity->id)->update([
                        'grace_until' => Carbon::parse($activity->start_of_grace_period)->addMonths($months),
                    ]);
                }
            });

        Schema::table('atc_activities', function (Blueprint $table): void {
            $table->dropColumn('start_of_grace_period');
        });
    }

    /**
     * Restore the start from the end, using the current setting.
     */
    public function down(): void
    {
        Schema::table('atc_activities', function (Blueprint $table): void {
            $table->timestamp('start_of_grace_period')->nullable()->after('hours');
        });

        $months = $this->gracePeriodMonths();

        DB::table('atc_activities')->whereNotNull('grace_until')
            ->chunkById(500, function ($activities) use ($months): void {
                foreach ($activities as $activity) {
                    DB::table('atc_activities')->where('id', $activity->id)->update([
                        'start_of_grace_period' => Carbon::parse($activity->grace_until)->subMonths($months),
                    ]);
                }
            });

        Schema::table('atc_activities', function (Blueprint $table): void {
            $table->dropColumn('grace_until');
        });
    }

    private function gracePeriodMonths(): int
    {
        return (int) Setting::get('atcActivityGracePeriod', 12);
    }
};
