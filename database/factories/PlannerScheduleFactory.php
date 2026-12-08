<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlannerScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'work_order_id' => WorkOrder::factory(),
            'schedule_date' => fake()->date(),
            'start_time' => fake()->time(),
            'end_time' => fake()->time(),
            'maintenance_method' => fake()->word(),
            'schedule_type' => fake()->randomElement(["taak","beschikbaarheid","werkdag_aanpassing","vakantie"]),
            'approval_status' => fake()->randomElement(["goedgekeurd","in_behandeling","afgekeurd"]),
            'approved_by' => User::factory(),
            'approved_by_id' => User::factory(),
        ];
    }
}
