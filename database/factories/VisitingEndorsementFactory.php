<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\VisitingEndorsement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VisitingEndorsement>
 */
class VisitingEndorsementFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<VisitingEndorsement>
     */
    protected $model = VisitingEndorsement::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => VisitingEndorsement::TYPE,
            'valid_from' => Carbon::now(),
            'revoked' => false,
            'expired' => false,
        ];
    }
}
