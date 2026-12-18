<?php

namespace App\Services;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use App\Models\VisitingEndorsement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

/**
 * The single home for the ATC activity rules: where a user's activity counts,
 * who is active as ATC, who may control online, and which controllers the
 * activity jobs and lists pick up.
 *
 * AtcActivity rows store facts: hours, grace_until, and atc_active, which
 * only says the inactivity check has not deactivated the row. Whether a row
 * counts is decided here at read time: a user in the division counts in
 * every area, a Visitor only in the areas their current Visiting endorsement
 * covers. Each PHP predicate has a query constraint that must agree with it.
 *
 * Commands, controllers, policies and views ask this service (or the thin
 * delegates on User) instead of repeating the rules. See docs/activity.md.
 */
class AtcActivityService
{
    /**
     * Whether the user's activity counts in the area: in every area for a
     * user in the division, otherwise only in areas a current Visiting
     * endorsement covers.
     */
    public function countsIn(User $user, Area $area): bool
    {
        return $user->isInDivision() || $this->visitingAreaIds($user)->contains($area->id);
    }

    /**
     * The user's AtcActivity rows in areas where their activity counts.
     * Matches whereCounted().
     *
     * @return Collection<int, AtcActivity>
     */
    public function countedActivity(User $user): Collection
    {
        if ($user->isInDivision()) {
            return $user->atcActivity;
        }

        $visitingAreaIds = $this->visitingAreaIds($user);

        return $user->atcActivity
            ->filter(fn (AtcActivity $activity): bool => $visitingAreaIds->contains($activity->area_id))
            ->values();
    }

    /**
     * Whether the user is active as ATC, optionally in one area.
     * Matches whereAtcActive().
     *
     * Only rows that count are read. In per-area mode a row is active while
     * the inactivity check has not deactivated it. In total-hours mode the
     * user needs one active row, and enough hours across the rows that count
     * or a grace period in one of them. Asked about an area, the user's
     * activity must also count there.
     */
    public function isAtcActive(User $user, ?Area $area = null): bool
    {
        if ($area !== null && ! $this->countsIn($user, $area)) {
            return false;
        }

        $counted = $this->countedActivity($user);
        $active = $counted->filter(fn (AtcActivity $activity): bool => $activity->atc_active);

        if (Setting::get('atcActivityBasedOnTotalHours')) {
            return $active->isNotEmpty() && $this->meetsTotalHours($counted);
        }

        if ($area !== null) {
            return $active->contains('area_id', $area->id);
        }

        return $active->isNotEmpty();
    }

    /**
     * Whether the user may control online, optionally in one area.
     * Without an area it matches whereAllowedToControlOnline().
     */
    public function isAllowedToControlOnline(User $user, ?Area $area = null): bool
    {
        $user->loadMissing('trainings');

        return $user->isVisiting($area)
            || $this->isAtcActive($user, $area)
            || $user->hasActiveTrainings(false, $area)
            || $user->hasRecentlyCompletedTraining();
    }

    /**
     * Constrain an AtcActivity query to rows that count. Matches countedActivity().
     *
     * @param  Builder<AtcActivity>  $activities
     * @return Builder<AtcActivity>
     */
    public function whereCounted(Builder $activities): Builder
    {
        return $activities->where(function (Builder $query): void {
            $query->whereHas('user', fn (Builder $user): Builder => $user->inDivision())
                ->orWhereHas('user.visitingEndorsements', function (Builder $endorsement): void {
                    $endorsement->current()->whereHas('areas', function (Builder $area): void {
                        $area->whereColumn('areas.id', 'atc_activities.area_id');
                    });
                });
        });
    }

    /**
     * Constrain a User query to users whose activity counts in the area: users
     * in the division, and Visitors whose current Visiting endorsement covers
     * the area. Without an area, any current Visiting endorsement will do.
     * Matches countsIn().
     *
     * @param  Builder<User>  $users
     * @return Builder<User>
     */
    public function whereCountsIn(Builder $users, ?Area $area = null): Builder
    {
        return $users->where(function (Builder $query) use ($area): void {
            $query->inDivision()->orWhereHas('visitingEndorsements', function (Builder $endorsement) use ($area): void {
                $endorsement->current();

                if ($area !== null) {
                    $endorsement->whereHas('areas', fn (Builder $areas): Builder => $areas->where('areas.id', $area->id));
                }
            });
        });
    }

    /**
     * Constrain a User query to users with an active AtcActivity row that
     * counts, optionally in one area.
     *
     * @param  Builder<User>  $users
     * @return Builder<User>
     */
    public function whereHasActiveCountedRow(Builder $users, ?Area $area = null): Builder
    {
        return $users->whereHas('atcActivity', function (Builder $activity) use ($area): void {
            $this->whereCounted($activity)->where('atc_active', true);

            if ($area !== null) {
                $activity->where('area_id', $area->id);
            }
        });
    }

