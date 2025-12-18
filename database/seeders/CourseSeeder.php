<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Course::factory()
            ->count(6)
            ->sequence(
                ["code" => "MS1", "descriptive_name" => "Military Science 1"],
                ["code" => "MS2", "descriptive_name" => "Military Science 2"],
                ["code" => "MS31", "descriptive_name" => "Military Science 31"],
                ["code" => "MS32", "descriptive_name" => "Military Science 32"],
                ["code" => "MS41", "descriptive_name" => "Military Science 41"],
                ["code" => "MS42", "descriptive_name" => "Military Science 42"]
            )->create();
    }
}
