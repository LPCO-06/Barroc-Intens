<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\IntakeNote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuoteFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'intake_id' => IntakeNote::factory(),
            'created_by' => User::factory(),
            'status' => fake()->randomElement(["concept","te_beoordelen","goedgekeurd","afgekeurd"]),
            'contract_duration_months' => fake()->numberBetween(-10000, 10000),
            'signed_digitally' => fake()->boolean(),
            'signed_at' => fake()->dateTime(),
            'sent_at' => fake()->dateTime(),
            'intake_id_id' => IntakeNote::factory(),
            'created_by_id' => User::factory(),
        ];
    }
}
