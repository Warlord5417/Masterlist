<?php

namespace Database\Seeders;

use App\Models\Cadet;
use App\Models\Enrollment;
use App\Models\SemesterOffering;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    private function createEnrollments(SemesterOffering $semesterOffering, int $take)
    {
        $cadets = Cadet::inRandomOrder()
            ->take($take)
            ->get();

        Enrollment::factory()
            ->count($cadets->count())
            ->for($semesterOffering)
            ->sequence(
                ...$cadets->map(fn($c) => ['cadet_id' => $c->id])->toArray()
            )
            ->create();
    }

    public function run(): void
    {
        //
        SemesterOffering::all()->each(function ($semesterOffering) {
            $cadetCount = Cadet::count();

            $semesterCode = $semesterOffering->course()->first(['code'])->code;

            if ($semesterCode == 'MS1' || $semesterCode == 'MS2') {
                $take = $cadetCount < 150 ? $cadetCount : rand(350, min(500, $cadetCount));
                $this->createEnrollments($semesterOffering, $take);
            } else {
                $take = $cadetCount < 10 ? $cadetCount : rand(10, min(50, $cadetCount));
                $this->createEnrollments($semesterOffering, $take);
            }
        });
    }
}
