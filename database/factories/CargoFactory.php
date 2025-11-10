<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class CargoFactory extends Factory
{
    public function definition()
    {
        $types = ['perishable','dangerous','general','other'];

        return [
            'description' => $this->faker->sentence(8),
            'weight' => $this->faker->randomFloat(2, 1, 5000),
            'volume' => $this->faker->randomFloat(2, 0.1, 1000),
            'client_id' => Client::inRandomOrder()->first()?->id ?? null,
            'cargo_type' => $this->faker->randomElement($types),
            'is_active' => $this->faker->boolean(95),
        ];
    }
}
