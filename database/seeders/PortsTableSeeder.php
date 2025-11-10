<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Port;

class PortsTableSeeder extends Seeder
{
    public function run()
    {
        Port::factory()->count(12)->create();
    }
}
