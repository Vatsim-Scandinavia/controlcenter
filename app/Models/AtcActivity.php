<?php

namespace App\Models;

use anlutro\LaravelSettings\Facade as Setting;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class AtcActivity extends Model
{
    /**
     * Days of grace a Visitor gets when their activity is first tracked.
     */
    private const VISITOR_GRACE_PERIOD_DAYS = 30;

    protected $fillable = ['user_id', 'area_id', 'hours', 'start_of_grace_period', 'atc_active', 'last_online', 'hours_in_period'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'atc_active' => 'boolean',
        'last_online' => 'datetime',
        'start_of_grace_period' => 'datetime',
        'hours' => 'double',
        'hours_in_period' => 'double',
    ];

    /**
     * Grace periods last atcActivityGracePeriod months from their start, so
     * backdate the start to make a Visitor's grace end after
     * VISITOR_GRACE_PERIOD_DAYS.
     */
    public static function visitorGracePeriodStart(): Carbon
    {
        return now()
            ->subMonths((int) Setting::get('atcActivityGracePeriod', 12))
            ->addDays(self::VISITOR_GRACE_PERIOD_DAYS);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}
