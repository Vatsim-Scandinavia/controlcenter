<?php

namespace App\Http\Controllers;

use App\Facades\DivisionApi;
use App\Helpers\LogName;
use App\Helpers\TrainingStatus;
use App\Models\Area;
use App\Models\Endorsement;
use App\Models\ExaminerEndorsement;
use App\Models\Position;
use App\Models\Rating;
use App\Models\User;
use App\Models\VisitingEndorsement;
use App\Notifications\EndorsementCreatedNotification;
use App\Notifications\EndorsementModifiedNotification;
use App\Notifications\EndorsementRevokedNotification;
use App\Services\ActivityLogService;
use App\Services\AtcActivityService;
use App\Services\DivisionApi\DivisionApiError;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EndorsementController extends Controller
{
    /**
     * Display a listing of the Solo endorsement
     *
     * @return Response
     */
    public function indexSolos()
    {
        $endorsements = Endorsement::where('type', 'SOLO')->with('positions', 'user')
            ->where(function ($q) {
                $q->orWhere(function ($q2) {
                    $q2->where('expired', false)
                        ->where('revoked', false);
                })
                    ->orWhere(function ($q2) {
                        $q2->where(function ($q3) {
                            $q3->where('valid_to', '>=', Carbon::now()->subDays(14));
                        })
                            ->where(function ($q3) {
                                $q3->where('expired', true)
                                    ->orWhere('revoked', true);
                            });
                    });
            })
            ->get();

        // Sort endorsements
        $endorsements = $endorsements->sortByDesc('valid_to');

        return view('endorsements.solos', compact('endorsements'));
    }

    /**
     * Display a listing of the users with examiner endorsements
     *
     * @return Response
     */
    public function indexExaminers()
    {
        $endorsements = ExaminerEndorsement::current()->with('user', 'ratings', 'areas')->get();
        $areas = Area::all();

        return view('endorsements.examiners', compact('endorsements', 'areas'));
    }

    /**
     * Display a listing of the users with visiting endorsements
     *
     * @return Response
     */
    public function indexVisitors()
    {
        $endorsements = VisitingEndorsement::unrevoked()->with('user', 'ratings', 'areas.ratings')->get();
        $areas = Area::all();

        return view('endorsements.visiting', compact('endorsements', 'areas'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create($prefillUserId = null)
    {
        $this->authorize('create', Endorsement::class);
        if ($prefillUserId) {
            $users = collect(User::where('id', $prefillUserId)->get());
        } else {
            $users = User::all();
        }
        $positions = Position::all();
        $areas = Area::all();
        $ratingsFACILITY = Rating::whereHas('areas')->whereNull('vatsim_rating')->get()->sortBy('name');
        $ratingsGRP = Rating::where('vatsim_rating', '<=', 7)->get();

        return view('endorsements.create', compact('users', 'positions', 'areas', 'ratingsFACILITY', 'ratingsGRP', 'prefillUserId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, AtcActivityService $atcActivityService): RedirectResponse
    {
        // Get the type before we fully validate
        $typeValidation = $request->only(['endorsementType']);
        $endorsementType = $typeValidation['endorsementType'];
        $this->authorize('create', [Endorsement::class, $endorsementType]);

        $data = [];

        if ($endorsementType == 'FACILITY') {
            // Major Airport / Special Center endorsement

            $data = request()->validate([
                'user' => 'required|numeric|exists:App\Models\User,id',
                'ratingFACILITY' => 'required|exists:App\Models\Rating,id',
            ]);
            $user = User::find($data['user']);

            // Check if endoresement for this user already exists
            $existingEndorsements = Endorsement::where('user_id', $user->id)->where('type', 'FACILITY')->where('revoked', false)->where('expired', false)->get();
            foreach ($existingEndorsements as $e) {
                foreach ($e->ratings as $r) {
                    if ($r->id == $data['ratingFACILITY']) {
                        return back()->withInput()->withErrors(['ratingFACILITY' => $user->name . ' already has an endorsement for ' . $r->name]);
                    }
                }
            }

            // All clear, let's start by attemping the insertion to the API
            $rating = Rating::find($data['ratingFACILITY']);
            $response = DivisionApi::assignTierEndorsement($user, $rating, Auth::id());
            if ($response && $response->failed()) {
                return back()->withErrors(DivisionApiError::message($response));
            }

            // All clear, create endorsement
            $endorsement = $this->createEndorsementModel($endorsementType, $user);

            // Add ratings
            $endorsement->ratings()->save(Rating::find($data['ratingFACILITY']));

            ActivityLogService::warning(LogName::Endorsement, 'Created facility endorsement ' .
            ' ― User: ' . $endorsement->user_id .
            ' ― Rating: ' . Rating::find($data['ratingFACILITY'])->name);

            return redirect()->intended(route('user.show', $user->id))->withSuccess($user->name . "'s endorsement created");
        } elseif ($endorsementType == 'SOLO') {
            // Training endorsements Solo

            $data = request()->validate([
                'user' => 'required|numeric|exists:App\Models\User,id',
                'expires' => 'sometimes|date_format:d/m/Y',
                'position' => 'required',
            ]);
            $user = User::find($data['user']);

            // Validate the position
            $position = Position::firstWhere('callsign', $data['position']);
            if (! $position) {
                return back()->withInput()->withErrors('Position not found: ' . strtoupper($data['position']));
            }

            // A solo is issued for a position, so it belongs to the training running
            // in that position's area. Positions may carry no area, and then this
            // falls back to the student's active training whichever area it is in.
            $training = $user->getActiveTraining(TrainingStatus::ACTIVE_TRAINING, $position->area);
            if (! $training) {
                return back()->withInput()->withErrors($user->name . ' has no active training in ' . ($position->area?->name ?? 'any area') . ' to link this endorsement to.');
            }

            // Validate if the user has passed the related exam
            $highestTrainingRating = $training->ratings->sortByDesc('vatsim_rating')->first();
            if (! DivisionApi::userHasPassedTheoryExam($user, $highestTrainingRating)) {
                return back()->withInput()->withErrors($user->name . ' has not passed the ' . $highestTrainingRating->name . ' theory exam. Solo endorsement can not be created.');
            }

            // Let's validate the expire date
            $expireDate = Carbon::createFromFormat('d/m/Y', $data['expires']);
            $expireDate->setTime(23, 59);

            $dateExpires = Carbon::createFromFormat('d/m/Y', $data['expires'])->startOfDay();
            if (($dateExpires->lessThan(Carbon::today()) || $dateExpires->greaterThan(Carbon::today()->addDays(30)))) {
                return back()->withInput()->withErrors(['expires' => 'Solo endorsements must expire within 30 days from today']);
            }

            // Validate that this user has other endorsements of this type from before
            if ($user->hasActiveEndorsement('SOLO')) {
                return back()->withInput()->withErrors($user->name . ' has already an active solo endorsement. Revoke it first, to create a new one.');
            }

            // Validate that solo only has one position and set expire time
            if ($expireDate != null) {
                $expireDate->setTime(12, 0);
            }

            // All clear, call the API to create the endorsement
            $response = DivisionApi::assignSoloEndorsement($user, $position, Auth::id(), $expireDate);
            if ($response && $response->failed()) {
                return back()->withErrors(DivisionApiError::message($response));
            }

            // All clear, create endorsement
            if ($expireDate != null) {
                $endorsement = $this->createEndorsementModel('SOLO', $user, $expireDate->format('Y-m-d H:i:s'));
            } else {
                $endorsement = $this->createEndorsementModel('SOLO', $user, $expireDate);
            }

            // Add positions
            $endorsement->positions()->save(Position::where('callsign', $data['position'])->get()->first());

            ActivityLogService::warning(LogName::Endorsement, 'Created SOLO endorsement ' .
            ' ― User: ' . $endorsement->user_id .
            ' ― Positions: ' . $data['position']);

            // Log this new endorsement to the training it was issued for, so the
            // solo day counter on that training can find it.
            TrainingActivityController::create($training->id, 'ENDORSEMENT', $endorsement->id, null, Auth::user()->id, $endorsement->positions->pluck('callsign')->implode(', '));

            $user->notify(new EndorsementCreatedNotification($endorsement));

            return redirect()->intended(route('user.show', $user->id))->withSuccess($user->name . '\'s solo endorsement successfully created. E-mail confirmation sent to the student.');
        } elseif ($endorsementType == ExaminerEndorsement::TYPE) {
            // Examiner endorsement

            $data = request()->validate([
                'user' => 'required|numeric|exists:App\Models\User,id',
                'ratingGRP' => 'required|integer|exists:App\Models\Rating,id',
                'areas' => 'required',
            ]);

            $endorsement = DB::transaction(function () use ($endorsementType, $data): Endorsement {
                // Lock the user so that a simultaneous request waits here, and then finds this endorsement
                $user = User::lockForUpdate()->findOrFail($data['user']);

                // Check if already holding examiner endorsement
                if ($user->examinerEndorsements()->current()->exists()) {
                    throw ValidationException::withMessages(['user' => $user->name . ' has already an ' . $endorsementType . ' endorsement. Revoke it first, to create a new one.']);
                }

                $endorsement = $this->createEndorsementModel($endorsementType, $user);

                // Attach ratings and areas
                $rating = Rating::find($data['ratingGRP']);
                $endorsement->ratings()->save($rating);
                $endorsement->areas()->saveMany(Area::find($data['areas']));

                // Call the API last: if it fails we can undo our own changes, but we can't undo the API's
                $response = DivisionApi::assignExaminer($user, $rating, Auth::id());
                if ($response && $response->failed()) {
                    throw ValidationException::withMessages(['user' => DivisionApiError::message($response)]);
                }

                return $endorsement;
            });
            $user = $endorsement->user;

            ActivityLogService::warning(LogName::Endorsement, 'Created ' . $endorsementType . ' endorsement ' .
            ' ― User: ' . $endorsement->user_id .
            ' ― Rating: ' . $data['ratingGRP'] .
            ' ― Areas: ' . implode(',', $data['areas']));

            return redirect()->intended(route('user.show', $user->id))->withSuccess($user->name . "'s examiner endorsement successfully created");
        } elseif ($endorsementType == VisitingEndorsement::TYPE) {
            // Visiting endorsement

            $data = request()->validate([
                'user' => 'required|numeric|exists:App\Models\User,id',
                'ratingGRP' => 'required|integer|exists:App\Models\Rating,id',
                'areas' => 'required',
            ]);
            $user = User::find($data['user']);

            // Check if already holding visiting endorsement
            if ($user->visitingEndorsements()->current()->exists()) {
                return back()->withInput()->withErrors($user->name . ' has already an ' . $endorsementType . ' endorsement. Revoke it first, to create a new one.');
            }

            // All clear, create the endorsement and start the Visitor grace period in its areas, or neither
            $endorsement = DB::transaction(function () use ($endorsementType, $user, $data, $atcActivityService): Endorsement {
                $endorsement = $this->createEndorsementModel($endorsementType, $user);

                // Attach ratings and areas
                $endorsement->areas()->saveMany(Area::find($data['areas']));
                $endorsement->ratings()->save(Rating::find($data['ratingGRP']));

                $atcActivityService->grantVisitorGracePeriod($user->load('visitingEndorsements.areas'), $endorsement->areas);

                return $endorsement;
            });

            ActivityLogService::warning(LogName::Endorsement, 'Created ' . $endorsementType . ' endorsement ' .
            ' ― User: ' . $endorsement->user_id .
            ' ― Areas: ' . implode(',', $data['areas']));

            return redirect()->intended(route('user.show', $user->id))->withSuccess($user->name . "'s visiting endorsement successfully created");
        }

        // We shouldn't get this far, throw error
        abort(501);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Endorsement  $endorsement
     * @return Response
     */
    public function destroy($endorsementId)
    {
        $endorsement = Endorsement::findOrFail($endorsementId);
        $this->authorize('delete', [Endorsement::class, $endorsement]);
        $user = User::find($endorsement->user_id);

        if ($endorsement->revoked) {
            return redirect()->back()->withErrors($user->name . "'s " . $endorsement->type . ' endorsement is already revoked.');
        }

        if ($endorsement->type == ExaminerEndorsement::TYPE) {
            $response = DivisionApi::removeExaminer($user, $endorsement, Auth::id());
            if ($response && $response->failed()) {
                return back()->withErrors(DivisionApiError::message($response));
            }
        } elseif ($endorsement->type == 'FACILITY') {
            if (isset($endorsement->ratings->first()->endorsement_type)) {
                $response = DivisionApi::revokeTierEndorsement($endorsement->ratings->first()->endorsement_type, $endorsement->user->id, $endorsement->ratings->first()->name);
                if ($response && $response->failed()) {
                    return back()->withErrors(DivisionApiError::message($response));
                }
            }
        } elseif ($endorsement->type == 'SOLO') {
            $response = DivisionApi::revokeSoloEndorsement($endorsement);
            if ($response && $response->failed()) {
                return back()->withErrors(DivisionApiError::message($response));
            }
        }

        $endorsement->revoked = true;
        $endorsement->revoked_by = \Auth::user()->id;
        $endorsement->valid_to = now();
        $endorsement->save();

        ActivityLogService::warning(LogName::Endorsement, 'Deleted ' . $user->name . '\'s ' . $endorsement->type . ' endorsement');
        if ($endorsement->type == 'SOLO') {
            $endorsement->user->notify(new EndorsementRevokedNotification($endorsement));

            return redirect()->back()->withSuccess(User::find($endorsement->user_id)->name . "'s " . $endorsement->type . ' endorsement revoked. E-mail confirmation sent to the student.');
        }

        return redirect()->back()->withSuccess(User::find($endorsement->user_id)->name . "'s " . $endorsement->type . ' endorsement revoked.');
    }

    /**
     * Shorten the specified resource from storage.
     *
     * @param  Request  $request
     * @return Response
     */
    public function shorten($endorsementId, $date)
    {
        $endorsement = Endorsement::findOrFail($endorsementId);
        $this->authorize('shorten', [Endorsement::class, $endorsement]);

        $date = Carbon::parse($date);

        if ($date->gt($endorsement->valid_to)) {
            return redirect()->back()->withErrors('You can not shorten an endorsement to a future date.');
        }

        $date->setHour(12)->setMinute(00);

        // Push updated date to API
        $response = DivisionApi::assignSoloEndorsement($endorsement->user, $endorsement->positions->first(), Auth::id(), $date);
        if ($response && $response->failed()) {
            return back()->withErrors(DivisionApiError::message($response));
        }

        // Save new date
        $endorsement->valid_to = $date;
        $endorsement->save();

        ActivityLogService::warning(LogName::Endorsement, 'Shortened ' . User::find($endorsement->user_id)->name . '\'s ' . $endorsement->type . ' endorsement to date ' . $date);
        $endorsement->user->notify(new EndorsementModifiedNotification($endorsement));

        return redirect()->back()->withSuccess(User::find($endorsement->user_id)->name . "'s " . $endorsement->type . ' endorsement shortened to ' . Carbon::parse($date)->toEuropeanDateTime() . '. E-mail sent to student.');
    }

    /**
     * Private function to create an endorsement object
     *
     * @param  string  $endorsementType
     * @param  string  $valid_to
     * @return Endorsement
     */
    private function createEndorsementModel($endorsementType, User $user, $valid_to = null)
    {
        $endorsement = match ($endorsementType) {
            VisitingEndorsement::TYPE => new VisitingEndorsement,
            ExaminerEndorsement::TYPE => new ExaminerEndorsement,
            default => new Endorsement,
        };
        $endorsement->user_id = $user->id;
        $endorsement->type = $endorsementType;
        $endorsement->valid_from = now()->format('Y-m-d H:i:s');
        $endorsement->valid_to = $valid_to;
        $endorsement->issued_by = \Auth::user()->id;
        $endorsement->save();

        return $endorsement;
    }
}
