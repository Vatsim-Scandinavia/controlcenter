<?php

namespace App\Models;

use App\Helpers\LogName;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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

    /** Whether this is a Visiting endorsement that is neither revoked nor expired. */
    public function isCurrentVisiting(): bool
    {
        return $this->type === 'VISITING' && ! $this->revoked && ! $this->expired;
    }

    /**
     * A Visitor's activity only counts while their Visiting endorsement is
     * current, so end it in the endorsement's areas as soon as it is revoked
     * or expires rather than at the next nightly sweep.
     */
    protected static function booted(): void
    {
        static::updated(function (Endorsement $endorsement): void {
            if ($endorsement->type === 'VISITING' && $endorsement->wasChanged(['revoked', 'expired'])) {
                $endorsement->user()->first()?->deactivateUntrackedAtcActivity();
            }
        });
    }

    /**
     * Visiting endorsements that are neither revoked nor expired.
     *
     * @param  Builder<self>  $query
     */
    public function scopeCurrentVisiting(Builder $query): void
    {
        $query->where('type', 'VISITING')->where('revoked', false)->where('expired', false);
    }

    public function ratings()
    {
        return $this->belongsToMany(Rating::class);
    }

    public function positions()
    {
        return $this->belongsToMany(Position::class);
    }

    public function areas()
    {
        return $this->belongsToMany(Area::class);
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
