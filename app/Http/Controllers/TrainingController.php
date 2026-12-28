<?php

namespace App\Http\Controllers;

use anlutro\LaravelSettings\Facade as Setting;
use App;
use App\Exceptions\PolicyMethodMissingException;
use App\Exceptions\PolicyMissingException;
use App\Helpers\InterestStatus;
use App\Helpers\LogName;
use App\Helpers\TaskStatus;
use App\Helpers\TrainingStatus;
use App\Helpers\VatsimRating;
use App\Models\Area;
use App\Models\Rating;
use App\Models\Task;
use App\Models\Training;
use App\Models\TrainingExamination;
use App\Models\TrainingInterest;
use App\Models\TrainingReport;
use App\Models\User;
use App\Notifications\TrainingClosedNotification;
use App\Notifications\TrainingCreatedNotification;
use App\Notifications\TrainingMentorNotification;
use App\Notifications\TrainingPreStatusNotification;
use App\Services\ActivityLogService;
use App\Services\SoloEndorsementService;
use App\Services\TrainingService;
use App\Tasks\Types\RatingUpgrade;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller for all trainings
 */
class TrainingController extends Controller
{
    /**
     * A list of possible types
     */
    public static $types = [
        1 => ['text' => 'Standard', 'icon' => 'fas fa-circle'],
        2 => ['text' => 'Refresh', 'icon' => 'fas fa-sync'],
        3 => ['text' => 'Transfer', 'icon' => 'fas fa-exchange-alt'],
        4 => ['text' => 'Fast-track', 'icon' => 'fas fa-fast-forward'],
        5 => ['text' => 'Familiarisation', 'icon' => 'fas fa-compress-arrows-alt'],
    ];

    /**
     * A list of possible experiences
     */
    public static $experiences = [
        1 => ['text' => 'New to VATSIM'],
        2 => ['text' => 'Experienced on VATSIM'],
        3 => ['text' => 'Real world pilot'],
        4 => ['text' => 'Real world ATC'],
        5 => ['text' => 'Holding ATC rating from other vACC'],
        6 => ['text' => 'Holding ATC rating from other virtual network'],
    ];

    /**
     * Display a listing of the resource.
     *
     * @throws PolicyMethodMissingException
     * @throws PolicyMissingException
     * @throws AuthorizationException
     */
    public function index(): Factory|View
    {
        $this->authorize('viewActiveRequests', Training::class);

        $openTrainings = Auth::user()->viewableModels(Training::class, [['status', '>=', TrainingStatus::IN_QUEUE]], ['area', 'ratings', 'activities', 'mentors', 'user', 'user.atcActivity'])->sort(function ($a, $b) {
            if ($a->status === $b->status) {
                return $a->created_at->timestamp - $b->created_at->timestamp;
            }

            return $b->status->value - $a->status->value;
        });

        $types = TrainingController::$types;

        return view('training.index', compact('openTrainings', 'types'));
    }

