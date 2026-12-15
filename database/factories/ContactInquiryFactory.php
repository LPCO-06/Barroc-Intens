<?php

namespace Database\Factories;

use App\Models\CoffeeMachine;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactInquiryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_name' => fake()->company(),
            'contact_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone_number' => fake()->phoneNumber(),
            'interested_machine_id' => CoffeeMachine::factory(),
            'message' => fake()->paragraph(),
            'confirmation_sent' => fake()->boolean(70),
        ];
    }
}
