<?php

namespace App\Services;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\AtcActivity;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * The single home for the ATC activity rules: who is active as ATC, who may
 * control online, and which controllers the activity jobs and lists pick up.
 *
 * Commands, controllers, policies and views ask this service (or the thin
 * delegates on User) instead of repeating the rules. See docs/activity.md.
 */
class AtcActivityService
{
    /**
     * Whether the user is active as ATC, optionally in one area.
     */
    public function isAtcActive(User $user, ?Area $area = null): bool
    {
        if (Setting::get('atcActivityBasedOnTotalHours')) {

            $atLeastOneAreaActive = AtcActivity::where('user_id', $user->id)->where('atc_active', true)->exists();

            $hasEnoughHours = $user->atcActivity->sum('hours') >= Setting::get('atcActivityRequirement', 10);
            $isInGracePeriod = $user->atcActivity->where('start_of_grace_period', '>', now()->subMonths(Setting::get('atcActivityGracePeriod', 12)))->count() > 0;

            return $atLeastOneAreaActive && ($hasEnoughHours || $isInGracePeriod);
        }

        if ($area) {
            return AtcActivity::where('user_id', $user->id)->where('atc_active', true)->where('area_id', $area->id)->exists();
        }

        return AtcActivity::where('user_id', $user->id)->where('atc_active', true)->exists();
    }

    /**
     * Whether the user may control online, optionally in one area.
     */
    public function isAllowedToControlOnline(User $user, ?Area $area = null): bool
    {
        return $user->isVisiting($area)
            || $this->isAtcActive($user, $area)
            || $user->hasActiveTrainings(false, $area)
            || $user->hasRecentlyCompletedTraining();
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
     * last_online, hours_in_period, hours and start_of_grace_period selected
     * onto each user.
     *
     * @return Collection<int, User>
     */
    public function activeInArea(Area $area): Collection
    {
        $query = User::join('atc_activities', 'users.id', '=', 'atc_activities.user_id')
            ->where('atc_activities.area_id', $area->id)
            ->where('atc_activities.atc_active', true)
            ->select('users.*', 'atc_activities.last_online', 'atc_activities.hours_in_period', 'atc_activities.hours', 'atc_activities.start_of_grace_period')
            ->with(['endorsements']);

        if (Setting::get('atcActivityBasedOnTotalHours')) {
            $query->where(function (Builder $query): void {
                $query->where('atc_activities.start_of_grace_period', '>', now()->subMonths(Setting::get('atcActivityGracePeriod', 12)))
                    ->orWhere('atc_activities.hours', '>=', 0);
            });
        } else {
            $query->where(function (Builder $query): void {
                $query->where('atc_activities.start_of_grace_period', '>', now()->subMonths(Setting::get('atcActivityGracePeriod', 12)))
                    ->orWhere('atc_activities.hours', '>=', Setting::get('atcActivityRequirement', 10));
            });
        }

        return $query->get();
    }
}
