<?php

namespace App\Models;

use App\Helpers\InterestStatus;
use App\Helpers\LogName;
use App\Helpers\TrainingStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Spatie\Activitylog\Support\LogOptions;

class Training extends Model
{
    use HasFactory;

    /**
     * The Standard training type, see TrainingController::$types.
     */
    public const TYPE_STANDARD = 1;

    /**
     * How many days a completed training still counts as recently completed.
     */
    private const RECENTLY_COMPLETED_DAYS = 7;

    /**
     * Idle activity log options not used until LogsActivity is used.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(LogName::Training)
            ->logOnly(['status', 'type', 'user_id', 'paused_at', 'closed_reason'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    protected $guarded = [];

    protected $table = 'trainings';

    protected $casts = [
        'started_at' => 'datetime',
        'closed_at' => 'datetime',
        'status' => TrainingStatus::class,
    ];

    /**
     * Get the URL to the training page.
     */
    public function path(): string
    {
        return route('training.show', ['training' => $this->id]);
    }

    /**
     * Update the status of the training, keeping the related timestamps consistent.
     *
     * @param  TrainingStatus  $newStatus  the new status to set
     * @param  bool  $expiredInterest  whether this update expired an interest request
     */
    public function updateStatus(TrainingStatus $newStatus, bool $expiredInterest = false): void
    {
        $changes = $this->resolveStatusChanges($newStatus, $expiredInterest);

        if (! empty($changes)) {
            $this->update($changes);
        }
    }

    /**
     * Resolve the attribute changes for a status transition, applying any
     * related-table side effects, without persisting the training itself.
     *
     * This lets callers batch the status change together with their own
     * attribute changes into a single save, so the activity log records one
     * entry per request rather than one per individual write.
     *
     * @return array<string, mixed>
     */
    public function resolveStatusChanges(TrainingStatus $newStatus, bool $expiredInterest = false): array
    {
        $oldStatus = $this->fresh()->status;

        if ($newStatus === $oldStatus) {
            return [];
        }

        $changes = ['status' => $newStatus];

        if ($oldStatus->isClosed() && $newStatus->isOpen()) {
            $this->ratings()->newPivotQuery()->whereNotNull('partially_completed_at')
                ->update(['partially_completed_at' => null]);
            $this->unsetRelation('ratings');
        }

        // Training was put back in queue
        if ($newStatus === TrainingStatus::IN_QUEUE) {
            $changes['started_at'] = null;
            $changes['closed_at'] = null;
        }

        // Training is active or completed
        if ($newStatus->isInProgress() || $newStatus === TrainingStatus::COMPLETED) {
            // In case someone resurrects a closed training
            if ($oldStatus->isClosed()) {
                $changes['closed_at'] = null;
            }

            if (! isset($this->started_at)) {
                $changes['started_at'] = now();
            }

            $this->expireInterests($expiredInterest);
        }

        // Training is completed or closed
        if ($newStatus->isClosed()) {
            $changes['closed_at'] = now();

            // Expire all related interests, as they only cause problems if the training is re-opened.
            $this->expireInterests($expiredInterest);

            // If the training is paused, sum up the length and unpause.
            if (isset($this->paused_at)) {
                $changes['paused_at'] = null;
                $changes['paused_length'] = $this->paused_length + (int) Carbon::create($this->paused_at)->diffInSeconds(Carbon::now(), true);
            }
        }

        return $changes;
    }

    /**
     * Expire all active interests for this training.
     *
     * We assume the student is contacted and interested when their training status changes positively.
     */
    protected function expireInterests(bool $expiredInterest): void
    {
        TrainingInterest::where([['training_id', $this->id], ['expired', false]])
            ->update(['updated_at' => now(), 'expired' => $expiredInterest ? InterestStatus::EXPIRED : InterestStatus::CLOSED]);
    }

    /**
     * Get an inline string of ratings associated with a training.
     */
    public function getInlineRatings(bool $vatsimRatingOnly = false): string
    {
        $ratings = $vatsimRatingOnly
            ? $this->ratings->whereNotNull('vatsim_rating')
            : $this->ratings;

        return $ratings->pluck('name')->implode(' + ');
    }

    /**
     * Get an inline string of mentors associated with a training.
     */
    public function getInlineMentors(): string
    {
        return $this->mentors->pluck('name')->implode(' & ');
    }

    /**
     * Trainings that are active: past the queue, or in it too when waiting counts.
     *
     * @param  Builder<self>  $query
     * @param  bool  $includeWaiting  whether trainings still in the queue count as active
     */
    public function scopeActive(Builder $query, bool $includeWaiting = false): void
    {
        $query->where('status', '>=', self::activeMinStatus($includeWaiting)->value);
    }

    /**
     * Trainings completed within the last RECENTLY_COMPLETED_DAYS days.
     *
     * @param  Builder<self>  $query
     */
    public function scopeRecentlyCompleted(Builder $query): void
    {
        $query->where('status', TrainingStatus::COMPLETED->value)
            ->where('closed_at', '>', self::recentlyCompletedCutoff());
    }

    /**
     * Standard trainings for a VATSIM rating completed within the last
     * RECENTLY_COMPLETED_DAYS days. Facility trainings do not count.
     * Matches isRecentlyCompletedStandard().
     *
     * @param  Builder<self>  $query
     */
    public function scopeRecentlyCompletedStandard(Builder $query): void
    {
        $query->recentlyCompleted()
            ->where('type', self::TYPE_STANDARD)
            ->whereDoesntHave('ratings', fn (Builder $rating): Builder => $rating->whereNull('vatsim_rating'));
    }

