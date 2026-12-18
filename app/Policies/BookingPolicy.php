<?php

namespace App\Policies;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\TrainingStatus;
use App\Helpers\VatsimRating;
use App\Models\Booking;
use App\Models\User;
use App\Services\AtcActivityService;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class BookingPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view bookings.
     *
     * @return bool
     */
    public function view()
    {
        return true;
    }

    /**
     * Determine whether the user can create bookings.
     *
     * @return bool
     */
    public function create(User $user)
    {
        return
            $user->isAtcActive() && $user->rating->isGreaterThanOrEqual(VatsimRating::S1)
            || $user->hasActiveEndorsement('VISITING')
            || $user->getActiveTraining(TrainingStatus::PRE_TRAINING) != null
            || $user->hasPermission('bookings.manage');
    }

    /**
     * Determine whether the user can update the booking.
     *
     * @return bool
     */
    public function update(User $user, Booking $booking): Response
    {
        // Discord booking
        if ($booking->source == 'DISCORD') {
            return Response::deny('This booking must be changed in Discord where it was booked');
        }

        // The user is the owner of booking
        if ($booking->user_id == $user->id) {
            return Response::allow();
        }

        // The booking is not Discord but the user is moderator or above
        if ($booking->source != 'DISCORD' && $user->hasPermission('bookings.manage')) {
            return Response::allow();
        }

        return Response::deny();
    }

    /**
     * Determine whether the user can add any tags
     */
    public function bookTags(User $user): bool
    {
        return $this->bookTrainingTag($user) || $this->bookEventTag($user) || $this->bookExamTag($user);
    }

    /**
     * Determine whether the user can add training tag
     */
    public function bookTrainingTag(User $user): bool
    {
        if ($user->hasPermission('bookings.manage') || $user->hasPermission('training.mentor')) {
            return true;
        }

        return $user->rating->isGreaterThanOrEqual(VatsimRating::S1) && $user->hasActiveTrainings(includeWaiting: false);
    }

    /**
     * Determine whether the user can add the event tag
     */
    public function bookEventTag(User $user): bool
    {
        return ($user->isMember() || $user->isVisiting()) && $user->rating->isGreaterThanOrEqual(VatsimRating::S1);
    }

    /**
     * Determine whether the user can add training tag
     *
     * @todo consider whether the exam tags should be stricter as normal controllers shouldn't need to use them.
     */
    public function bookExamTag(User $user): bool
    {

        return $user->isMember() && ($user->rating->isGreaterThanOrEqual(VatsimRating::C1) || $user->hasPermission('bookings.manage'));
    }

    /**
     * Determine whether the user can book this position: up to their rating, in
     * an area where their activity counts (unless activity is based on total
     * hours), or in the area of their training.
     *
     * @return mixed
     */
    public function position(User $user, Booking $booking)
    {
        $position = $booking->position;

        if ($user->hasPermission('bookings.manage')) {
            return true;
        }

        if (
            $user->getActiveTraining(TrainingStatus::PRE_TRAINING) &&
            $user->getActiveTraining()->getHighestVatsimRating()?->vatsim_rating?->isGreaterThanOrEqual($position->rating) &&
            $user->getActiveTraining()->area->id === $position->area?->id
        ) {
            return true;
        }

        if ($position->rating->isGreaterThan($user->rating) || $user->rating->isLessThan(VatsimRating::S1)) {
            return $this->deny('You are not authorized to book this position!');
        }

        if (
            $position->area_id !== null &&
            ! Setting::get('atcActivityBasedOnTotalHours') &&
            ! app(AtcActivityService::class)->countedActivity($user)->contains('area_id', $position->area_id)
        ) {
            return $this->deny('You are not active in the area that this position belongs to.');
        }

        return true;
    }
}
