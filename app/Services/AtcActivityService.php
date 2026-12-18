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
use Illuminate\Database\Query\Builder as QueryBuilder;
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
     * Days of grace a Visitor gets in an endorsed area.
     */
    public const VISITOR_GRACE_PERIOD_DAYS = 30;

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

        if ($this->basedOnTotalHours()) {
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
        $totalHours = $this->basedOnTotalHours();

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
                    $query->whereRaw('(' . $countedHours->toSql() . ') >= ? + 0', [...$countedHours->getBindings(), $this->hoursRequirement()])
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
        return $counted->sum('hours') >= $this->hoursRequirement()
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
     * Controllers rated S1 or above with an active AtcActivity row that counts.
     *
     * @param  array<int, int>  $userIds  limit to these users; empty means all
     * @return Collection<int, User>
     */
    public function activeControllers(array $userIds = []): Collection
    {
        $query = $this->whereHasActiveCountedRow(User::where('rating', '>=', VatsimRating::S1->value));

        if (! empty($userIds)) {
            $query->whereIn('id', $userIds);
        }

        return $query->get();
    }

    /**
     * The user's rows the inactivity check deactivates: active rows that
     * count whose hours and grace period have lapsed.
     *
     * In total-hours mode that is every active row that counts, once the
     * hours across those rows fall short and none of them is in grace. In
     * per-area mode it is each active row that counts with too few hours of
     * its own and no grace. Rows that do not count are left alone.
     *
     * @return Collection<int, AtcActivity>
     */
    public function lapsedActivity(User $user): Collection
    {
        $counted = $this->countedActivity($user);
        $requirement = $this->hoursRequirement();

        if ($this->basedOnTotalHours()) {
            if ($this->meetsTotalHours($counted)) {
                return new Collection;
            }

            return $counted->filter(fn (AtcActivity $activity): bool => $activity->atc_active)->values();
        }

        return $counted
            ->filter(fn (AtcActivity $activity): bool => $activity->atc_active && $activity->hours < $requirement && ! $activity->isInGracePeriod())
            ->values();
    }

    /**
     * Turn inactive rows back on once their hours meet the requirement again.
     *
     * In total-hours mode the counted rows of a user whose hours across
     * those rows meet it. In per-area mode each counted row with enough hours
     * of its own. Rows that do not count stay off. Using the same hours as
     * lapsedActivity() keeps the two from undoing each other every night.
     *
     * @return int The number of users (total-hours mode) or rows reactivated.
     */
    public function reactivateQualifyingActivity(): int
    {
        $requirement = $this->hoursRequirement();

        if ($this->basedOnTotalHours()) {
            $qualifyingActivity = User::with(['atcActivity', 'visitingEndorsements.areas'])
                ->whereHas('atcActivity', fn (Builder $query): Builder => $query->where('atc_active', false))
                ->get()
                ->map(fn (User $user): Collection => $this->countedActivity($user))
                ->filter(fn (Collection $counted): bool => $counted->sum('hours') >= $requirement);

            AtcActivity::whereIn('id', $qualifyingActivity->flatMap(fn (Collection $counted): array => $counted->modelKeys()))
                ->update(['atc_active' => true]);

            return $qualifyingActivity->count();
        }

        return $this->whereCounted(AtcActivity::query())
            ->where('atc_active', false)
            ->where('hours', '>=', $requirement)
            ->update(['atc_active' => true]);
    }

    /**
     * Controllers rated S1 or above whose hours the hours sync updates:
     * users in the division, and current Visitors.
     *
     * Unless $includeInactive, a controller needs an active row that
     * counts. A Visitor is still included while an endorsed area has no row
     * yet: that area was never synced, which is not the same as going
     * inactive, and the sync gives it the Visitor grace period.
     *
     * @param  bool  $includeInactive  also include controllers with no active row
     * @param  array<int, int>  $userIds  limit to these users; empty means all
     * @return Collection<int, User>
     */
    public function associatedControllers(bool $includeInactive = false, array $userIds = []): Collection
    {
        $query = $this->whereCountsIn(User::where('rating', '>=', VatsimRating::S1->value));

        if (! empty($userIds)) {
            $query->whereIn('id', $userIds);
        }

        if (! $includeInactive) {
            $query->where(function (Builder $query): void {
                $this->whereHasActiveCountedRow($query)
                    ->orWhereHas('visitingEndorsements', function (Builder $endorsement): void {
                        $endorsement->current()->whereHas('areas', function (Builder $area): void {
                            $area->whereNotExists(function (QueryBuilder $activity): void {
                                $activity->from('atc_activities')
                                    ->whereColumn('atc_activities.user_id', 'endorsements.user_id')
                                    ->whereColumn('atc_activities.area_id', 'areas.id');
                            });
                        });
                    });
            });
        }

        return $query->get();
    }

    /**
     * Create the user's first row in an area when the hours sync finds none,
     * or return null when there should be none yet.
     *
     * A Visitor gets a row in each endorsed area at once, active with the
     * Visitor grace period, so they have time to log hours. A user in the
     * division only gets a row once they have hours there, and it starts
     * inactive, as before.
     */
    public function createFirstActivity(User $user, Area $area, float $hours): ?AtcActivity
    {
        if (! $user->isInDivision()) {
            return $this->grantVisitorGracePeriod($user, [$area])->first();
        }

        if ($hours <= 0) {
            return null;
        }

        return AtcActivity::createOrFirst(['user_id' => $user->id, 'area_id' => $area->id], ['hours' => 0]);
    }

    /**
     * Give a Visitor VISITOR_GRACE_PERIOD_DAYS of grace in each given area
     * their current Visiting endorsement covers: the row is made active, and
     * created if missing. A longer grace period already running is kept.
     * Users in the division and users below S1 are not Visitors and get
     * nothing.
     *
     * Safe to repeat and to run alongside the hours sync: a row created at
     * the same moment elsewhere is picked up instead of inserted twice.
     *
     * @param  iterable<int, Area>  $areas
     * @return Collection<int, AtcActivity> the granted rows
     */
    public function grantVisitorGracePeriod(User $user, iterable $areas): Collection
    {
        $granted = new Collection;

        if ($user->isInDivision() || ! $user->rating?->isGreaterThanOrEqual(VatsimRating::S1)) {
            return $granted;
        }

        $graceUntil = now()->addDays(self::VISITOR_GRACE_PERIOD_DAYS);

        foreach ($areas as $area) {
            if (! $this->countsIn($user, $area)) {
                continue;
            }

            $granted->push(AtcActivity::grantGracePeriod($user, $area, $graceUntil));
        }

        $user->unsetRelation('atcActivity');

        return $granted;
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

    /**
     * Whether activity is judged on total hours rather than per area. The
     * default matches the seeded setting.
     */
    private function basedOnTotalHours(): bool
    {
        return (bool) Setting::get('atcActivityBasedOnTotalHours', true);
    }

    /**
     * The hours needed to be or become active. The default matches the
     * seeded setting.
     */
    private function hoursRequirement(): float
    {
        return (float) Setting::get('atcActivityRequirement', 10);
    }
}
