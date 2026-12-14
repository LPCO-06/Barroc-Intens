<?php

namespace Database\Factories;

use App\Models\CoffeeBean;
use App\Models\CoffeeMachine;
use App\Models\Quote;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuoteItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'quote_id' => Quote::factory(),
            'machine_id' => CoffeeMachine::factory(),
            'bean_id' => null,
            'description' => fake()->sentence(4),
            'quantity' => fake()->numberBetween(1, 5),
            'unit_price' => fake()->randomFloat(2, 20, 2500),
        ];
    }
}
