<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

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
