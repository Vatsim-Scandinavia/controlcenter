<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * A Visiting endorsement: it makes a controller outside the division a
 * Visitor in its areas.
 *
 * Unlike the other endorsement types it grants no qualification. It sets a
 * person's status towards the division, which decides where their ATC
 * activity counts. It shares the endorsements table with the other types,
 * which this model narrows to type VISITING.
 */
class VisitingEndorsement extends Endorsement
{
    public const TYPE = 'VISITING';

    protected $table = 'endorsements';

    /**
     * Narrow the shared table to Visiting endorsements, and give new ones that type.
     */
    protected static function booted(): void
    {
        static::addGlobalScope('visiting', function (Builder $query): void {
            $query->where($query->qualifyColumn('type'), self::TYPE);
        });

        static::creating(function (VisitingEndorsement $endorsement): void {
            $endorsement->type = self::TYPE;
        });
    }

    /**
     * Polymorphic relations, such as the activity log, keep recording these
     * rows as plain endorsements.
     */
    public function getMorphClass(): string
    {
        return (new Endorsement)->getMorphClass();
    }

    /**
     * The pivot tables are named after Endorsement, so name them here.
     */
    public function areas(): BelongsToMany
    {
        return $this->belongsToMany(Area::class, 'area_endorsement', 'endorsement_id');
    }

    /**
     * The rating the endorsement is issued for.
     */
    public function ratings(): BelongsToMany
    {
        return $this->belongsToMany(Rating::class, 'endorsement_rating', 'endorsement_id');
    }

    /**
     * Positions linked to the endorsement. Visiting endorsements use none today.
     */
    public function positions(): BelongsToMany
    {
        return $this->belongsToMany(Position::class, 'endorsement_position', 'endorsement_id');
    }

    /**
     * Whether the endorsement is neither revoked nor expired. Matches scopeCurrent().
     */
    public function isCurrent(): bool
    {
        return ! $this->revoked && ! $this->expired;
    }

    /**
     * Whether the endorsement covers the area.
     */
    public function coversArea(Area $area): bool
    {
        return $this->areas->contains('id', $area->id);
    }

    /**
     * Endorsements that are neither revoked nor expired. Matches isCurrent().
     *
     * @param  Builder<self>  $query
     */
    public function scopeCurrent(Builder $query): void
    {
        $query->unrevoked()->where($query->qualifyColumn('expired'), false);
    }

    /**
     * Unrevoked endorsements, expired or not. Rosters and the
     * visitor list keep showing a Visitor after their endorsement expires.
     *
     * @param  Builder<self>  $query
     */
    public function scopeUnrevoked(Builder $query): void
    {
        $query->where($query->qualifyColumn('revoked'), false);
    }
}
