<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => fake()->randomElement(['info', 'warning', 'work_order', 'quote']),
            'title' => fake()->sentence(4),
            'message' => fake()->sentence(10),
            'related_type' => null,
            'related_id' => null,
            'read_at' => fake()->optional()->dateTimeBetween('-1 week', 'now'),
        ];
    }
}
