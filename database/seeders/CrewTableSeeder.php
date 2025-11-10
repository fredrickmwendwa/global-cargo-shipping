<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Crew;

class CrewTableSeeder extends Seeder
{
    public function run()
    {
        Crew::factory()->count(60)->create();
    }
}
