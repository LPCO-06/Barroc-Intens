<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MaterialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'sku' => strtoupper(fake()->unique()->bothify('MAT-####-??')),
            'unit' => fake()->randomElement(['stuks', 'liter', 'kg', 'pak']),
            'stock_quantity' => fake()->numberBetween(5, 100),
            'min_stock_level' => fake()->numberBetween(2, 15),
        ];
    }
}
