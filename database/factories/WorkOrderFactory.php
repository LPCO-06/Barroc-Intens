<?php

namespace Database\Factories;

use App\Models\MaintenanceRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkOrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'request_id' => MaintenanceRequest::factory(),
            'lead_user_id' => User::factory(),
            'scheduled_date' => fake()->dateTimeBetween('now', '+2 weeks')->format('Y-m-d'),
            'scheduled_time' => fake()->time('H:i:s'),
            'delivery_device_count' => fake()->numberBetween(0, 3),
            'is_delivered' => fake()->boolean(50),
            'is_completed' => fake()->boolean(40),
            'notes' => fake()->optional()->sentence(),
            'completed_at' => null,
        ];
    }
}
