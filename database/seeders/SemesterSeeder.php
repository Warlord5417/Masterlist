<?php

namespace Database\Seeders;

use App\Models\SchoolYear;
use App\Models\Semester;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SemesterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SchoolYear::all()->each(function ($schoolYear) {
            Semester::factory()
                ->count(2)
                ->sequence(['nth_semester' => 1], ['nth_semester' => 2])
                ->create(['school_year_id' => $schoolYear->id]);
        });
    }
}
