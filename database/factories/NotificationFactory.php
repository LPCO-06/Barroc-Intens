<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => fake()->word(),
            'title' => fake()->sentence(4),
            'message' => fake()->text(),
            'related_type' => fake()->word(),
            'related_id' => fake()->randomNumber(),
            'read_at' => fake()->dateTime(),
        ];
    }
}
