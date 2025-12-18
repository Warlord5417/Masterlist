<?php

namespace Database\Factories;

use App\Models\Cadet;
use App\Models\SemesterOffering;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Enrollment>
 */
class EnrollmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "cadet_id" => Cadet::factory(),
            "semester_offering_id" => SemesterOffering::factory()
        ];
    }
}
