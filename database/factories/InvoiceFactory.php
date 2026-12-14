<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Quote;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'quote_id' => Quote::factory(),
            'company_id' => Company::factory(),
            'invoice_number' => strtoupper(fake()->unique()->bothify('INV-2026-####')),
            'amount' => fake()->randomFloat(2, 150, 7500),
            'status' => fake()->randomElement(['concept', 'verzonden', 'betaald', 'herinnering', 'deurwaarder']),
            'due_date' => fake()->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
            'paid_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
            'sent_at' => fake()->optional()->dateTimeBetween('-2 months', 'now'),
        ];
    }
}
