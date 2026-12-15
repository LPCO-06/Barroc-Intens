<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CoffeeBeanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true) . ' Blend',
            'roast_level' => fake()->randomElement(['Light', 'Medium', 'Medium-Dark', 'Dark']),
            'flavor_notes' => fake()->words(3, true),
            'price_per_kg' => fake()->randomFloat(2, 12, 45),
            'is_available' => true,
        ];
    }
}
