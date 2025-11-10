<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shipment;

class ShipmentsTableSeeder extends Seeder
{
    public function run()
    {
        Shipment::factory()->count(80)->create();
    }
}
