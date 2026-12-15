<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CoffeeMachineFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'description' => fake()->sentence(),
            'specifications' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 500, 4500),
            'is_available' => true,
            'is_top_selling' => fake()->boolean(30),
            'is_new' => fake()->boolean(25),
        ];
    }
}
