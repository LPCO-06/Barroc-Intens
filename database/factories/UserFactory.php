<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'password' => fake()->password(),
            'phone_number' => fake()->phoneNumber(),
            'role' => fake()->randomElement(["Admin","HoofdMaintenance","Maintenance","Inkoop","Finance","Sales","Hoofdplanner"]),
            'branch' => fake()->word(),
            'is_active' => fake()->boolean(),
        ];
    }
}
