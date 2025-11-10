<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cargo;

class CargoTableSeeder extends Seeder
{
    public function run()
    {
        Cargo::factory()->count(80)->create();
    }
}
