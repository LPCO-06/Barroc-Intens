<?php

namespace Database\Factories;

use App\Models\CoffeeBean;
use App\Models\CoffeeMachine;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class IntakeNoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'user_id' => User::factory(),
            'sales_user_id' => User::factory(),
            'employee_count' => fake()->numberBetween(5, 200),
            'cups_per_day' => fake()->numberBetween(20, 500),
            'desired_machine_count' => fake()->numberBetween(1, 5),
            'recommended_machine_id' => CoffeeMachine::factory(),
            'coffee_machine_id' => CoffeeMachine::factory(),
            'preferred_bean_id' => CoffeeBean::factory(),
            'wants_maintenance_contract' => fake()->boolean(75),
            'maintenance_frequency' => fake()->randomElement(['maandelijks', 'kwartaal', 'halfjaarlijks', 'jaarlijks']),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