    /**
     * Whether the training is active. Matches scopeActive().
     *
     * @param  bool  $includeWaiting  whether trainings still in the queue count as active
     */
    public function isActive(bool $includeWaiting = false): bool
    {
        return $this->status->isGreaterThanOrEqual(self::activeMinStatus($includeWaiting));
    }

    /**
     * Whether the training was completed within the last RECENTLY_COMPLETED_DAYS days.
     * Matches scopeRecentlyCompleted().
     */
    public function isRecentlyCompleted(): bool
    {
        return $this->status === TrainingStatus::COMPLETED
            && $this->closed_at?->greaterThan(self::recentlyCompletedCutoff()) === true;
    }

    /**
     * Whether the training is a Standard training for a VATSIM rating completed
     * within the last RECENTLY_COMPLETED_DAYS days. Facility trainings do not
     * count. Matches scopeRecentlyCompletedStandard().
     */
    public function isRecentlyCompletedStandard(): bool
    {
        return $this->isRecentlyCompleted()
            && $this->type == self::TYPE_STANDARD
            && ! $this->isFacilityTraining();
    }

    /**
     * The lowest status that counts as an active training.
     */
    private static function activeMinStatus(bool $includeWaiting): TrainingStatus
    {
        return $includeWaiting ? TrainingStatus::IN_QUEUE : TrainingStatus::PRE_TRAINING;
    }

    /**
     * The moment after which a completed training counts as recently completed.
     */
    private static function recentlyCompletedCutoff(): Carbon
    {
        return Carbon::now()->subDays(self::RECENTLY_COMPLETED_DAYS);
    }

    /**
     * Check if training holds one or multiple MAE specific ratings.
     */
    public function isFacilityTraining(): bool
    {
        return $this->ratings->whereNull('vatsim_rating')->isNotEmpty();
    }

    /**
     * Check if training holds any VATSIM GCAP rating.
     */
    public function hasVatsimRatings(): bool
    {
        return $this->ratings->whereNotNull('vatsim_rating')->isNotEmpty();
    }

    /**
     * Get highest VATSIM GCAP rating.
     */
    public function getHighestVatsimRating(): ?Rating
    {
        return $this->ratings
            ->whereNotNull('vatsim_rating')
            ->sortByDesc(fn (Rating $rating) => $rating->vatsim_rating->value)
            ->first();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Area, $this>
     */
    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    /**
     * Get the training reports for the training.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(TrainingReport::class);
    }

    /**
     * Get the examinations for the training.
     */
    public function examinations(): HasMany
    {
        return $this->hasMany(TrainingExamination::class);
    }

    /**
     * @return BelongsToMany<Rating, $this>
     */
    public function ratings(): BelongsToMany
    {
        return $this->belongsToMany(Rating::class)->withPivot('completed_at', 'partially_completed_at');
    }

    /**
     * The ratings of this training that are still to be earned.
     *
     * @return Collection<int, Rating>
     */
    public function outstandingRatings(): Collection
    {
        return $this->ratings->filter(function (Rating $rating) {
            $pivot = $rating->getRelation('pivot');

            return $rating->vatsim_rating === null
                ? $pivot->partially_completed_at === null
                : $pivot->completed_at === null;
        });
    }

    public function completableParts(): Collection
    {
        $outstanding = $this->outstandingRatings();
        $nextRating = $outstanding->whereNotNull('vatsim_rating')
            ->sortBy(fn (Rating $rating) => $rating->vatsim_rating->value)
            ->take(1);

        $tiers = $outstanding->whereNull('vatsim_rating')->whereIn('endorsement_type', ['T1', 'T2']);
        if ($tiers->isEmpty() || $this->user->rating === null) {
            return $nextRating;
        }

        $eligible = $this->area->ratings()->newPivotQuery()
            ->where('required_vatsim_rating', '<=', $this->user->rating->value)
            ->pluck('rating_id');

        return $nextRating->concat($tiers->whereIn('id', $eligible));
    }

    /**
     * Get the mentors for the training.
     */
    public function mentors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'training_mentor')->withPivot('expire_at');
    }

    /**
     * Get training interests of this training.
     */
    public function interests(): HasMany
    {
        return $this->hasMany(TrainingInterest::class);
    }

    /**
     * Get training activities log of this training.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(TrainingActivity::class);
    }

    /**
     * Get the tasks related to the training.
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'subject_training_id');
    }

    /**
     * Get every booking of the student that is tagged as a training session.
     *
     * Bookings are only linked to the student, so this spans all of the student's
     * trainings and areas. Use bookedSessions() for the ones belonging to this training.
     */
    public function trainingSessions(): HasMany
    {
        return $this->hasMany(Booking::class, 'user_id', 'user_id')
            ->where('training', true)
            ->where('deleted', false)
            ->orderBy('time_start');
    }

    /**
     * Get the training sessions booked for this training.
     *
     * A student only has one open training at a time, so while this training is in
     * progress the student's sessions on positions in its area belong to it.
     *
     * The area comes from each training, which a relation constraint can't reach when
     * eager loading trainings in bulk, so the sessions are filtered here instead.
     *
     * @return Collection<int, Booking>
     */
    public function bookedSessions(): Collection
    {
        if (! $this->status->isInProgress()) {
            return collect();
        }

        return $this->trainingSessions
            ->loadMissing('position')
            ->filter(fn (Booking $booking) => $booking->position?->area_id === $this->area_id)
            ->values();
    }

    /**
     * Get the one time links associated with the training.
     */
    public function onetimelink(): HasMany
    {
        return $this->hasMany(OneTimeLink::class);
    }
}
