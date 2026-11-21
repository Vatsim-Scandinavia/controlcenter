<?php

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\VatsimRating;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Visitors now need ATC activity to control, like local controllers.
     * Give every current visitor an active row with the same 30-day grace
     * period in each endorsed area, so they are not blocked and have time to
     * log hours. Existing rows are reactivated and get the same grace.
     * Grace periods last atcActivityGracePeriod months from their start, so
     * the start is backdated to make it end after 30 days.
     */
    public function up(): void
    {
        $now = now();
        $startOfGracePeriod = now()->subMonths((int) Setting::get('atcActivityGracePeriod', 12))->addDays(30);

        $existingRowIds = DB::table('atc_activities')
            ->joinSub($this->visitorAreas(), 'visitor_areas', function (JoinClause $join): void {
                $join->on('visitor_areas.user_id', '=', 'atc_activities.user_id')
                    ->on('visitor_areas.area_id', '=', 'atc_activities.area_id');
            })
            ->pluck('atc_activities.id');

        DB::table('atc_activities')
            ->whereIn('id', $existingRowIds)
            ->update([
                'atc_active' => true,
                'start_of_grace_period' => $startOfGracePeriod,
                'updated_at' => $now,
            ]);

        $missingRows = $this->visitorAreas()
            ->whereNotExists(function (Builder $query): void {
                $query->from('atc_activities')
                    ->whereColumn('atc_activities.user_id', 'endorsements.user_id')
                    ->whereColumn('atc_activities.area_id', 'area_endorsement.area_id');
            })
            ->get();

        $rows = $missingRows->map(fn (object $row): array => [
            'user_id' => $row->user_id,
            'area_id' => $row->area_id,
            'hours' => 0,
            'atc_active' => true,
            'start_of_grace_period' => $startOfGracePeriod,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        foreach ($rows->chunk(500) as $chunk) {
            DB::table('atc_activities')->insert($chunk->all());
        }
    }

    /**
     * The seeded rows are indistinguishable from synced ones, so they stay.
     */
    public function down(): void
    {
        //
    }

    /**
     * Each (user, area) pair covered by a current Visiting endorsement held by
     * a rated controller outside the owning (sub)division.
     *
     * This repeats the rules in User and Endorsement on purpose: a migration
     * must not depend on model code that can change later.
     */
    private function visitorAreas(): Builder
    {
        $membershipColumn = 'users.' . config('app.mode');

        return DB::table('endorsements')
            ->join('area_endorsement', 'area_endorsement.endorsement_id', '=', 'endorsements.id')
            ->join('users', 'users.id', '=', 'endorsements.user_id')
            ->where('endorsements.type', 'VISITING')
            ->where('endorsements.revoked', false)
            ->where('endorsements.expired', false)
            ->where('users.rating', '>=', VatsimRating::S1->value)
            ->where(function (Builder $query) use ($membershipColumn): void {
                $query->whereNull($membershipColumn)
                    ->orWhere($membershipColumn, '!=', config('app.owner_code'));
            })
            ->select('endorsements.user_id', 'area_endorsement.area_id')
            ->distinct();
    }
};
