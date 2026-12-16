<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AtcActivity extends Model
{
    protected $fillable = ['user_id', 'area_id', 'hours', 'grace_until', 'atc_active', 'last_online', 'hours_in_period'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'atc_active' => 'boolean',
        'last_online' => 'datetime',
        'grace_until' => 'datetime',
        'hours' => 'double',
        'hours_in_period' => 'double',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    /**
     * Whether the row's grace period has not ended yet. Matches scopeInGracePeriod().
     */
    public function isInGracePeriod(): bool
    {
        return $this->grace_until?->isFuture() === true;
    }

    /**
     * Rows whose grace period has not ended yet.
     *
     * @param  Builder<self>  $query
     */
    public function scopeInGracePeriod(Builder $query): void
    {
        $query->where($query->qualifyColumn('grace_until'), '>', now());
    }

    /**
     * Make the user's row in the area active and give it grace until the
     * given moment, creating the row if missing. A longer grace period
     * already running is kept. A row created at the same moment elsewhere
     * is picked up instead of inserted twice.
     */
    public static function grantGracePeriod(User $user, Area $area, Carbon $until): self
    {
        $activity = self::createOrFirst(['user_id' => $user->id, 'area_id' => $area->id], ['hours' => 0]);
        $activity->atc_active = true;
        $activity->extendGracePeriod($until);
        $activity->save();

        return $activity;
    }

    /**
     * Make the grace period last at least until the given moment. A grace
     * period only ever grows, so a longer one already running is kept.
     */
    public function extendGracePeriod(Carbon $until): void
    {
        if ($this->grace_until === null || $this->grace_until->lessThan($until)) {
            $this->grace_until = $until;
        }
    }
}
