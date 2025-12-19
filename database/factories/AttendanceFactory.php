<?php

namespace Database\Factories;

use App\Models\Enrollment;
use App\Models\TrainingSession;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "enrollment_id" => Enrollment::factory(),
            "training_session_id" => TrainingSession::factory(),
            "time_in" => fake()->optional()->time(),
            "time_out" => fake()->optional()->time(),
            "hours_credit" => fake()->randomFloat(2, 3, 4),
            "remarks" => fake()->realText()
        ];
    }
}
