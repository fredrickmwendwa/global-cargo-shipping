<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ship;

class ShipsTableSeeder extends Seeder
{
    public function run()
    {
        Ship::factory()->count(10)->create();
    }
}
