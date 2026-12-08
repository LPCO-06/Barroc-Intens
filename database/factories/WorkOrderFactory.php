<?php

namespace Database\Factories;

use App\Models\MaintenanceRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkOrderFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'request_id' => MaintenanceRequest::factory(),
            'lead_user_id' => User::factory(),
            'scheduled_date' => fake()->date(),
            'scheduled_time' => fake()->time(),
            'delivery_device_count' => fake()->numberBetween(-10000, 10000),
            'is_delivered' => fake()->boolean(),
            'is_completed' => fake()->boolean(),
            'notes' => fake()->text(),
            'completed_at' => fake()->dateTime(),
            'request_id_id' => MaintenanceRequest::factory(),
            'lead_user_id_id' => User::factory(),
        ];
    }
}
