<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseOrderFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'order_number' => fake()->word(),
            'supplier_name' => fake()->word(),
            'ordered_by' => User::factory(),
            'status' => fake()->randomElement(["concept","besteld","deels_ontvangen","ontvangen","geannuleerd"]),
            'ordered_at' => fake()->dateTime(),
            'expected_delivery_date' => fake()->date(),
            'received_at' => fake()->dateTime(),
            'notes' => fake()->text(),
            'ordered_by_id' => User::factory(),
        ];
    }
}
