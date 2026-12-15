<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'kvk_number' => fake()->numerify('########'),
            'address' => fake()->streetAddress(),
            'postal_code' => fake()->postcode(),
            'city' => fake()->city(),
            'phone_number' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'employee_count' => fake()->numberBetween(5, 250),
            'contact_person' => fake()->name(),
            'created_by' => User::factory(),
            'user_id' => User::factory(),
        ];
    }
}
