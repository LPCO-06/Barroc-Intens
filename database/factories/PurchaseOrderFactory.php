<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseOrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_number' => strtoupper(fake()->unique()->bothify('PO-2026-####')),
            'supplier_name' => fake()->company(),
            'ordered_by' => User::factory(),
            'status' => fake()->randomElement(['concept', 'besteld', 'deels_ontvangen', 'ontvangen', 'geannuleerd']),
            'ordered_at' => fake()->dateTimeBetween('-2 months', 'now'),
            'expected_delivery_date' => fake()->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'received_at' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
