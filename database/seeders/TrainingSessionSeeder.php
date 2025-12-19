<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\TrainingSession;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TrainingSessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $address = Address::factory()->create();

        TrainingSession::factory()
            ->recycle($address)
            ->count(60)
            ->create();
    }
}
