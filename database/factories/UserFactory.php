<?php

namespace Database\Factories;

use App\Helpers\FactoryHelper;
use App\Helpers\VatsimRating;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {

        // get random region
        $region = FactoryHelper::region();

        // get random division depending on region
        $division = FactoryHelper::division($region);

        // division id
        $divisionId = $division[0];

        // are subdivision allowed?
        $subdivisionAllowed = $division[1];

        // if allowed get random subdivision depending on division else null
        $subdivision = ($subdivisionAllowed) ? FactoryHelper::subdivision($divisionId) : null;

        // users rating id

        $rating = $this->faker->randomElement(VatsimRating::CONTROLLER_RATINGS);

        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),

            'rating' => $rating,
            'rating_short' => $rating->name,
            'rating_long' => FactoryHelper::longRating($rating),

            'region' => $region,
            'division' => $divisionId,
            'subdivision' => $subdivision,

            'last_login' => Carbon::now(),
            'setting_notify_newreport' => false,
            'setting_notify_newreq' => false,
            'setting_notify_closedreq' => false,
            'setting_notify_newexamreport' => false,
        ];
    }

    /**
     * A user in the division, whose ATC activity counts in every area.
     */
    public function member(): static
    {
        return $this->state(fn (): array => [config('app.mode') => config('app.owner_code')]);
    }
}
