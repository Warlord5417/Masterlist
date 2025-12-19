<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Attendance;
use App\Models\Enrollment;
use App\Models\TrainingSession;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $enrollments = Enrollment::all();
        $address = Address::factory()->create();

        $enrollments->each(function ($enrollment) use ($address) {
            $trainingSessions = TrainingSession::factory()
                ->count(15)
                ->for($address)
                ->create();

            $trainingSessions->each(function ($trainingSession)  use ($enrollment) {
                Attendance::factory()
                    ->for($enrollment)
                    ->for($trainingSession)
                    ->create();
            });
        });
    }
}
