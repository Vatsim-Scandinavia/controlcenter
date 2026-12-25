<?php

namespace Tests\Feature;

use anlutro\LaravelSettings\Facade as Setting;
use App\Helpers\TrainingStatus;
use App\Helpers\VatsimRating;
use App\Http\Middleware\ApiToken;
use App\Models\Area;
use App\Models\Booking;
use App\Models\Endorsement;
use App\Models\Position;
use App\Models\Rating;
use App\Models\Training;
use App\Models\User;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\CreatesVisitors;
use Tests\TestCase;

const TEST_USER_TRAINING_AREA = 1;

class BookingTest extends TestCase
{
    use CreatesVisitors, RefreshDatabase, WithFaker;

    private function assertCreateBookingAvailable(User $controller, Position $position): void
    {
        $this->actingAs($controller)->followingRedirects()
            ->get(route('booking'))
            ->assertSee($position->name)
            ->assertSeeText('Create Booking');
    }

    private function createBooking(User $controller, Position $position): TestResponse
    {
        $lastBooking = Booking::all()->last();

        $startDate = new Carbon(fake()->dateTimeBetween('tomorrow', '+2 months'));
        $endDate = $startDate->copy()->addHours(2)->addMinutes(30);
        $bookingRequest = [
            'date' => $startDate->format('d/m/Y'),
            'start_at' => $startDate->format('H:i'),
            'end_at' => $endDate->format('H:i'),
            'position' => $position->callsign,
        ];
        $response = $this->actingAs($controller)->followingRedirects()->post(
            '/booking/store',
            $bookingRequest
        );

        $response->assertSuccessful();
        $this->assertNotSame($lastBooking, Booking::all()->last());

        return $response;
    }

    /**
     * Validate that a controller can create a booking.
     * The data provider underneath is used by PHPUnit fill the arguments of the test.
     */
    #[Test]
    #[DataProvider('controllerProvider')]
    public function controllers_with_activity_can_create_bookings(VatsimRating $rating, callable $setup): void
    {
        $controller = User::factory()->member()->create([
            'rating' => $rating,
        ]);

        $controller->atcActivity()->create([
            'user_id' => $controller->id,
            'area_id' => TEST_USER_TRAINING_AREA,
            'hours' => 100,
            'atc_active' => true,
        ]);

        $setup($controller);
        $highestTraining = Training::with('ratings')->where('status', 2)->whereBelongsTo($controller)->get()->sortByDesc('vatsim_rating')->first();

        // If there's training available, let's try to create a booking for the training
        if ($highestTraining) {
            $rating = $highestTraining->getHighestVatsimRating()->vatsim_rating;
            $position = Position::with('area')->where('rating', '<=', $rating->value)
                ->whereBelongsTo($controller->atcActivity->first()->area)
                ->whereNotNull('name')->orderByDesc('rating')->first();
            $this->assertTrue($rating->isGreaterThan($controller->rating));
            $this->assertCreateBookingAvailable($controller, $position);
            $this->createBooking($controller, $position)->assertValid()->assertSeeText('training tag');
        }

        $rating = $controller->rating;
        // Select a high position given the status we have
        $position = Position::with('area')->where('rating', '<=', $rating->value)
            ->whereBelongsTo($controller->atcActivity->first()->area)
            ->whereNotNull('name')->inRandomOrder()->orderByDesc('rating')->first();
        $this->assertCreateBookingAvailable($controller, $position);
        $this->createBooking($controller, $position)->assertValid()->assertDontSeeText('training tag');
    }

    #[Test]
    public function student_with_combined_training_can_book_position_for_highest_rating(): void
    {
        $student = User::factory()->create([
            'rating' => VatsimRating::S1->value,
        ]);

        // Combined S1+S2+facility training: the lower rating is attached first
        // so an unordered ratings query would return S1 instead of S2.
        $training = Training::factory()
            ->has(Rating::factory(['vatsim_rating' => VatsimRating::S1]))
            ->create(['user_id' => $student->id, 'type' => 1, 'status' => 2, 'area_id' => TEST_USER_TRAINING_AREA]);
        $training->ratings()->save(Rating::factory()->create(['vatsim_rating' => VatsimRating::S2]));
        $training->ratings()->save(Rating::factory()->create(['vatsim_rating' => null]));

        $position = Position::factory()->create([
            'rating' => VatsimRating::S2->value,
            'callsign' => 'TEST_TWR',
            'name' => 'Test Tower',
            'area_id' => TEST_USER_TRAINING_AREA,
        ]);

        $this->assertCreateBookingAvailable($student, $position);
        $this->createBooking($student, $position)->assertValid();
    }

