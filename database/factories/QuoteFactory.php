<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\IntakeNote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'intake_id' => IntakeNote::factory(),
            'created_by' => User::factory(),
            'status' => fake()->randomElement(['concept', 'te_beoordelen', 'goedgekeurd', 'afgekeurd']),
            'contract_duration_months' => fake()->randomElement([12, 24, 36]),
            'signed_digitally' => fake()->boolean(50),
            'signed_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
            'sent_at' => fake()->optional()->dateTimeBetween('-2 months', 'now'),
        ];
    }
}
