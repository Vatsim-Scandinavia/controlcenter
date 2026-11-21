<?php

namespace App\Models;

use anlutro\LaravelSettings\Facade as Setting;
use App\Exceptions\PolicyMethodMissingException;
use App\Exceptions\PolicyMissingException;
use App\Helpers\TrainingStatus;
use App\Helpers\VatsimRating;
use App\Services\PermissionMatrix;
use App\Support\AreaScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection as SupportCollection;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    public $timestamps = false;

    protected $casts = [
        'last_login' => 'datetime',
        'last_activity' => 'datetime',
        'last_inactivity_warning' => 'datetime',
        'rating' => VatsimRating::class,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'email', 'first_name', 'last_name', 'rating', 'rating_short', 'rating_long', 'region', 'division', 'subdivision', 'atc_active', 'last_login', 'access_token', 'refresh_token', 'token_expires',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'remember_token',
    ];

    public function roleAssignments()
    {
        return $this->hasMany(RoleAssignment::class);
    }

    public static function allWithRole($roles)
    {
        $roles = (array) $roles;

        return User::whereHas('roleAssignments', function ($query) use ($roles) {
            $query->whereIn('role', $roles);
        })->get();
    }

    /**
     * Find all users granted the given permission, mirroring hasPermission():
     * without an area, holding the permission anywhere is sufficient; with an
     * area, the assignment must be global or in that area.
     *
     * @return Collection<int, User>
     */
    public static function allWithPermission(string $permission, ?Area $area = null): Collection
    {
        $allowedRoles = app(PermissionMatrix::class)->rolesFor($permission);

        if (empty($allowedRoles)) {
            return (new User)->newCollection();
        }

        return User::whereHas('roleAssignments', function ($query) use ($allowedRoles, $area) {
            $query->whereIn('role', $allowedRoles);

            if ($area !== null) {
                $query->where(function ($areaQuery) use ($area) {
                    $areaQuery->whereNull('area_id')
                        ->orWhere('area_id', $area->id);
                });
            }
        })->get();
    }

    /**
     * Find all users with queried group in the specified area
     *
     * @param  Area  $area  the area to check for
     * @return Illuminate\Database\Eloquent\Collection
     */
    public static function allActiveInArea(Area $area)
    {
        $query = User::join('atc_activities', 'users.id', '=', 'atc_activities.user_id')
            ->where('atc_activities.area_id', $area->id)
            ->where('atc_activities.atc_active', true)
            ->select('users.*', 'atc_activities.last_online', 'atc_activities.hours_in_period', 'atc_activities.hours', 'atc_activities.start_of_grace_period')
            ->with(['endorsements']);

        if (Setting::get('atcActivityBasedOnTotalHours')) {
            $query->where(function ($query) {
                $query->where('atc_activities.start_of_grace_period', '>', now()->subMonths(Setting::get('atcActivityGracePeriod', 12)))
                    ->orWhere('atc_activities.hours', '>=', 0);
            });
        } else {
            $query->where(function ($query) {
                $query->where('atc_activities.start_of_grace_period', '>', now()->subMonths(Setting::get('atcActivityGracePeriod', 12)))
                    ->orWhere('atc_activities.hours', '>=', Setting::get('atcActivityRequirement', 10));
            });
        }

        return $query->get();
    }

    public function endorsements()
    {
        return $this->hasMany(Endorsement::class);
    }

    public function trainings()
    {
        return $this->hasMany(Training::class);
    }

    public function trainingActivities()
    {
        return $this->hasMany(TrainingActivity::class);
    }

    public function trainingReports()
    {
        return $this->hasMany(TrainingReport::class, 'written_by_id');
    }

    public function teaches()
    {
        return $this->belongsToMany(Training::class, 'training_mentor')->withPivot('expire_at');
    }

    /**
     * Check is this user is teaching the queried user
     *
     * @param  User  $user  to check for
     * @return bool
     */
    public function isTeaching(User $user)
    {
        return $this->teaches->where('user_id', $user->id)->count() > 0;
    }

    public function ratings()
    {
        return $this->belongsToMany(Rating::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function vote()
    {
        return $this->hasMany(Vote::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'assignee_user_id');
    }

    public function atcActivity()
    {
        return $this->hasMany(AtcActivity::class);
    }

    public function getNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function submittedFeedback()
    {
        return $this->hasMany(Feedback::class, 'submitter_user_id');
    }

    public function receivedFeedback()
    {
        return $this->hasMany(Feedback::class, 'reference_user_id');
    }

    public function getPersonalNotificationEmailAttribute()
    {
        return $this->email;
    }

    public function getWorkNotificationEmailAttribute()
    {
        if ($this->setting_workmail_address) {
            return $this->setting_workmail_address;
        }

        return $this->email;
    }

    /**
     * Check if the user is associated with our organisation
     */
    public function isMember(): bool
    {
        return
            (config('app.mode') == 'subdivision' && $this->subdivision == config('app.owner_code'))
            || (config('app.mode') == 'division' && $this->division == config('app.owner_code'));
    }

    /**
     * Whether the user's ATC activity counts in the area: Members in every
     * area, Visitors only in areas their current Visiting endorsement covers.
     */
    public function tracksAtcActivityInArea(int $areaId): bool
    {
        return $this->isMember() || $this->visitingAreas()->contains('id', $areaId);
    }

    /**
     * The user's AtcActivity rows in areas where their activity counts.
     *
     * @return Collection<int, AtcActivity>
     */
    public function trackedAtcActivity(): Collection
    {
        return $this->atcActivity->filter(fn (AtcActivity $activity): bool => $this->tracksAtcActivityInArea($activity->area_id));
    }

    /**
     * Deactivate active AtcActivity rows in areas where the user's activity
     * no longer counts.
     *
     * @return int The number of rows deactivated.
     */
    public function deactivateUntrackedAtcActivity(): int
    {
        $untrackedActivityIds = $this->atcActivity
            ->where('atc_active', true)
            ->reject(fn (AtcActivity $activity): bool => $this->tracksAtcActivityInArea($activity->area_id))
            ->modelKeys();

        return AtcActivity::whereIn('id', $untrackedActivityIds)->update(['atc_active' => false]);
    }

    /**
     * Start the visitor grace period in each area the user's current Visiting
     * endorsement covers. Each (user, area) row is made active, and created
     * with 0 hours if missing. A later grace start is kept. Members are
     * skipped, as their activity follows the normal rules. Users below S1
     * are skipped, as they are not Visitors.
     */
    public function startVisitorGracePeriod(): void
    {
        if ($this->isMember() || ! $this->rating->isGreaterThanOrEqual(VatsimRating::S1)) {
            return;
        }

        $gracePeriodStart = AtcActivity::visitorGracePeriodStart();

        foreach ($this->visitingAreas() as $area) {
            $activity = AtcActivity::firstOrNew(['user_id' => $this->id, 'area_id' => $area->id], ['hours' => 0]);
            $activity->atc_active = true;

            if ($activity->start_of_grace_period === null || $activity->start_of_grace_period->lessThan($gracePeriodStart)) {
                $activity->start_of_grace_period = $gracePeriodStart;
            }

            $activity->save();
        }

        $this->unsetRelation('atcActivity');
    }

    /**
     * Check if the user is active as ATC
     */
    public function isAtcActive(?Area $area = null): bool
    {
        if (Setting::get('atcActivityBasedOnTotalHours')) {

            $atLeastOneAreaActive = $this->hasActiveAtcActivity();

            $hasEnoughHours = $this->atcActivity->sum('hours') >= Setting::get('atcActivityRequirement', 10);
            $isInGracePeriod = $this->atcActivity->where('start_of_grace_period', '>', now()->subMonths(Setting::get('atcActivityGracePeriod', 12)))->count() > 0;

            return $atLeastOneAreaActive && ($hasEnoughHours || $isInGracePeriod);
        } else {
            return $this->hasActiveAtcActivity($area);
        }

    }

    /**
     * Whether the user has an active AtcActivity row, optionally in one area.
     * Uses the loaded relation when present to avoid a query per user.
     */
    private function hasActiveAtcActivity(?Area $area = null): bool
    {
        if ($this->relationLoaded('atcActivity')) {
            $activities = $this->atcActivity->where('atc_active', true);

            return ($area ? $activities->where('area_id', $area->id) : $activities)->isNotEmpty();
        }

        $query = AtcActivity::where('user_id', $this->id)->where('atc_active', true);

        if ($area) {
            $query->where('area_id', $area->id);
        }

        return $query->exists();
    }

    /**
     * Check if the user is allowed to control online.
     *
     * A Visiting endorsement does not grant access on its own. Visitors must
     * be ATC active in the area, like Members.
     */
    public function isAllowedToControlOnline(?Area $area = null): bool
    {
        if (
            ! $this->isAtcActive($area) &&
            ! $this->hasActiveTrainings(false, $area) &&
            ! $this->hasRecentlyCompletedTraining()
        ) {
            return false;
        }

        return true;
    }

    /**
     * Fetch members that are active as ATC.
     *
     * @return EloquentCollection<User>
     */
    public static function getActiveAtcMembers(array $userIds = [])
    {
        $query = User::where('rating', '>=', VatsimRating::S1->value)
            ->whereHas('atcActivity', function ($query) {
                $query->where('atc_active', true);
            });

        if (! empty($userIds)) {
            $query->whereIn('id', $userIds);
        }

        return $query->get();
    }

    /**
     * Fetch members that are active as ATC and associated with the sub-/division,
     * including current Visitors.
     *
     * @return EloquentCollection<User>
     */
    public static function getAssociatedActiveAtcMembers(bool $onlyCheckActiveControllers = true, array $userIds = [])
    {
        $query = User::where('rating', '>=', VatsimRating::S1->value)
            ->where(config('app.mode'), config('app.owner_code'));

        if (! empty($userIds)) {
            $query->whereIn('id', $userIds);
        }

        if ($onlyCheckActiveControllers) {
            $query->whereHas('atcActivity', function ($query) {
                $query->where('atc_active', true);
            });
        }

        $visitors = self::getCurrentVisitors($onlyCheckActiveControllers, $userIds);

        return $query->get()->merge($visitors);
    }

    /**
     * Fetch users with a current (non-revoked, non-expired) VISITING
     * endorsement. When $onlyCheckActiveControllers is true, a Visitor is
     * still included if any endorsed Area has no AtcActivity row yet: that
     * Area has never been synced, which is not the same as going inactive.
     *
     * @param  array<int, int>  $userIds
     * @return Collection<int, User>
     */
    private static function getCurrentVisitors(bool $onlyCheckActiveControllers, array $userIds = []): Collection
    {
        $query = User::where('rating', '>=', VatsimRating::S1->value)
            ->whereHas('endorsements', fn (Builder $query): Builder => $query->currentVisiting());

        if (! empty($userIds)) {
            $query->whereIn('id', $userIds);
        }

        if ($onlyCheckActiveControllers) {
            $query->where(function (Builder $query): void {
                $query->whereHas('atcActivity', function (Builder $query): void {
                    $query->where('atc_active', true);
                })->orWhereHas('endorsements', function (Builder $query): void {
                    $query->currentVisiting()->whereHas('areas', function (Builder $query): void {
                        $query->whereNotExists(function (QueryBuilder $query): void {
                            $query->from('atc_activities')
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
     * Fetch controllers currently allowed to control online.
     *
     * Only users with an active AtcActivity row, an active training or a
     * recently completed training can qualify, so narrow to those first and
     * load only the trainings that isAllowedToControlOnline() reads.
     *
     * @return Collection<int, User>
     */
    public static function getControllersAllowedToControlOnline(): Collection
    {
        $relevantTrainings = function (Builder|HasMany $query): void {
            $query->where(function (Builder $query): void {
                $query->active()->orWhere(fn (Builder $query): Builder => $query->recentlyCompleted());
            });
        };

        return User::with(['atcActivity', 'trainings' => $relevantTrainings, 'trainings.ratings'])
            ->where(function (Builder $query) use ($relevantTrainings): void {
                $query->whereHas('atcActivity', fn (Builder $query): Builder => $query->where('atc_active', true))
                    ->orWhereHas('trainings', $relevantTrainings);
            })
            ->get()
            ->filter(fn (User $user): bool => $user->isAllowedToControlOnline())
            ->values();
    }

    /**
     * Get the models allowed for the user to be viewed.
     *
     * @return mixed
     *
     * @throws PolicyMethodMissingException
     * @throws PolicyMissingException
     */
    public function viewableModels($class, array $options = [], array $with = [])
    {
        if (policy($class) == null) {
            throw new PolicyMissingException();
        }

        if (! method_exists(policy($class), 'view')) {
            throw new PolicyMethodMissingException('The view method does not exist on the policy.');
        }

        $models = $class::where($options)->with($with)->get();

        foreach ($models as $key => $model) {
            if ($this->cannot('view', $model)) {
                $models->pull($key);
            }
        }

        return $models;
    }

    /**
     * @return mixed
     *
     * @throws PolicyMethodMissingException
     * @throws PolicyMissingException
     */
    public function mentoringTrainings()
    {
        $trainings = Training::where('status', '>=', TrainingStatus::PRE_TRAINING)->whereHas('mentors', function ($query) {
            $query->where('user_id', $this->id);
        })->with([
            'area',
            'ratings',
            'reports',
            'user',
            'trainingSessions' => fn ($query) => $query
                ->where('time_end', '>=', now())
                ->with('position'),
        ])->orderBy('id')->get();

        return $trainings;
    }

    /**
     * Get a inline string of ratings associated areas for mentoring.
     *
     * @return string
     */
    public function getInlineMentoringAreas()
    {
        $areas = Area::whereHas('mentors', function ($query) {
            $query->where('users.id', $this->id);
        })->get();

        return $areas ? $areas->pluck('name')->implode(' & ') : ' - ';
    }

    /**
     * Return whether or not the user has active trainings.
     * A area can be provided to check if the user has an active training in the specified area.
     */
    public function hasActiveTrainings(bool $includeWaiting, ?Area $area = null): bool
    {
        if ($this->relationLoaded('trainings')) {
            $trainings = $area ? $this->trainings->where('area_id', $area->id) : $this->trainings;

            return $trainings->contains(fn (Training $training): bool => $training->isActive($includeWaiting));
        }

        $query = $this->trainings()->active($includeWaiting);

        if ($area) {
            $query->where('area_id', $area->id);
        }

        return $query->exists();
    }

    /**
     * Return the active training for the user
     */
    public function getActiveTraining(TrainingStatus $minStatus = TrainingStatus::IN_QUEUE, ?Area $area = null): ?Training
    {
        if ($area == null) {
            return $this->trainings()->where([['status', '>=', $minStatus->value]])->first();
        }

        return $this->trainings()->where([['status', '>=', $minStatus->value], ['area_id', '=', $area->id]])->first();
    }

    /**
     * Return if the user has specified FACILITY endorsement
     *
     * @return bool
     */
    public function hasEndorsementRating(Rating $rating)
    {
        foreach ($this->endorsements->where('type', 'FACILITY')->where('revoked', false)->where('expired', false) as $e) {
            foreach ($e->ratings as $r) {
                if ($r->id == $rating->id) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Return if the user has an active endorsement of type
     *
     * @param  bool  $onlyInfinteEndorsements
     * @return bool
     */
    public function hasActiveEndorsement(string $type)
    {
        return Endorsement::where('user_id', $this->id)->where('type', $type)->where('revoked', false)->where('expired', false)->exists();
    }

    /**
     * Return if the user has recently finished a training
     *
     * @param  string  $type
     * @return bool
     */
    public function hasRecentlyCompletedTraining()
    {
        $training = $this->trainings->first(fn (Training $training): bool => $training->isRecentlyCompleted());

        if ($training == null || $training->isFacilityTraining() || $training->type != 1) {
            return false;
        }

        return true;
    }

    /**
     * Areas covered by the user's current (non-revoked, non-expired)
     * Visiting endorsement(s).
     *
     * @return SupportCollection<int, Area>
     */
    public function visitingAreas(): SupportCollection
    {
        return $this->endorsements
            ->filter(fn (Endorsement $endorsement): bool => $endorsement->isCurrentVisiting())
            ->flatMap(fn (Endorsement $endorsement): Collection => $endorsement->areas)
            ->unique('id')
            ->values();
    }

    /**
     * Whether the user holds a current (non-revoked, non-expired) Visiting endorsement.
     */
    public function isVisiting(): bool
    {
        return $this->endorsements->contains(fn (Endorsement $endorsement): bool => $endorsement->isCurrentVisiting());
    }

    /**
     * Return if user is an examiner
     *
     * @return bool
     */
    public function isExaminer(?Area $area = null)
    {
        $query = $this->endorsements()
            ->where('type', 'EXAMINER')
            ->where('revoked', false)
            ->where('expired', false);

        if ($area === null) {
            return $query->exists();
        }

        return $query->whereHas('areas', function ($q) use ($area) {
            $q->where('areas.id', $area->id);
        })->exists();
    }

    public function hasPermission(string $permission, ?Area $area = null): bool
    {
        $allowedRoles = app(PermissionMatrix::class)->rolesFor($permission);
        if (empty($allowedRoles)) {
            return false;
        }

        return $this->hasRole($allowedRoles, $area);
    }

    public function hasGlobalPermission(string $permission): bool
    {
        $allowedRoles = app(PermissionMatrix::class)->rolesFor($permission);

        if (empty($allowedRoles)) {
            return false;
        }

        return $this->hasGlobalRole($allowedRoles);
    }

    public function accessibleAreasForPermission(string $permission): AreaScope
    {
        $allowedRoles = app(PermissionMatrix::class)->rolesFor($permission);

        if (empty($allowedRoles)) {
            return AreaScope::forAreas(collect());
        }

        $assignments = $this->roleAssignments->whereIn('role', $allowedRoles);

        if ($assignments->whereNull('area_id')->isNotEmpty()) {
            return AreaScope::global();
        }

        $areaIds = $assignments->whereNotNull('area_id')->pluck('area_id');

        return AreaScope::forAreas(
            $areaIds->isEmpty() ? collect() : Area::whereIn('id', $areaIds)->get()
        );
    }

    public function hasRole($roles, ?Area $area = null): bool
    {
        $roles = (array) $roles;

        foreach ($this->roleAssignments->whereIn('role', $roles) as $assignment) {
            // If no specific area is requested, just having the role anywhere is sufficient
            if ($area === null) {
                return true;
            }
            // If a specific area is requested, it must match or the role must be global
            if ($assignment->area_id === null || $assignment->area_id == $area->id) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if the user holds any of the given roles as a global (area-less) assignment.
     *
     * @param  string|array<string>  $roles
     */
    public function hasGlobalRole($roles): bool
    {
        return $this->roleAssignments
            ->whereIn('role', (array) $roles)
            ->whereNull('area_id')
            ->isNotEmpty();
    }
}
