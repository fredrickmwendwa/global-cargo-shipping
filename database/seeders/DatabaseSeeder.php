<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            ClientsTableSeeder::class,
            ShipsTableSeeder::class,
            PortsTableSeeder::class,
            CargoTableSeeder::class, // depends on clients
            CrewTableSeeder::class,  // depends on ships
            ShipmentsTableSeeder::class, // depends on cargo, ships, ports
        ]);
    }
}
