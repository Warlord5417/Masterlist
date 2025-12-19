<?php

namespace Database\Factories;

use App\Models\Address;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TrainingSession>
 */
class TrainingSessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "date_conducted" => fake()->unique()->date(),
            "time_start" => fake()->time(),
            "time_end" => fake()->time(),
            "hours_credit" => 4,
            "address_id" => Address::factory()
        ];
    }
}
