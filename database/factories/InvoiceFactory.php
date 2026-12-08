<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Quote;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'quote_id' => Quote::factory(),
            'company_id' => Company::factory(),
            'invoice_number' => fake()->word(),
            'amount' => fake()->randomFloat(2, 0, 99999999.99),
            'status' => fake()->randomElement(["concept","verzonden","betaald","herinnering","deurwaarder"]),
            'due_date' => fake()->date(),
            'paid_at' => fake()->dateTime(),
            'sent_at' => fake()->dateTime(),
        ];
    }
}
