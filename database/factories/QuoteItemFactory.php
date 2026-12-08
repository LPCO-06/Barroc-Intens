<?php

namespace Database\Factories;

use App\Models\CoffeeBean;
use App\Models\CoffeeMachine;
use App\Models\Quote;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuoteItemFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'quote_id' => Quote::factory(),
            'machine_id' => CoffeeMachine::factory(),
            'bean_id' => CoffeeBean::factory(),
            'description' => fake()->text(),
            'quantity' => fake()->numberBetween(-10000, 10000),
            'unit_price' => fake()->randomFloat(2, 0, 99999999.99),
            'machine_id_id' => CoffeeMachine::factory(),
            'bean_id_id' => CoffeeBean::factory(),
        ];
    }
}
