<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'address' => fake()->word(),
            'postal_code' => fake()->postcode(),
            'city' => fake()->city(),
            'phone_number' => fake()->phoneNumber(),
            'email' => fake()->safeEmail(),
            'employee_count' => fake()->numberBetween(-10000, 10000),
            'contact_person' => fake()->word(),
            'created_by' => User::factory(),
            'created_by_id' => User::factory(),
        ];
    }
}