    /**
     * Display a listing of the resource.
     *
     * @throws PolicyMethodMissingException
     * @throws PolicyMissingException
     * @throws AuthorizationException
     */
    public function history(): Factory|View
    {
        $this->authorize('viewHistoricRequests', Training::class);

        $closedTrainings = Auth::user()->viewableModels(Training::class, [['status', '<', TrainingStatus::IN_QUEUE]], ['area', 'reports', 'ratings', 'activities', 'mentors', 'user', 'user.roleAssignments'])->sortByDesc('closed_at');

        $types = TrainingController::$types;

        return view('training.history', compact('closedTrainings', 'types'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     */
    public function apply(): Factory|View|RedirectResponse
    {
        $this->authorize('apply', Training::class);

        // Get relevant user data
        $user = Auth::user();
        $userVatsimRating = $user->rating;

        // Loop through all areas, it's ratings, check if user has already passed and if not, show the appropriate ratings for current level.
        $payload = [];

        foreach (Area::with('ratings')->get() as $area) {
            $availableRatings = collect();
            foreach ($area->ratings as $rating) {
                $reqVatRating = $rating->pivot->required_vatsim_rating;

                // If the rating gives vatsim-rating higher than user already holds || OR if it's endorsement-rating AND user does not hold the endorsement
                if (($rating->vatsim_rating !== null && $rating->vatsim_rating->isGreaterThan($userVatsimRating)) || ($rating->vatsim_rating === null && ! $user->hasEndorsementRating($rating))) {
                    // If the required vatsim rating for the selection is lower or equals the level user has today, make it available
                    if ($reqVatRating <= $userVatsimRating->value) {
                        $rating->hour_requirement = $rating->pivot->hour_requirement;
                        $availableRatings->push($rating);
                    }
                }
            }

            // Bundle the ratings if relevant
            $bundle = [];
            $bundleAmount = 0;

            foreach ($availableRatings as $ratingIndex => $rating) {
                // If the rating is a MAE rating, or it's a VATSIM-rating allowed to bundle with MAEs. AND if the required vatsim rating to apply for the rating is S3 or below (so we don't bundle C1+ MAEs)
                if ($rating->pivot->allow_bundling && $rating->pivot->required_vatsim_rating <= 4) {
                    $bundle['id'] = empty($bundle['id']) ? $rating->id : $bundle['id'] . '+' . $rating->id;
                    $bundle['name'] = empty($bundle['name']) ? $rating->name : $bundle['name'] . ' + ' . $rating->name;
                    if (! isset($bundle['hour_requirement']) || $rating->hour_requirement > $bundle['hour_requirement']) {
                        $bundle['hour_requirement'] = $rating->hour_requirement;
                    }

                    $bundleAmount++;
                    $availableRatings->pull($ratingIndex);
                }
            }

            // Re-add the removed ratings as a bundle
            if ($bundleAmount > 0) {
                $availableRatings->push($bundle);
            }

            // Inject the data into payload
            $atcActivity = $user->atcActivity->firstWhere('area_id', $area->id);
            $payload[$area->id]['name'] = $area->name;
            $payload[$area->id]['data'] = $availableRatings;
            $payload[$area->id]['waitingTime'] = $area->waiting_time ?? 'unknown';
            $payload[$area->id]['atcActive'] = (bool) ($atcActivity && $atcActivity->atc_active);
        }

        // Fetch user's ATC hours
        $vatsimStats = $this->fetchVatsimHours($user);
        if ($vatsimStats instanceof RedirectResponse) {
            return $vatsimStats;
        }

        // Is activity in area required to apply for training?
        $atcActiveRequired = $user->rating->isGreaterThanOrEqual(VatsimRating::S1) && Setting::get('atcActivityBasedOnTotalHours') == false;

        return view('training.apply', [
            'payload' => $payload,
            'atc_hours' => $vatsimStats,
            'atcActiveRequired' => $atcActiveRequired ? 1 : 0,
            'motivation_required' => $userVatsimRating->isLessThanOrEqual(VatsimRating::S1) ? 1 : 0,
        ]);
    }

    /**
     * Create a new instance of the resourcebundle_count
     *
     * @return View
     */
    public function create(Request $request, $prefillUserId = null)
    {
        $this->authorize('create', Training::class);

        $students = User::all();
        $types = TrainingController::$types;

        // Fetch all ratings and add C3 to all areas
        $ratings = Area::with('ratings')->get()->each(function ($area) {
            $area->ratings->push(Rating::where('name', 'C3')->first());
        })->sortBy('name')->toArray();

        return view('training.create', compact('students', 'ratings', 'types', 'prefillUserId'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Training|ResponseFactory|RedirectResponse|Response
     */
    public function store(Request $request)
    {
        $data = $this->validateUpdateDetails();
        $this->authorize('store', [Training::class, $data]);

        if (isset($data['user_id']) && User::find($data['user_id']) == null) {
            return response(['message' => 'The given CID cannot be found in the application database. Please check the user has logged in before.'], 400);
        }

        // Only allow one training request at a time
        if (isset($data['user_id'])) {
            if (User::find($data['user_id'])->hasActiveTrainings(true)) {
                return redirect()->back()->withErrors('The user already has an active training request.');
            }
        } elseif (Auth::user()->hasActiveTrainings(true)) {
            return redirect()->back()->withErrors('You already have an active training request.');
        }

        // Training_level comes from the application, ratings comes from the manual creation, we need to seperate those.
        if (isset($data['training_level'])) {
            $ratings = Rating::find(explode('+', $data['training_level']));

            // Check if user is active in the area if required by setting
            $atcActivityRequired = Auth::user()->rating->isGreaterThanOrEqual(VatsimRating::S1) && Setting::get('atcActivityBasedOnTotalHours') == false;
            $activeInArea = Auth::user()->atcActivity->firstWhere('area_id', $data['training_area']);
            if ($atcActivityRequired && $activeInArea && ! $activeInArea->atc_active) {
                return redirect()->back()->withErrors('You need to be active in the area to apply for training.');
            }

            // Check if user fulfill rating hour requirement
            $vatsimHours = $this->fetchVatsimHours(Auth::user());
            if ($vatsimHours instanceof RedirectResponse) {
                return $vatsimHours;
            }

            // Loop through the ratings applied for
            foreach ($ratings as $rating) {
                // Get the area specific requirements
                foreach ($rating->areas->where('id', $data['training_area']) as $area) {
                    if ($vatsimHours < $area->pivot->hour_requirement) {
                        return redirect()->back()->withErrors('You have insufficient hours on current rating to submit this application.');
                    }
                }
            }
        } elseif (isset($data['ratings'])) {
            $ratings = Rating::find($data['ratings']);

            // Missing fields? Return error
            if (! isset($data['training_area']) || ! isset($data['type'])) {
                return redirect()->back()->withErrors('One or more fields were missing');
            }

            // If it's a refresh training, force the training to refresh all endorsements in respective area or deny the creation
            if ($data['type'] == 2 || $data['type'] == 5) {
                // Ratings supplied in request
                $appliedRatings = $ratings->pluck('name');
                $validRefreshTraining = $this->validRefreshTraining($data['training_area'], $data['user_id'], $appliedRatings);

                if (! $validRefreshTraining['success']) {
                    return redirect()->back()->withErrors('A refresh/familiarisation training requires the student to refresh all of their active endorsements. Add these to the application and try again: ' . $validRefreshTraining['data']->implode(', '));
                }
            }

        } else {
            return redirect()->back()->withErrors('One or more ratings need to be selected to create training request.');
        }

        $training = Training::create([
            'user_id' => $data['user_id'] ?? Auth::id(),
            'created_by' => Auth::id(),
            'area_id' => $data['training_area'],
            'motivation' => $data['motivation'] ?? '',
            'experience' => $data['experience'] ?? null,
            'english_only_training' => array_key_exists('englishOnly', $data),
            'type' => $data['type'] ?? 1,
        ]);

        if (isset($data['comment'])) {
            TrainingActivityController::create($training->id, 'COMMENT', null, null, null, 'Comment from application: ' . $data['comment']);
        }

        $training->ratings()->saveMany($ratings);

        ActivityLogService::info(LogName::Training, 'Created training request ' . $training->id . ' for CID ' . $training->user_id . ' ― Ratings: ' . $ratings->pluck('name') . ' in ' . Area::find($training->area_id)->name);

        // Send confimration mail
        $training->user->notify(new TrainingCreatedNotification($training));

        if ($request->expectsJson()) {
            return $training;
        }

        return redirect()->intended($training->path())->withSuccess('Training successfully created!');
    }

    /**
     * Display the specified resource.
     *
     * @return Factory|View
     *
     * @throws AuthorizationException
     */
    public function show(Training $training)
    {
        $this->authorize('view', $training);

        // The view policy walks training.user/mentors/area for every entry, so eager load it.
        $policyContext = ['training.user', 'training.mentors', 'training.area', 'attachments.file'];
        $examinations = TrainingExamination::where('training_id', $training->id)->with([...$policyContext, 'examiner', 'position'])->get();
        $reports = TrainingReport::where('training_id', $training->id)->with([...$policyContext, 'author'])->get();

        $reportsAndExams = collect($reports)->merge($examinations)
            ->filter(fn ($item) => Gate::allows('view', $item))
            ->sort(function ($a, $b) {
                $aSort = $a instanceof TrainingReport ? Carbon::parse($a->report_date) : Carbon::parse($a->examination_date);
                $bSort = $b instanceof TrainingReport ? Carbon::parse($b->report_date) : Carbon::parse($b->examination_date);

                if ($aSort == $bSort) {
                    return $a instanceof TrainingExamination ? -1 : 1;
                }

                return $aSort > $bSort ? -1 : 1;
            });

        $trainingMentors = $training->area->mentors->sortBy('name');
        $types = TrainingController::$types;
        $experiences = TrainingController::$experiences;
        // Entries written in the same request share a created_at, since training_activity
        // only keeps second precision. Tie-breaking on id keeps the newest entry on top,
        // so a status change lands above the part-completion comment that triggered it
        // instead of in whatever order the query happened to return.
        $activities = $training->activities->sortBy([['created_at', 'desc'], ['id', 'desc']]);

        $trainingInterests = TrainingInterest::where('training_id', $training->id)->orderBy('created_at', 'DESC')->get();
        $activeTrainingInterest = TrainingInterest::where('training_id', $training->id)->where('expired', false)->get()->count();

        $relatedTasks = $training->tasks->sortByDesc('created_at');
        $trainingSessions = $training->bookedSessions();

        $requestTypes = TaskController::getTypes();
        $requestPopularAssignees = TaskController::getPopularAssignees($training->area);

        // Shares its rule with TrainingService::completeRatingPart(), so the control and
        // the sign-off always agree on what is left.
        $outstandingRatings = $training->outstandingRatings();

        // The completion menu is offered on multi-rating trainings in progress only: a
        // single-rating training keeps the status -> Completed flow.
        $showCompletionControl = $training->status->isInProgress() && $training->ratings->count() > 1;

        // The next part staff can sign off: the lowest outstanding VATSIM rating, because a
        // student earns S1 before S2. Facility and tier ratings are never signed off on
        // their own, they are granted when the training is completed as a whole.
        $completablePart = $showCompletionControl
            ? $outstandingRatings
                ->whereNotNull('vatsim_rating')
                ->sortBy(fn (Rating $rating) => $rating->vatsim_rating->value)
                ->first()
            : null;

        // What stays outstanding once that part is signed off, so the partial modal can
        // name it.
        $otherOutstandingRatings = $outstandingRatings->filter(fn (Rating $rating) => $rating->id !== $completablePart?->id);

        // Signing off a part is only a partial completion while something else stays
        // outstanding. With nothing else left the part is the training, so the menu drops
        // the entry and leaves only the whole-training one, which does the same thing and
        // says so. Marking the whole training as completed is always offered: it is how
        // staff finish a training whose remaining ratings carry endorsements, and the
        // escape hatch when a part is not worth signing off on its own.
        $canCompletePartially = $completablePart !== null && $otherOutstandingRatings->isNotEmpty();

        // The endorsements the whole-training entry would grant, which is every outstanding
        // rating that is not a VATSIM one.
        $outstandingEndorsementRatings = $outstandingRatings->whereNull('vatsim_rating');

        // Whether the rating upgrade for that part was already requested, so the modal can
        // warn when it was not. Mirrors how RatingUpgrade picks its target rating.
        $upgradeRequestedForPart = $completablePart !== null && $training->tasks->contains(function (Task $task) use ($training, $completablePart) {
            if ($task->type !== RatingUpgrade::class || $task->status !== TaskStatus::COMPLETED) {
                return false;
            }

            if ($task->subject_training_rating_id !== null) {
                return (int) $task->subject_training_rating_id === $completablePart->id;
            }

            return $training->getHighestVatsimRating()?->id === $completablePart->id;
        });

        // How much of the solo day allowance this training has used, or null when
        // no solo endorsement was ever issued on it.
        $soloEndorsementSummary = app(SoloEndorsementService::class)->summaryFor($training);

        return view('training.show', compact('training', 'reportsAndExams', 'trainingMentors', 'types', 'experiences', 'activities', 'trainingInterests', 'activeTrainingInterest', 'relatedTasks', 'trainingSessions', 'requestTypes', 'requestPopularAssignees', 'showCompletionControl', 'completablePart', 'outstandingRatings', 'otherOutstandingRatings', 'outstandingEndorsementRatings', 'canCompletePartially', 'upgradeRequestedForPart', 'soloEndorsementSummary'));
    }

    /**
     * Create a new instance of the resourcebundle_count
     *
     * @param  Request  $request
     * @return View
     */
    public function edit(Training $training)
    {
        $this->authorize('edit', [Training::class, $training]);

        $ratings = Area::find($training->area_id)->ratings;
        $types = TrainingController::$types;

        return view('training.edit', compact('training', 'ratings', 'types'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @return RedirectResponse
     *
     * @throws AuthorizationException
     */
    public function updateRequest(Training $training)
    {
        $this->authorize('update', $training);
        $attributes = $this->validateUpdateEdit($training);

        // Lets remeber what it was before for showing the change in logs
        $preChangeRatings = $training->ratings;
        $preChangeType = $training->type;
        $preChangeApplicationDate = $training->created_at;

        // If it's a refresh training, validate the requested endorsements
        if ($attributes['type'] == 2 || $attributes['type'] == 5) {
            $appliedRatings = Rating::find($attributes['ratings'])->pluck('name');
            $validRefreshTraining = $this->validRefreshTraining($training->area_id, $training->user_id, $appliedRatings);

            if (! $validRefreshTraining['success']) {
                return redirect()->back()->withErrors('A refresh/familiarisation training requires the student to refresh all of their active endorsements. Add these to the application and try again: ' . $validRefreshTraining['data']->implode(', '));
            }
        }

        // Detach all ratings connceed to training to save the new (or same) ones.
        $training->ratings()->detach();

        // Check if ratings has been provided at all
        if (isset($attributes['ratings'])) {
            $ratings = Rating::find($attributes['ratings']);
        } else {
            return redirect()->back()->withErrors('One or more ratings need to be selected to update training request.');
        }

        // Save the ratings
        $training->ratings()->saveMany($ratings);

        // The detach above dropped the per-rating completion stamps. Put them back for the
        // ratings that survived the edit: a part that was signed off stays signed off.
        $completedAt = $preChangeRatings
            ->mapWithKeys(fn (Rating $rating) => [$rating->id => $rating->pivot->completed_at])
            ->filter();

        foreach ($ratings as $rating) {
            if ($completedAt->has($rating->id)) {
                $training->ratings()->updateExistingPivot($rating->id, ['completed_at' => $completedAt->get($rating->id)]);
            }
        }

        // Save the rest
        $training->type = $attributes['type'];
        $training->english_only_training = array_key_exists('englishOnly', $attributes);

        $applicationDateChanged = isset($attributes['application_date'])
            && $attributes['application_date'] !== $preChangeApplicationDate->toEuropeanDate();

        if ($applicationDateChanged) {
            // Only the day is editable, so keep the time of day unless that would pass the latest allowed moment
            $training->created_at = $preChangeApplicationDate->copy()
                ->setDateFrom(Carbon::createFromFormat('d/m/Y', $attributes['application_date']))
                ->min($training->latestApplicationDate());
        }

        // Save together with the timeline entries, so a change never goes unrecorded
        DB::transaction(function () use ($training, $preChangeType, $preChangeApplicationDate, $applicationDateChanged) {
            $training->save();

            if ($preChangeType != $training->type) {
                TrainingActivityController::create($training->id, 'TYPE', $training->type, $preChangeType, Auth::id());
            }

            if ($applicationDateChanged) {
                TrainingActivityController::create($training->id, 'APPLICATION_DATE', $training->created_at->timestamp, $preChangeApplicationDate->timestamp, Auth::id());
            }
        });

        // Log the action
        ActivityLogService::warning(LogName::Training, 'Updated training request ' . $training->id .
        ' ― Old Ratings: ' . $preChangeRatings->pluck('name') .
        ' ― New Ratings: ' . $ratings->pluck('name') .
        ' ― Old Training type: ' . TrainingController::$types[$preChangeType]['text'] .
        ' ― New Training type: ' . TrainingController::$types[$training->type]['text'] .
        ' ― English only: ' . ($training->english_only_training ? 'true' : 'false') .
        ($applicationDateChanged
            ? ' ― Old Application date: ' . $preChangeApplicationDate->toEuropeanDate() . ' ― New Application date: ' . $training->created_at->toEuropeanDate()
            : ''));

        return redirect($training->path())->withSuccess('Training successfully updated');
    }

    /**
     * Update the specified resource in storage.
     *
     * @return RedirectResponse
     *
     * @throws AuthorizationException
     */
    public function updateDetails(Training $training)
    {
        $this->authorize('update', $training);
        $oldStatus = $training->fresh()->status;

        $attributes = $this->validateUpdateDetails();
        if (array_key_exists('status', $attributes)) {

            // Don't allow re-opening a training if that causes student to have multiple trainings at the same time
            if ($attributes['status']->isOpen() && $oldStatus->isClosed() && $training->user->hasActiveTrainings(true)) {
                return redirect($training->path())->withErrors('Training can not be reopened. The student already has an active training request.');
            }

            // Stage the status change (and its derived timestamps) in memory so
            // the rest of this request reads the new state. Everything is then
            // persisted together in the single update below, keeping the
            // activity log to one entry per request.
            $training->fill($training->resolveStatusChanges($attributes['status']));

            if ($attributes['status'] !== $oldStatus) {
                if ($attributes['status'] === TrainingStatus::CLOSED_BY_STAFF || $attributes['status'] === TrainingStatus::CLOSED_BY_SYSTEM) {
                    TrainingActivityController::create($training->id, 'STATUS', $attributes['status']->value, $oldStatus->value, Auth::id(), $attributes['closed_reason']);
                } else {
                    TrainingActivityController::create($training->id, 'STATUS', $attributes['status']->value, $oldStatus->value, Auth::id());
                }
            }
        }

        $notifyOfNewMentor = false;
        if (array_key_exists('mentors', $attributes)) {
            foreach ((array) $attributes['mentors'] as $mentor) {
                if (! $training->mentors->contains($mentor) && User::find($mentor) != null && User::find($mentor)->hasPermission('training.mentor', $training->area)) {
                    $training->mentors()->attach($mentor, ['expire_at' => now()->addMonths(12)]);

                    // Notify student of their new mentor
                    $notifyOfNewMentor = true;

                    TrainingActivityController::create($training->id, 'MENTOR', $mentor, null, Auth::id());
                }
            }

            foreach ($training->mentors as $mentor) {
                if (! in_array($mentor->id, (array) $attributes['mentors'])) {
                    $training->mentors()->detach($mentor);
                    TrainingActivityController::create($training->id, 'MENTOR', null, $mentor->id, Auth::id());
                }
            }

            // Notify student of their new mentor. We put this here so detached mentors ain't included.
            if ($notifyOfNewMentor) {
                $training->user->notify(new TrainingMentorNotification($training));
            }

            unset($attributes['mentors']);
        } else {
            // Detach all if no passed key, as that means the list is empty

            foreach ($training->mentors as $mentor) {
                TrainingActivityController::create($training->id, 'MENTOR', null, $mentor->id, Auth::id());
            }

            $training->mentors()->detach();
        }

        // Update paused time for queue estimation
        if (isset($attributes['paused_at']) && $training->status->isOpen()) {
            if (! isset($training->paused_at)) {
                $attributes['paused_at'] = Carbon::now();
                TrainingActivityController::create($training->id, 'PAUSE', 1, null, Auth::id());
            } else {
                $attributes['paused_at'] = $training->paused_at;
            }
        } else {
            // If paused is unchecked but training is paused, sum up the length and unpause.
            if (isset($training->paused_at)) {
                $attributes['paused_length'] = $training->paused_length + (int) Carbon::create($training->paused_at)->diffInSeconds(Carbon::now(), true);
                TrainingActivityController::create($training->id, 'PAUSE', 0, null, Auth::id());
            }

            $attributes['paused_at'] = null;
        }

        // If training is closed, force to unpause
        if ($training->status !== $oldStatus) {
            if ($training->status->isClosed()) {
                $attributes['paused_at'] = null;
                if (isset($training->paused_at)) {
                    TrainingActivityController::create($training->id, 'PAUSE', 0, null, Auth::id());
                }
            }
        }

        // Update the training
        $training->update($attributes);

        ActivityLogService::warning(LogName::Training, 'Updated training details ' . $training->id .
        ' ― Old Status: ' . $oldStatus->label() .
        ' ― New Status: ' . $training->status->label() .
        ' ― Mentor: ' . $training->mentors->pluck('name'));

        // Send e-mail and store endorsements rating (non-GRP ones), if it's a new status and it goes from active to closed
        if ($training->status !== $oldStatus) {
            if ($training->status->isClosed()) {
                $error = app(TrainingService::class)->closeTraining($training);
                if ($error !== null) {
                    return back()->withErrors($error);
                }

                return redirect($training->path())->withSuccess('Training successfully closed. E-mail confirmation sent to the student.');
            }

            if ($training->status === TrainingStatus::PRE_TRAINING) {
                $training->user->notify(new TrainingPreStatusNotification($training));

                return redirect($training->path())->withSuccess('Training successfully updated. E-mail confirmation of pre-training sent to the student.');
            }
        }

        if ($notifyOfNewMentor) {
            return redirect($training->path())->withSuccess('Training successfully updated. E-mail notification of mentor assigned sent to the student.');
        }

        return redirect($training->path())->withSuccess('Training successfully updated');
    }

    /**
     * Close the specified resource in storage.
     *
     * @param string
     * @return RedirectResponse
     *
     * @throws AuthorizationException
     */
    public function close(Training $training)
    {
        $this->authorize('close', $training);
        ActivityLogService::warning(LogName::Training, 'Student closed training request ' . $training->id .
        ' ― Status: ' . $training->status->label() .
        ' ― Training type: ' . TrainingController::$types[$training->type]['text']);
        TrainingActivityController::create($training->id, 'STATUS', TrainingStatus::CLOSED_BY_STUDENT->value, $training->status->value, $training->user->id);

        $training->mentors()->detach();
        $training->updateStatus(TrainingStatus::CLOSED_BY_STUDENT);

        $training->user->notify(new TrainingClosedNotification($training, $training->status));

        return redirect($training->path())->withSuccess('Training successfully closed.');
    }

    /**
     * Mark specific resource as pre-training is completed in storage
     *
     * @param Training
     * @return RedirectResponse
     *
     * @throws AuthorizationException
     */
    public function togglePreTrainingCompleted(Training $training)
    {
        $this->authorize('togglePreTrainingCompleted', $training);

        $oldState = $training->pre_training_completed;
        $newState = ! $oldState;

        $training->pre_training_completed = $newState;
        $training->save();

        ActivityLogService::warning(LogName::Training, 'Student marked pre-training as completed ' . $training->id);
        TrainingActivityController::create($training->id, 'PRETRAINING', $newState, $oldState, Auth::id());

        return redirect($training->path())->withSuccess('Pre-training marked as ' . ($newState ? 'completed' : 'not completed'));
    }

    /**
     * Complete a single VATSIM rating part of a multi-rating training.
     *
     * @throws AuthorizationException
     */
    public function completePart(Training $training, Rating $rating): RedirectResponse
    {
        $this->authorize('update', $training);

        $error = app(TrainingService::class)->completeRatingPart($training, $rating);
        if ($error !== null) {
            return back()->withErrors($error);
        }

        ActivityLogService::warning(LogName::Training, 'Completed the ' . $rating->name . ' part of training ' . $training->id . ' for CID ' . $training->user_id);

        return back()->withSuccess('Completed the ' . $rating->name . ' part.');
    }

    /**
     * Complete a whole training, for the outstanding ratings that cannot be signed off
     * part by part.
     *
     * @throws AuthorizationException
     */
    public function complete(Training $training): RedirectResponse
    {
        $this->authorize('update', $training);

        $error = app(TrainingService::class)->completeWholeTraining($training);
        if ($error !== null) {
            return back()->withErrors($error);
        }

        ActivityLogService::warning(LogName::Training, 'Completed training ' . $training->id . ' for CID ' . $training->user_id);

        return back()->withSuccess('Training successfully closed. E-mail confirmation sent to the student.');
    }

    /**
     * Confirm the continued interest in the training
     *
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function confirmInterest(Training $training, string $key)
    {
        // Only allow the training student to confirm the interest
        if (Auth::id() != $training->user->id) {
            return abort(403);
        }

        $interest = TrainingInterest::where('training_id', $training->id)->where('key', $key)->orderBy('created_at')->get()->last();

        if (isset($interest)) {
            // Check if already confirmed
            if ($interest->confirmed_at) {
                return redirect($training->path())->withSuccess('You have already confirmed your interest for this training.');
            }

            if ($interest->expired !== InterestStatus::NOT_EXPIRED) {
                return redirect($training->path())->withErrors('This training interest link has expired. Please contact staff.');
            }

            $interest->confirmed_at = now();
            $interest->updated_at = now();
            $interest->expired = InterestStatus::CLOSED;
            $interest->save();

            ActivityLogService::info(LogName::Training, 'Training interest confirmed.');

            return redirect()->to($training->path())->withSuccess('Interest successfully confirmed');
        }

        return redirect()->to($training->path())->withErrors('We could not find a training interest confirmation for this training. Please contact our technical staff if this issue persists.');
    }

    /**
     * Fetch the user's ATC hours on their current rating from VATSIM.
     *
     * Returns the numeric hours on success, or a redirect response if the data could not be loaded.
     */
    protected function fetchVatsimHours(User $user): int|float|RedirectResponse
    {
        $memberId = App::environment('production') ? $user->id : 819096;

        try {
            $response = Http::get('https://api.vatsim.net/v2/members/' . $memberId . '/stats');
        } catch (ConnectionException $e) {
            return redirect()->back()->withErrors('An error occurred while fetching data from VATSIM. Please try again later.');
        }

        if ($response->status() === 404 && $user->rating === VatsimRating::OBS) {
            return 0;
        }

        if ($response->failed()) {
            return redirect()->back()->withErrors('We were unable to load the application for you due to missing data from VATSIM. Please try again later.');
        }

        $vatsimStats = $response->json();

        return $vatsimStats[strtolower($user->rating_short)] ?? 0;
    }

    /**
     * Return if the refresh is correct. If not, returns descrepency rating names
     */
    protected function validRefreshTraining($areaId, $userId, $requestedRatings)
    {
        // Ratings applicable to area of request
        $areaRatings = Rating::whereHas('areas', function ($query) use ($areaId) {
            $query->where('area_id', $areaId);
        })->whereNull('vatsim_rating')->get()->pluck('name');

        // Ratings which user has today and needs to be refresh
        $userRatings = User::find($userId)->endorsements->where('type', 'FACILITY')->where('expired', false)->where('revoked', false)->map(function ($endorsement) {
            return $endorsement->ratings->first()->name;
        });

        // Gather expected ratings for this user in given area
        $expectedRatings = collect();
        foreach ($userRatings as $userRating) {
            if ($areaRatings->contains($userRating)) {
                $expectedRatings->push($userRating);
            }
        }

        $discrepancyRatings = $expectedRatings->diff($requestedRatings);
        if ($discrepancyRatings->count() > 0) {
            return ['success' => false, 'data' => $discrepancyRatings];
        }

        return ['success' => true];
    }

    /**
     * @return mixed
     */
    protected function validateUpdateDetails()
    {
        $attributes = request()->validate([
            'experience' => 'sometimes|required|integer|min:1|max:6',
            'englishOnly' => 'nullable',
            'paused_at' => 'sometimes',
            'motivation' => 'sometimes|max:1500',
            'user_id' => 'sometimes|required|integer',
            'comment' => 'nullable',
            'training_level' => 'sometimes|required',
            'ratings' => 'sometimes|required',
            'ratings.*' => 'integer|exists:ratings,id',
            'training_area' => 'sometimes|required',
            'status' => ['sometimes', 'required', Rule::enum(TrainingStatus::class)],
            'type' => 'sometimes|integer',
            'mentors' => 'sometimes',
            'closed_reason' => 'sometimes|max:65',
        ]);

        if (array_key_exists('status', $attributes)) {
            $attributes['status'] = TrainingStatus::from((int) $attributes['status']);
        }

        return $attributes;
    }

    /**
     * The application date is only bounded when it is changed, so trainings with
     * inconsistent historic dates can still have their other fields edited.
     *
     * @return mixed
     */
    protected function validateUpdateEdit(Training $training)
    {
        $applicationDateRules = ['bail', 'sometimes', 'required', 'date_format:d/m/Y'];

        if (request('application_date') !== $training->created_at->toEuropeanDate()) {
            $applicationDateRules[] = 'before_or_equal:' . $training->latestApplicationDate()->toEuropeanDate();
        }

        return request()->validate([
            'application_date' => $applicationDateRules,
            'type' => 'sometimes|required|integer',
            'englishOnly' => 'nullable',
            'ratings' => 'sometimes|required',
            'ratings.*' => 'integer|exists:ratings,id',
        ], [
            'application_date.before_or_equal' => 'The application date can not be in the future, or after the training was started or closed.',
        ]);
    }
}
