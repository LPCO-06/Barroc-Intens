<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CoffeeMachineFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'description' => fake()->text(),
            'specifications' => fake()->text(),
            'price' => fake()->randomFloat(2, 0, 99999999.99),
            'is_available' => fake()->boolean(),
            'is_top_selling' => fake()->boolean(),
            'is_new' => fake()->boolean(),
        ];
    }
}
