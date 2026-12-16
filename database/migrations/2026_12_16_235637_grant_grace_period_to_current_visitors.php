<?php

use anlutro\LaravelSettings\Facade as Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The Visitor grace period, in days.
     */
    private const GRACE_PERIOD_DAYS = 30;

    /**
     * The value of VatsimRating::S1.
     */
    private const S1_RATING = 2;

    /**
     * Visitors now need ATC activity to control, like Members. Give every
     * current Visitor 30 days of grace in each endorsed area, so they are
     * not blocked on deploy and have time to log hours.
     *
     * A missing row is created active with 0 hours. An existing row is made
     * active and keeps a longer grace period. Running this twice changes
     * nothing more.
     */
    public function up(): void
    {
        $now = now();
        $graceUntil = $now->copy()->addDays(self::GRACE_PERIOD_DAYS);

        foreach ($this->visitorAreas()->get() as $visitorArea) {
            $row = ['user_id' => $visitorArea->user_id, 'area_id' => $visitorArea->area_id];

            DB::table('atc_activities')->insertOrIgnore($row + [
                'hours' => 0,
                'atc_active' => true,
                'grace_until' => $graceUntil,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('atc_activities')->where($row)->update(['atc_active' => true, 'updated_at' => $now]);

            DB::table('atc_activities')->where($row)
                ->where(fn (Builder $query): Builder => $query->whereNull('grace_until')->orWhere('grace_until', '<', $graceUntil))
                ->update(['grace_until' => $graceUntil]);
        }
    }

    /**
     * The granted rows look like any other, so they stay.
     */
    public function down(): void
    {
        //
    }

    /**
     * Each (user, area) covered by a current Visiting endorsement of a user
     * rated S1 or above outside the division.
     *
     * This is a frozen copy of the rules in User::isInDivision and
     * VisitingEndorsement::scopeCurrent: a migration must not change with
     * model code written later.
     */
    private function visitorAreas(): Builder
    {
        $mode = config('app.mode') === 'subdivision' ? 'subdivision' : 'division';
        $divisionCodes = [config('app.owner_code')];

        if ($mode === 'subdivision') {
            $divisionCodes = [...$divisionCodes, ...array_map('trim', explode(',', (string) Setting::get('trainingSubDivisions')))];
        }

        return DB::table('endorsements')
            ->join('area_endorsement', 'area_endorsement.endorsement_id', '=', 'endorsements.id')
            ->join('users', 'users.id', '=', 'endorsements.user_id')
            ->where('endorsements.type', 'VISITING')
            ->where('endorsements.revoked', false)
            ->where('endorsements.expired', false)
            ->where('users.rating', '>=', self::S1_RATING)
            ->where(function (Builder $query) use ($mode, $divisionCodes): void {
                $query->whereNull('users.' . $mode)
                    ->orWhereNotIn('users.' . $mode, array_filter($divisionCodes));
            })
            ->select('endorsements.user_id', 'area_endorsement.area_id')
            ->distinct();
    }
};