    #[Test]
    public function student_with_facility_training_cannot_book_position_above_their_rating(): void
    {
        $student = User::factory()->create([
            'rating' => VatsimRating::S1->value,
        ]);

        // Facility (MAE) training: no VATSIM rating attached
        Training::factory()
            ->has(Rating::factory(['vatsim_rating' => null]))
            ->create(['user_id' => $student->id, 'type' => 1, 'status' => 2, 'area_id' => TEST_USER_TRAINING_AREA]);

        $position = Position::factory()->create([
            'rating' => VatsimRating::C1->value,
            'callsign' => 'TEST_APP',
            'name' => 'Test Approach',
            'area_id' => TEST_USER_TRAINING_AREA,
        ]);

        $startDate = Carbon::tomorrow()->addHours(2);
        $bookingRequest = [
            'date' => $startDate->format('d/m/Y'),
            'start_at' => $startDate->format('H:i'),
            'end_at' => $startDate->copy()->addHours(2)->format('H:i'),
            'position' => $position->callsign,
        ];

        $this->actingAs($student)->post(route('booking.store'), $bookingRequest)
            ->assertStatus(403);
        $this->assertNull(Booking::first());
    }

    #[Test]
    public function controller_cannot_delete_discord_booking(): void
    {
        $user = User::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $user->id, 'source' => 'DISCORD']);

        $this->actingAs($user)->followingRedirects()->get(route('booking.delete', ['id' => $booking->id]))
            ->assertStatus(403);
    }

    /**
     * Provides a list of controllers to feed to the booking test.
     *
     * TODO: These should use a repository or another factory, 'cause it's painful to use training directly.
     * TODO: Use enums to make this more maintainable rather than use ints directly.
     * TODO: Consider using $training->ratings()->saveMany() instead of factory.
     */
    public static function controllerProvider(): array
    {
        return [
            'S1 Rating with endorsement' => [
                VatsimRating::S1,
                function ($user) {
                    Endorsement::factory()->create(
                        ['user_id' => $user->id, 'type' => 'S1', 'valid_to' => null]
                    );
                },
            ],
            'S1 training for S2' => [
                VatsimRating::S1,
                function ($user) {
                    Training::factory()
                        ->has(Rating::factory(['vatsim_rating' => VatsimRating::S2]))
                        ->create(['user_id' => $user->id, 'type' => 1, 'status' => 2, 'area_id' => TEST_USER_TRAINING_AREA]);
                },
            ],
            'S2 Rating' => [
                VatsimRating::S2,
                function () {},
            ],
            'S2 Rating training for S3' => [
                VatsimRating::S2,
                function ($user) {
                    Training::factory()
                        ->has(Rating::factory(['vatsim_rating' => VatsimRating::S3]))
                        ->create(['user_id' => $user->id, 'type' => 1, 'status' => 2, 'area_id' => TEST_USER_TRAINING_AREA]);
                },
            ],
            'S3 Rating' => [
                VatsimRating::S3,
                function () {},
            ],
            'S3 Rating training for C1' => [
                VatsimRating::S3,
                function ($user) {
                    Training::factory()
                        ->has(Rating::factory(['vatsim_rating' => VatsimRating::C1]))
                        ->create(['user_id' => $user->id, 'type' => 1, 'status' => 2, 'area_id' => TEST_USER_TRAINING_AREA]);
                },
            ],
            'C1 Rating' => [
                VatsimRating::C1,
                function () {},
            ],
            'C3 Rating' => [
                VatsimRating::C3,
                function () {},
            ],
            'I1 Rating' => [
                VatsimRating::I1,
                function () {},
            ],
            'I3 Rating' => [
                VatsimRating::I3,
                function () {},
            ],
        ];
    }

    #[Test]
    public function a_visitor_who_is_not_atc_active_cannot_create_bookings(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', false);
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        $visitor->atcActivity()->create(['area_id' => $area->id, 'hours' => 0, 'atc_active' => false]);

        $this->assertFalse($visitor->can('create', Booking::class));
    }

    #[Test]
    public function a_visitor_who_is_atc_active_can_create_bookings(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', false);
        $area = Area::factory()->create();
        $visitor = $this->createVisitor($area);
        $visitor->atcActivity()->create(['area_id' => $area->id, 'hours' => 40, 'atc_active' => true]);

        $this->assertTrue($visitor->can('create', Booking::class));
    }

    /**
     * Validate that a booking cannot be created with the same start and end date.
     */
    #[Test]
    public function controller_cannot_create_booking_with_same_start_and_end_time(): void
    {
        $controller = User::factory()->member()->create([
            'rating' => VatsimRating::C1,
        ]);

        $controller->atcActivity()->create([
            'user_id' => $controller->id,
            'area_id' => 1,
            'hours' => 100,
            'atc_active' => true,
        ]);

        $startDate = new Carbon(fake()->dateTimeBetween('tomorrow', '+2 months'));

        $position = Position::where('rating', '<=', $controller->rating)
            ->whereBelongsTo($controller->atcActivity->first()->area)
            ->whereNotNull('name')
            ->inRandomOrder()
            ->orderByDesc('rating')
            ->first()
            ->callsign;

        $bookingRequest = [
            'date' => $startDate->format('d/m/Y'),
            'start_at' => $startDate->format('H:i'),
            'end_at' => $startDate->format('H:i'),
            'position' => $position,
        ];

        $response = $this->actingAs($controller)->from('/booking')->post(
            route('booking.store'),
            $bookingRequest
        );

        $response->assertInvalid();
        $response->assertRedirectBackWithErrors(['duration' => 'Booking needs to have a valid duration!']);
    }

    #[Test]
    public function web_store_rolls_the_end_of_an_overnight_booking_to_the_next_day(): void
    {
        $controller = User::factory()->member()->create(['rating' => VatsimRating::S3->value]);
        $position = Position::factory()->create([
            'area_id' => Area::factory()->create()->id,
            'rating' => VatsimRating::S1->value,
        ]);
        $controller->atcActivity()->create([
            'user_id' => $controller->id,
            'area_id' => $position->area_id,
            'hours' => 100,
            'atc_active' => true,
        ]);
        $date = Carbon::tomorrow();

        $this->actingAs($controller)->post(route('booking.store'), [
            'date' => $date->format('d/m/Y'),
            'start_at' => '23:00',
            'end_at' => '01:00',
            'position' => $position->callsign,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('bookings', [
            'position_id' => $position->id,
            'time_start' => $date->format('Y-m-d') . ' 23:00:00',
            'time_end' => $date->copy()->addDay()->format('Y-m-d') . ' 01:00:00',
        ]);
    }

    #[Test]
    public function guest_cannot_book_positions(): void
    {
        $user = User::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->followingRedirects()->postJson(route('booking.store', ['id' => $booking->id]), $booking->getAttributes())
            ->assertStatus(403);
    }

    #[Test]
    public function test_director_can_update_other_users_booking(): void
    {
        $director = User::factory()->create();
        $director->roleAssignments()->create(['role' => 'director', 'area_id' => null]);
        $booking = Booking::factory()->create(['user_id' => User::factory()->create()->id, 'source' => 'CC']);

        $this->assertTrue($director->can('update', $booking));
    }

    #[Test]
    public function test_mentor_cannot_update_other_users_booking(): void
    {
        $area = Area::factory()->create();
        $mentor = User::factory()->create();
        $mentor->roleAssignments()->create(['role' => 'mentor', 'area_id' => $area->id]);
        $booking = Booking::factory()->create(['user_id' => User::factory()->create()->id, 'source' => 'CC']);

        $this->assertFalse($mentor->can('update', $booking));
    }

    #[Test]
    public function should_force_training_tag_returns_true_when_position_rating_exceeds_user_rating(): void
    {
        $area = Area::factory()->create();

        $position = Position::factory()->create([
            'area_id' => $area->id,
            'rating' => VatsimRating::S2->value,
        ]);

        $booking = Booking::factory()->create([
            'position_id' => $position->id,
        ]);

        $user = User::factory()->create(['rating' => VatsimRating::S1->value]);

        $service = $this->app->make(BookingService::class);
        $result = $service->shouldForceTrainingTag($booking, $position, $user);

        $this->assertTrue($result);
    }

    #[Test]
    public function get_bookable_positions_returns_positions_for_s1_rated_user(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', false);

        $area = Area::factory()->create();
        $position = Position::factory()->create([
            'area_id' => $area->id,
            'rating' => VatsimRating::S1->value,
        ]);

        $user = User::factory()->member()->create(['rating' => VatsimRating::S1->value]);
        $user->atcActivity()->create([
            'user_id' => $user->id,
            'area_id' => $area->id,
            'atc_active' => true,
            'hours' => 20,
        ]);

        $service = $this->app->make(BookingService::class);
        $positions = $service->getBookablePositions($user);

        $this->assertNotEmpty($positions);
        $this->assertTrue($positions->contains('id', $position->id));
    }

    #[Test]
    public function get_bookable_positions_only_offers_areas_where_activity_counts(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', false);
        $endorsedArea = Area::factory()->create();
        $otherArea = Area::factory()->create();
        $endorsedPosition = Position::factory()->create(['area_id' => $endorsedArea->id, 'rating' => VatsimRating::S1->value]);
        $otherPosition = Position::factory()->create(['area_id' => $otherArea->id, 'rating' => VatsimRating::S1->value]);
        $visitor = $this->createVisitor($endorsedArea);

        foreach ([$endorsedArea, $otherArea] as $area) {
            $visitor->atcActivity()->create(['area_id' => $area->id, 'atc_active' => true, 'hours' => 20]);
        }

        $positions = $this->app->make(BookingService::class)->getBookablePositions($visitor);

        $this->assertTrue($positions->contains('id', $endorsedPosition->id));
        $this->assertFalse($positions->contains('id', $otherPosition->id));
    }

    #[Test]
    public function store_refuses_positions_in_areas_where_activity_does_not_count(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', false);
        [$visitor, $endorsedPosition, $otherPosition] = $this->visitorWithActivityInTwoAreas();

        $this->actingAs($visitor)->post(route('booking.store'), $this->bookingRequest($otherPosition))->assertForbidden();
        $this->createBooking($visitor, $endorsedPosition);
    }

    #[Test]
    public function total_hours_visitor_can_only_book_in_endorsed_areas(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', true);
        [$visitor, $endorsedPosition, $otherPosition] = $this->visitorWithActivityInTwoAreas();

        $positions = $this->app->make(BookingService::class)->getBookablePositions($visitor);
        $this->assertTrue($positions->contains('id', $endorsedPosition->id));
        $this->assertFalse($positions->contains('id', $otherPosition->id));

        $this->actingAs($visitor)->post(route('booking.store'), $this->bookingRequest($otherPosition))->assertForbidden();
        $this->createBooking($visitor, $endorsedPosition);
    }

    /**
     * Neither can book by activity, but the Member's training and the
     * Visitor's existing booking get them past the create check.
     */
    #[Test]
    public function total_hours_inactive_users_can_only_book_by_activity_when_inactive_controlling_is_allowed(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', true);
        Setting::set('atcActivityAllowInactiveControlling', false);
        $trainingArea = Area::factory()->create();
        $otherArea = Area::factory()->create();
        $trainingPosition = Position::factory()->create(['area_id' => $trainingArea->id, 'rating' => VatsimRating::S1->value]);
        $otherPosition = Position::factory()->create(['area_id' => $otherArea->id, 'rating' => VatsimRating::S1->value]);
        $trainee = User::factory()->member()->create(['rating' => VatsimRating::S1->value]);
        $training = Training::factory()->create(['user_id' => $trainee->id, 'area_id' => $trainingArea->id, 'status' => TrainingStatus::ACTIVE_TRAINING]);
        $training->ratings()->attach(Rating::factory()->create(['vatsim_rating' => VatsimRating::S2]));
        $visitor = $this->createVisitor($otherArea);
        $visitor->atcActivity()->create(['area_id' => $otherArea->id, 'hours' => 0, 'atc_active' => false]);
        $visitorBooking = Booking::factory()->create(['user_id' => $visitor->id, 'position_id' => $otherPosition->id]);
        $service = $this->app->make(BookingService::class);

        $this->assertEquals([$trainingPosition->id], $service->getBookablePositions($trainee)->pluck('id')->all());
        $this->assertTrue($service->getBookablePositions($visitor)->isEmpty());
        $this->actingAs($trainee)->post(route('booking.store'), $this->bookingRequest($otherPosition))->assertForbidden();
        $this->actingAs($visitor)->post('/booking/update', ['id' => $visitorBooking->id, ...$this->bookingRequest($otherPosition)])
            ->assertForbidden()
            ->assertSee('You are not active in the area that this position belongs to.');
        $this->createBooking($trainee, $trainingPosition);

        Setting::set('atcActivityAllowInactiveControlling', true);

        $this->assertTrue($service->getBookablePositions($visitor)->contains('id', $otherPosition->id));
        $this->createBooking($trainee, $otherPosition);
    }

    #[Test]
    public function positions_in_an_area_with_only_an_inactive_row_are_not_bookable(): void
    {
        Setting::set('atcActivityBasedOnTotalHours', false);
        $activeArea = Area::factory()->create();
        $inactiveArea = Area::factory()->create();
        $inactivePosition = Position::factory()->create(['area_id' => $inactiveArea->id, 'rating' => VatsimRating::S1->value]);
        $user = User::factory()->member()->create(['rating' => VatsimRating::S1->value]);
        $user->atcActivity()->create(['area_id' => $activeArea->id, 'atc_active' => true, 'hours' => 20]);
        $user->atcActivity()->create(['area_id' => $inactiveArea->id, 'atc_active' => false, 'hours' => 0]);

        $this->assertFalse($this->app->make(BookingService::class)->getBookablePositions($user)->contains('id', $inactivePosition->id));
        $this->actingAs($user)->post(route('booking.store'), $this->bookingRequest($inactivePosition))->assertForbidden();
    }

    /**
     * A Visitor endorsed in one area, with activity in that area and one other.
     *
     * @return array{0: User, 1: Position, 2: Position} The Visitor, a position in the endorsed area and one in the other area
     */
    private function visitorWithActivityInTwoAreas(): array
    {
        $endorsedArea = Area::factory()->create();
        $otherArea = Area::factory()->create();
        $visitor = $this->createVisitor($endorsedArea);

        foreach ([$endorsedArea, $otherArea] as $area) {
            $visitor->atcActivity()->create(['area_id' => $area->id, 'atc_active' => true, 'hours' => 100]);
        }

        return [
            $visitor,
            Position::factory()->create(['area_id' => $endorsedArea->id, 'rating' => VatsimRating::S1->value]),
            Position::factory()->create(['area_id' => $otherArea->id, 'rating' => VatsimRating::S1->value]),
        ];
    }

    /**
     * @return array{date: string, start_at: string, end_at: string, position: string}
     */
    private function bookingRequest(Position $position): array
    {
        $startDate = new Carbon(fake()->dateTimeBetween('tomorrow', '+2 months'));

        return [
            'date' => $startDate->format('d/m/Y'),
            'start_at' => $startDate->format('H:i'),
            'end_at' => $startDate->copy()->addHours(2)->format('H:i'),
            'position' => $position->callsign,
        ];
    }

    #[Test]
    public function api_store_booking_forces_training_tag_when_position_rating_exceeds_user(): void
    {
        $area = Area::factory()->create();
        $s2Position = Position::factory()->create([
            'area_id' => $area->id,
            'rating' => VatsimRating::S2->value,
            'callsign' => 'TEST_GND',
        ]);
        $s1User = User::factory()->create(['rating' => VatsimRating::S1->value]);

        $startDate = Carbon::tomorrow()->addHours(10);
        $response = $this->withoutMiddleware(ApiToken::class)->postJson(route('api.booking.store'), [
            'cid' => $s1User->id,
            'date' => $startDate->format('d/m/Y'),
            'start_at' => '10:00',
            'end_at' => '12:00',
            'position' => $s2Position->callsign,
            'source' => 'TEST',
        ]);

        $response->assertSuccessful();
        $this->assertDatabaseHas('bookings', [
            'position_id' => $s2Position->id,
            'training' => 1,
        ]);
    }

    #[Test]
    public function api_store_rolls_the_end_of_an_overnight_booking_to_the_next_day(): void
    {
        $position = Position::factory()->create([
            'area_id' => Area::factory()->create()->id,
            'rating' => VatsimRating::S1->value,
        ]);
        $controller = User::factory()->create(['rating' => VatsimRating::S3->value]);
        $date = Carbon::tomorrow();

        $this->withoutMiddleware(ApiToken::class)->postJson(route('api.booking.store'), [
            'cid' => $controller->id,
            'date' => $date->format('d/m/Y'),
            'start_at' => '23:00',
            'end_at' => '01:00',
            'position' => $position->callsign,
            'source' => 'TEST',
        ])->assertSuccessful();

        $this->assertDatabaseHas('bookings', [
            'position_id' => $position->id,
            'time_start' => $date->format('Y-m-d') . ' 23:00:00',
            'time_end' => $date->copy()->addDay()->format('Y-m-d') . ' 01:00:00',
        ]);
    }

    #[Test]
    public function api_update_rolls_the_end_of_an_overnight_booking_to_the_next_day(): void
    {
        $position = Position::factory()->create([
            'area_id' => Area::factory()->create()->id,
            'rating' => VatsimRating::S1->value,
        ]);
        $controller = User::factory()->create(['rating' => VatsimRating::S3->value]);
        $date = Carbon::tomorrow();
        $booking = Booking::factory()->create([
            'user_id' => $controller->id,
            'position_id' => $position->id,
            'callsign' => $position->callsign,
            'time_start' => $date->copy()->addHours(10),
            'time_end' => $date->copy()->addHours(12),
        ]);

        $this->withoutMiddleware(ApiToken::class)->patchJson(route('api.booking.update', $booking), [
            'cid' => $controller->id,
            'date' => $date->format('d/m/Y'),
            'start_at' => '23:00',
            'end_at' => '01:00',
            'position' => $position->callsign,
        ])->assertSuccessful();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'time_end' => $date->copy()->addDay()->format('Y-m-d') . ' 01:00:00',
        ]);
    }

    #[Test]
    public function api_store_rejects_an_overnight_booking_overlapping_an_existing_one(): void
    {
        $position = Position::factory()->create([
            'area_id' => Area::factory()->create()->id,
            'rating' => VatsimRating::S1->value,
        ]);
        $controller = User::factory()->create(['rating' => VatsimRating::S3->value]);
        $date = Carbon::tomorrow();
        Booking::factory()->create([
            'position_id' => $position->id,
            'callsign' => $position->callsign,
            'time_start' => $date->copy()->addMinutes(23 * 60 + 30),
            'time_end' => $date->copy()->addMinutes(24 * 60 + 30),
        ]);

        $this->withoutMiddleware(ApiToken::class)->postJson(route('api.booking.store'), [
            'cid' => $controller->id,
            'date' => $date->format('d/m/Y'),
            'start_at' => '23:00',
            'end_at' => '01:00',
            'position' => $position->callsign,
            'source' => 'TEST',
        ])->assertStatus(400);
    }

    #[Test]
    public function api_update_rejects_overlaps_with_other_bookings_only(): void
    {
        $position = Position::factory()->create([
            'area_id' => Area::factory()->create()->id,
            'rating' => VatsimRating::S1->value,
        ]);
        $controller = User::factory()->create(['rating' => VatsimRating::S3->value]);
        $date = Carbon::tomorrow();
        [$booking] = collect([10, 14])->map(fn (int $hour) => Booking::factory()->create([
            'user_id' => $controller->id,
            'position_id' => $position->id,
            'callsign' => $position->callsign,
            'time_start' => $date->copy()->addHours($hour),
            'time_end' => $date->copy()->addHours($hour + 2),
        ]));
        $update = fn (string $endAt) => $this->withoutMiddleware(ApiToken::class)->patchJson(route('api.booking.update', $booking), [
            'cid' => $controller->id,
            'date' => $date->format('d/m/Y'),
            'start_at' => '10:00',
            'end_at' => $endAt,
            'position' => $position->callsign,
        ]);

        $update('15:00')->assertStatus(400);
        $update('13:00')->assertSuccessful();
    }

    #[Test]
    public function api_index_returns_booking_times_in_the_stored_format(): void
    {
        $position = Position::factory()->create(['area_id' => Area::factory()->create()->id]);
        Booking::factory()->create([
            'position_id' => $position->id,
            'time_start' => '2026-11-15 14:00:00',
            'time_end' => '2026-11-15 16:00:00',
        ]);

        $this->withoutMiddleware(ApiToken::class)->getJson(route('api.booking.index'))
            ->assertSuccessful()
            ->assertJsonFragment(['time_start' => '2026-11-15 14:00:00', 'time_end' => '2026-11-15 16:00:00']);
    }

    #[Test]
    public function api_update_booking_forces_training_tag_when_position_rating_exceeds_user(): void
    {
        $area = Area::factory()->create();
        $s2Position = Position::factory()->create([
            'area_id' => $area->id,
            'rating' => VatsimRating::S2->value,
            'callsign' => 'TEST_TWR',
        ]);
        $s1User = User::factory()->create(['rating' => VatsimRating::S1->value]);

        $startDate = Carbon::tomorrow()->addHours(10);
        $booking = Booking::factory()->create([
            'user_id' => $s1User->id,
            'position_id' => $s2Position->id,
            'callsign' => $s2Position->callsign,
            'time_start' => $startDate->copy()->subHours(3),
            'time_end' => $startDate->copy()->subHours(1),
        ]);

        $response = $this->withoutMiddleware(ApiToken::class)->patchJson(route('api.booking.update', $booking), [
            'cid' => $s1User->id,
            'date' => $startDate->format('d/m/Y'),
            'start_at' => '10:00',
            'end_at' => '12:00',
            'position' => $s2Position->callsign,
        ]);

        $response->assertSuccessful();
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'position_id' => $s2Position->id,
            'training' => 1,
        ]);
    }

    #[Test]
    public function visiting_users_on_familiarisation_training_can_specify_training_booking_tag(): void
    {
        $visitor = User::factory()->create([
            'rating' => VatsimRating::S3->value,
            // Assign a different division/subdivision so isMember() returns false initially
            'division' => 'EUD',
            'subdivision' => 'EUD',
        ]);

        $training = Training::factory()
            ->has(Rating::factory(['vatsim_rating' => VatsimRating::S3]))
            ->create([
                'user_id' => $visitor->id,
                'type' => 5, // Familiarisation
                'status' => 1,
                'area_id' => TEST_USER_TRAINING_AREA,
            ]);

        $startDate = Carbon::tomorrow()->addHours(2);
        $endDate = $startDate->copy()->addHours(2);

        $position = Position::factory()->create([
            'rating' => VatsimRating::S2->value,
            'callsign' => 'TEST_TWR',
            'name' => 'Test Tower',
            'area_id' => $training->area_id,
        ]);

        $bookingRequest = [
            'date' => $startDate->format('d/m/Y'),
            'start_at' => $startDate->format('H:i'),
            'end_at' => $endDate->format('H:i'),
            'position' => $position->callsign,
            'tag' => 1, // Training tag
        ];

        $response = $this->actingAs($visitor)->post(
            route('booking.store'),
            $bookingRequest
        );

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(); // Or whatever it redirects to

        $booking = Booking::latest()->first();
        $this->assertNotNull($booking);
        $this->assertEquals('TEST_TWR', $booking->callsign);
        $this->assertEquals(1, $booking->training);
        $this->assertEquals($visitor->id, $booking->user_id);
    }

    #[Test]
    public function mentors_can_specify_the_training_booking_tag(): void
    {
        $mentor = User::factory()->create(['rating' => VatsimRating::S1->value]);
        $mentor->roleAssignments()->create(['role' => 'mentor', 'area_id' => Area::factory()->create()->id]);

        $this->assertTrue($mentor->can('bookTrainingTag', Booking::class));
    }
}
