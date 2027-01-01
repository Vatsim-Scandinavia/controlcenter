<?php

namespace App\Models;

use App\Helpers\LogName;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Endorsement extends Model
{
    use HasFactory, LogsActivity;

    protected $casts = [
        'valid_from' => 'datetime',
        'valid_to' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(LogName::Endorsement)
            ->logOnly(['type', 'valid_from', 'valid_to', 'expired', 'revoked', 'user_id'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    /**
     * The pivot tables and keys are named here and below because the models
     * for a single type inherit these relations, and Eloquent would otherwise
     * derive the names from those models.
     *
     * @return BelongsToMany<Rating, $this>
     */
    public function ratings(): BelongsToMany
    {
        return $this->belongsToMany(Rating::class, 'endorsement_rating', 'endorsement_id');
    }

    /**
     * @return BelongsToMany<Position, $this>
     */
    public function positions(): BelongsToMany
    {
        return $this->belongsToMany(Position::class, 'endorsement_position', 'endorsement_id');
    }

    /**
     * @return BelongsToMany<Area, $this>
     */
    public function areas(): BelongsToMany
    {
        return $this->belongsToMany(Area::class, 'area_endorsement', 'endorsement_id');
    }

    /**
     * Whether the endorsement is neither revoked nor expired. Matches scopeCurrent().
     */
    public function isCurrent(): bool
    {
        return ! $this->revoked && ! $this->expired;
    }

    /**
     * Endorsements that are neither revoked nor expired. Matches isCurrent().
     *
     * @param  Builder<self>  $query
     */
    public function scopeCurrent(Builder $query): void
    {
        $query->where($query->qualifyColumn('revoked'), false)
            ->where($query->qualifyColumn('expired'), false);
    }

    /**
     * Whether the endorsement covers the area. Matches scopeCoveringArea().
     */
    public function coversArea(Area $area): bool
    {
        return $this->areas->contains('id', $area->id);
    }

    /**
     * Endorsements that cover the area. Matches coversArea().
     *
     * @param  Builder<self>  $query
     */
    public function scopeCoveringArea(Builder $query, Area $area): void
    {
        $query->whereHas('areas', fn (Builder $query): Builder => $query->where('areas.id', $area->id));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function issuedBy()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function revokedBy()
    {
        return $this->belongsTo(User::class, 'revoked_by');
    }
}