    /**
     * Constrain a User query to users active as ATC, optionally in one area.
     * Matches isAtcActive().
     *
     * @param  Builder<User>  $users
     * @return Builder<User>
     */
    public function whereAtcActive(Builder $users, ?Area $area = null): Builder
    {
        $totalHours = (bool) Setting::get('atcActivityBasedOnTotalHours');

        return $users->where(function (Builder $query) use ($area, $totalHours): void {
            if ($area !== null) {
                $this->whereCountsIn($query, $area);
            }

            $this->whereHasActiveCountedRow($query, $totalHours ? null : $area);

            if ($totalHours) {
                $countedHours = $this->whereCounted(AtcActivity::query())
                    ->whereColumn('atc_activities.user_id', 'users.id')
                    ->selectRaw('coalesce(sum(atc_activities.hours), 0)');

                $query->where(function (Builder $query) use ($countedHours): void {
                    // "? + 0" makes the database compare numbers: settings come back as strings, and SQLite ranks any number below any string
                    $query->whereRaw('(' . $countedHours->toSql() . ') >= ? + 0', [...$countedHours->getBindings(), Setting::get('atcActivityRequirement', 10)])
                        ->orWhereHas('atcActivity', fn (Builder $activity): Builder => $this->whereCounted($activity)->inGracePeriod());
                });
            }
        });
    }

    /**
     * Constrain a User query to users allowed to control online.
     * Matches isAllowedToControlOnline() without an area.
     *
     * @param  Builder<User>  $users
     * @return Builder<User>
     */
    public function whereAllowedToControlOnline(Builder $users): Builder
    {
        return $users->where(function (Builder $query): void {
            $query->whereHas('visitingEndorsements', fn (Builder $endorsement): Builder => $endorsement->current())
                ->orWhere(fn (Builder $query): Builder => $this->whereAtcActive($query))
                ->orWhereHas('trainings', fn (Builder $training): Builder => $training->active())
                ->orWhereHas('trainings', fn (Builder $training): Builder => $training->recentlyCompletedStandard());
        });
    }

    /**
     * Whether counted rows meet the total-hours rule: enough hours across
     * them, or a grace period in one of them.
     *
     * @param  Collection<int, AtcActivity>  $counted
     */
    private function meetsTotalHours(Collection $counted): bool
    {
        return $counted->sum('hours') >= Setting::get('atcActivityRequirement', 10)
            || $counted->contains(fn (AtcActivity $activity): bool => $activity->isInGracePeriod());
    }

    /**
     * Ids of the areas the user's current Visiting endorsements cover.
     *
     * @return SupportCollection<int, int>
     */
    private function visitingAreaIds(User $user): SupportCollection
    {
        $user->loadMissing('visitingEndorsements.areas');

        return $user->visitingEndorsements
            ->filter(fn (VisitingEndorsement $endorsement): bool => $endorsement->isCurrent())
            ->flatMap(fn (VisitingEndorsement $endorsement): SupportCollection => $endorsement->areas->pluck('id'))
            ->unique()
            ->values();
    }

    /**
     * Controllers rated S1 or above with an active AtcActivity row.
     *
     * @param  array<int, int>  $userIds  limit to these users; empty means all
     * @return Collection<int, User>
     */
    public function activeControllers(array $userIds = []): Collection
    {
        $query = User::where('rating', '>=', VatsimRating::S1->value)
            ->whereHas('atcActivity', function (Builder $query): void {
                $query->where('atc_active', true);
            });

        if (! empty($userIds)) {
            $query->whereIn('id', $userIds);
        }

        return $query->get();
    }

    /**
     * Controllers rated S1 or above in the owning (sub)division, whose hours
     * the hours sync updates.
     *
     * @param  bool  $includeInactive  also include controllers with no active row
     * @param  array<int, int>  $userIds  limit to these users; empty means all
     * @return Collection<int, User>
     */
    public function associatedControllers(bool $includeInactive = false, array $userIds = []): Collection
    {
        $query = User::where('rating', '>=', VatsimRating::S1->value)
            ->where(config('app.mode'), config('app.owner_code'));

        if (! empty($userIds)) {
            $query->whereIn('id', $userIds);
        }

        if (! $includeInactive) {
            $query->whereHas('atcActivity', function (Builder $query): void {
                $query->where('atc_active', true);
            });
        }

        return $query->get();
    }

    /**
     * Users with an active AtcActivity row in the area, with that row's
     * last_online, hours_in_period, hours and grace_until selected
     * onto each user.
     *
     * @return Collection<int, User>
     */
    public function activeInArea(Area $area): Collection
    {
        $query = User::join('atc_activities', 'users.id', '=', 'atc_activities.user_id')
            ->where('atc_activities.area_id', $area->id)
            ->where('atc_activities.atc_active', true)
            ->select('users.*', 'atc_activities.last_online', 'atc_activities.hours_in_period', 'atc_activities.hours', 'atc_activities.grace_until')
            ->with(['endorsements']);

        if (Setting::get('atcActivityBasedOnTotalHours')) {
            $query->where(function (Builder $query): void {
                $query->where('atc_activities.grace_until', '>', now())
                    ->orWhere('atc_activities.hours', '>=', 0);
            });
        } else {
            $query->where(function (Builder $query): void {
                $query->where('atc_activities.grace_until', '>', now())
                    ->orWhere('atc_activities.hours', '>=', Setting::get('atcActivityRequirement', 10));
            });
        }

        return $query->get();
    }
}
