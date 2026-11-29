<?php

namespace App\Models;

use anlutro\LaravelSettings\Facade as Setting;
use App\Exceptions\PolicyMethodMissingException;
use App\Exceptions\PolicyMissingException;
use App\Helpers\TrainingStatus;
use App\Helpers\VatsimRating;
use App\Services\PermissionMatrix;
use App\Support\AreaScope;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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
     * Check if the user is active as ATC
     *
     * @return bool
     */
    public function isAtcActive(?Area $area = null)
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
     * Check if the user is allowed to control online
     *
     * @return bool
     */
    public function isAllowedToControlOnline(?Area $area = null)
    {
        // A Visiting endorsement does not grant access on its own. Visitors
        // must be ATC active in the area, like Members.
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

        return $query->get()->merge($visitors)->unique('id')->values();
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
            ->whereHas('endorsements', fn ($query) => $query->currentVisiting());

        if (! empty($userIds)) {
            $query->whereIn('id', $userIds);
        }

        if ($onlyCheckActiveControllers) {
            $query->where(function ($query) {
                $query->whereHas('atcActivity', function ($query) {
                    $query->where('atc_active', true);
                })->orWhereHas('endorsements', function ($query) {
                    $query->currentVisiting()->whereHas('areas', function ($query) {
                        $query->whereNotExists(function ($query) {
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
     * Fetch controllers currently allowed to control online: the eligible
     * pool for feedback submission and editing. Only users with an active
     * AtcActivity row, an ongoing training or a training completed in the
     * last week can qualify, so narrow to those first and load only the
     * trainings the eligibility check reads.
     *
     * @return Collection<int, User>
     */
    public static function getFeedbackEligibleControllers(): Collection
    {
        $relevantTrainings = function ($query) {
            $query->where(function ($query) {
                $query->where('status', '>=', TrainingStatus::PRE_TRAINING->value)
                    ->orWhere(function ($query) {
                        $query->where('status', TrainingStatus::COMPLETED->value)
                            ->where('closed_at', '>', now()->subDays(7));
                    });
            });
        };

        return User::with(['atcActivity', 'trainings' => $relevantTrainings])
            ->where(function ($query) use ($relevantTrainings) {
                $query->whereHas('atcActivity', fn ($query) => $query->where('atc_active', true))
                    ->orWhereHas('trainings', $relevantTrainings);
            })
            ->get()
            ->filter(fn (User $user) => $user->isAllowedToControlOnline())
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
        $minStatus = $includeWaiting ? TrainingStatus::IN_QUEUE : TrainingStatus::PRE_TRAINING;

        if ($this->relationLoaded('trainings')) {
            $trainings = $area ? $this->trainings->where('area_id', $area->id) : $this->trainings;

            return $trainings->filter(fn (Training $t) => $t->status->isGreaterThanOrEqual($minStatus))->isNotEmpty();
        }

        $query = $this->trainings()->where('status', '>=', $minStatus->value);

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
        $training = $this->trainings->where('status', TrainingStatus::COMPLETED)->where('closed_at', '>', Carbon::now()->subDays(7))->first();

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
            ->where('type', 'VISITING')
            ->where('revoked', false)
            ->where('expired', false)
            ->flatMap(fn (Endorsement $endorsement) => $endorsement->areas)
            ->unique('id')
            ->values();
    }

    /**
     * Return if user is visiting
     *
     * @return bool
     */
    public function isVisiting(?Area $area = null)
    {
        if ($area == null) {
            return $this->endorsements->where('type', 'VISITING')->where('revoked', false)->where('expired', false)->count();
        }

        // Check if the user has an active examiner endorsement for the area
        if ($this->endorsements->where('type', 'VISITING')->where('revoked', false)->where('expired', false)->first()) {
            return $this->endorsements->where('type', 'VISITING')->where('revoked', false)->where('expired', false)->first()->areas()->wherePivot('area_id', $area->id)->count();
        }

        return false;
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
