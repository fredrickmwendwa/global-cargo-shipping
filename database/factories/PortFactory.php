<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PortFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->city() . ' Port',
            'country' => $this->faker->country(),
            'port_type' => $this->faker->randomElement(['Cargo','Passenger','Mixed']),
            'coordinates' => $this->faker->latitude() . ', ' . $this->faker->longitude(),
            'depth' => $this->faker->randomFloat(2, 5, 30),
            'docking_capacity' => $this->faker->numberBetween(1, 50),
            'max_vessel_size' => $this->faker->randomFloat(2, 100, 400),
            'security_level' => $this->faker->randomElement(['High','Medium','Low']),
            'customs_authorized' => $this->faker->boolean(70),
            'operational_hours' => '24/7',
            'port_manager' => $this->faker->name(),
            'port_contact_info' => $this->faker->phoneNumber(),
            'is_active' => $this->faker->boolean(95),
        ];
    }
}
