<?php

namespace Database\Factories;

use App\Models\Cargo;
use App\Models\Ship;
use App\Models\Port;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShipmentFactory extends Factory
{
    public function definition()
    {
        $cargo = Cargo::inRandomOrder()->first();
        $ship = Ship::inRandomOrder()->first();
        $origin = Port::inRandomOrder()->first();
        $destination = Port::inRandomOrder()->where('id','!=',$origin?->id)->first();

        $departure = $this->faker->dateTimeBetween('-1 months', '+1 months');
        $estimate = (clone $departure)->modify('+'.rand(3,30).' days');

        return [
            'cargo_id' => $cargo?->id ?? null,
            'ship_id' => $ship?->id ?? null,
            'origin_port_id' => $origin?->id ?? null,
            'destination_port_id' => $destination?->id ?? null,
            'departure_date' => $departure->format('Y-m-d'),
            'arrival_estimate' => $estimate->format('Y-m-d'),
            'actual_arrival_date' => (rand(0,1) ? $estimate->format('Y-m-d') : null),
            'status' => $this->faker->randomElement(['pending','in_transit','delivered','delayed']),
            'is_active' => true,
        ];
    }
}
