<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ShipFactory extends Factory
{
    public function definition()
    {
        $types = ['cargo ship','passenger ship','military ship','icebreaker','fishing vessel','barge ship'];
        $statuses = ['active','under maintenance','decommissioned'];

        return [
            'name' => $this->faker->company() . ' ' . $this->faker->randomNumber(5),
            'registration_number' => strtoupper($this->faker->unique()->bothify('REG-####-??')),
            'capacity_in_tonnes' => $this->faker->randomFloat(2, 100, 10000),
            'type' => $this->faker->randomElement($types),
            'status' => $this->faker->randomElement($statuses),
            'is_active' => $this->faker->boolean(95),
        ];
    }
}
