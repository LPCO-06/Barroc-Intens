<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CoffeeBeanFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'roast_level' => fake()->word(),
            'flavor_notes' => fake()->word(),
            'price_per_kg' => fake()->randomFloat(2, 0, 999999.99),
            'is_available' => fake()->boolean(),
        ];
    }
}
