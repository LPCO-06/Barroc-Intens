<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlannerScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'work_order_id' => WorkOrder::factory(),
            'schedule_date' => fake()->dateTimeBetween('now', '+2 weeks')->format('Y-m-d'),
            'start_time' => '09:00:00',
            'end_time' => '12:00:00',
            'maintenance_method' => fake()->randomElement(['Preventief', 'Storing', 'Installatie', null]),
            'schedule_type' => fake()->randomElement(['taak', 'beschikbaarheid', 'werkdag_aanpassing', 'vakantie']),
            'approval_status' => fake()->randomElement(['goedgekeurd', 'in_behandeling', 'afgekeurd']),
            'approved_by' => null,
        ];
    }
}
