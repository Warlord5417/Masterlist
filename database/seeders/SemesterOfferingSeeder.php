<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Semester;
use App\Models\SemesterOffering;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SemesterOfferingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $semesters = Semester::all();

        $semesters->each(function ($semester) {
            $militaryScience1 = Course::where('code', 'MS1')->first('id');
            $militaryScience2 = Course::where('code', 'MS2')->first('id');
            $militaryScience31 = Course::where('code', 'MS31')->first('id');
            $militaryScience32 = Course::where('code', 'MS32')->first('id');
            $militaryScience41 = Course::where('code', 'MS41')->first('id');
            $militaryScience42 = Course::where('code', 'MS42')->first('id');


            if ($semester->nth_semester == '1') {
                SemesterOffering::factory()
                    ->count(3)
                    ->sequence(
                        ["course_id" => $militaryScience1->id],
                        ['course_id' => $militaryScience31->id],
                        ["course_id" => $militaryScience41->id]
                    )
                    ->create(['semester_id' => $semester->id]);
            } else {
                SemesterOffering::factory()
                    ->count(3)
                    ->sequence(
                        ["course_id" => $militaryScience2->id],
                        ["course_id" => $militaryScience32->id],
                        ["course_id" => $militaryScience42->id]
                    )
                    ->create(['semester_id' => $semester->id]);
            }
        });
    }
}
