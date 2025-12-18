<?php

namespace Database\Seeders;

use App\Models\Cadet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CadetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cadet::factory()->count(500)->create();
    }
}
