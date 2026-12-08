<?php

namespace Database\Factories;

use App\Models\CoffeeBean;
use App\Models\CoffeeMachine;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class IntakeNoteFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'sales_user_id' => User::factory(),
            'employee_count' => fake()->numberBetween(-10000, 10000),
            'cups_per_day' => fake()->numberBetween(-10000, 10000),
            'desired_machine_count' => fake()->numberBetween(-10000, 10000),
            'recommended_machine_id' => CoffeeMachine::factory(),
            'preferred_bean_id' => CoffeeBean::factory(),
            'wants_maintenance_contract' => fake()->boolean(),
            'maintenance_frequency' => fake()->word(),
            'notes' => fake()->text(),
            'sales_user_id_id' => User::factory(),
            'recommended_machine_id_id' => CoffeeMachine::factory(),
            'preferred_bean_id_id' => CoffeeBean::factory(),
        ];
    }
}
