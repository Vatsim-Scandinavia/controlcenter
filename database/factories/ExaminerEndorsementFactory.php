<?php

namespace Database\Factories;

use App\Models\ExaminerEndorsement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExaminerEndorsement>
 */
class ExaminerEndorsementFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<ExaminerEndorsement>
     */
    protected $model = ExaminerEndorsement::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => ExaminerEndorsement::TYPE,
            'valid_from' => Carbon::now(),
            'revoked' => false,
            'expired' => false,
        ];
    }
}
