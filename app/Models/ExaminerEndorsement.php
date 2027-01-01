<?php

namespace App\Models;

use App\Helpers\VatsimRating;
use Illuminate\Database\Eloquent\Builder;

/**
 * An Examiner endorsement: it lets its holder examine in its areas, up to
 * and including the rating it is issued for.
 *
 * It shares the endorsements table with the other types, which this model
 * narrows to type EXAMINER.
 */
class ExaminerEndorsement extends Endorsement
{
    public const TYPE = 'EXAMINER';

    protected $table = 'endorsements';

    /**
     * Narrow the shared table to Examiner endorsements, and give new ones that type.
     */
    protected static function booted(): void
    {
        static::addGlobalScope('examiner', function (Builder $query): void {
            $query->where($query->qualifyColumn('type'), self::TYPE);
        });

        static::creating(function (ExaminerEndorsement $endorsement): void {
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
     * Endorsements that qualify their holder to examine the rating. An
     * examiner examines the rating they are endorsed for and every one below.
     *
     * @param  Builder<self>  $query
     */
    public function scopeCanExamine(Builder $query, VatsimRating $rating): void
    {
        $query->whereHas('ratings', fn (Builder $query): Builder => $query->where('vatsim_rating', '>=', $rating->value));
    }
}
