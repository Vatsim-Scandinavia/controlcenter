<?php

namespace App\Http\Controllers;

use anlutro\LaravelSettings\Facade as Setting;
use App\Models\Area;
use App\Models\Rating;
use App\Models\User;
use App\Services\AtcActivityService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\View\View;

class RosterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $areaId, AtcActivityService $atcActivityService): View
    {

        $area = Area::findOrFail($areaId);
        $qualificationPeriod = Setting::get('atcActivityQualificationPeriod', 12);

        // Visitors stay listed after their endorsement expires, until it is revoked
        $visitorIds = User::outsideDivision()
            ->whereHas('visitingEndorsements', function (Builder $query) use ($area): void {
                $query->unrevoked()->whereHas('areas', fn (Builder $query): Builder => $query->where('areas.id', $area->id));
            })
            ->pluck('id')
            ->all();

        // Users with an active row in the area that counts, and the area's Visitors, with that area's hours
        $users = User::query()
            ->leftJoin('atc_activities as area_activity', function (JoinClause $join) use ($area): void {
                $join->on('area_activity.user_id', '=', 'users.id')->where('area_activity.area_id', $area->id);
            })
            ->select('users.*', 'area_activity.last_online', 'area_activity.hours_in_period', 'area_activity.hours')
            ->where(function (Builder $query) use ($area, $visitorIds, $atcActivityService): void {
                $atcActivityService->whereHasActiveCountedRow($query, $area)->orWhereIn('users.id', $visitorIds);
            })
            ->with(['endorsements.ratings', 'visitingEndorsements.areas', 'atcActivity'])
            ->get();

        // Get ratings that are not VATSIM ratings which belong to the area
        $ratings = Rating::whereHas('areas', function (Builder $query) use ($areaId) {
            $query->where('area_id', $areaId);
        })->whereNull('vatsim_rating')->get()->sortBy('name');

        return view('roster', compact('users', 'visitorIds', 'ratings', 'area', 'qualificationPeriod'));
    }
}
