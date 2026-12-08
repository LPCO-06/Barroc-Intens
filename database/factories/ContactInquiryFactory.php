<?php

namespace Database\Factories;

use App\Models\CoffeeMachine;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactInquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'company_name' => fake()->word(),
            'contact_name' => fake()->word(),
            'email' => fake()->safeEmail(),
            'phone_number' => fake()->phoneNumber(),
            'interested_machine_id' => CoffeeMachine::factory(),
            'message' => fake()->text(),
            'confirmation_sent' => fake()->boolean(),
            'interested_machine_id_id' => CoffeeMachine::factory(),
        ];
    }
}
