<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cadet>
 */
class CadetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "edp_number" => fake()->unique()->numberBetween('1', '999999'),
            "first_name" => fake()->firstName(),
            "middle_name" => fake()->lastName(),
            "last_name" => fake()->lastName(),
            "sex" => fake()->randomElement(['Male', 'Female']),
            "date_of_birth" => fake()->date(),
            "blood_type" => fake()->bloodType(),
            "height_in_meters" => fake()->randomFloat(2, 1.5, 2),
            "weight_in_kilograms" => fake()->randomFloat(2, 50, 100)
        ];
    }
}
