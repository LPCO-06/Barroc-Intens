<?php

namespace Database\Factories;

use App\Models\CoffeeMachine;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaintenanceRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'machine_id' => CoffeeMachine::factory(),
            'request_type' => fake()->randomElement(["storing","herhaaldelijk_checkup","levering_apparaat","voorraad_op"]),
            'department_location' => fake()->word(),
            'responsible_person' => fake()->word(),
            'priority' => fake()->numberBetween(-10000, 10000),
            'status' => fake()->randomElement(["nieuw","aanpak_ready","ingepland","afgerond"]),
            'description' => fake()->text(),
            'machine_id_id' => CoffeeMachine::factory(),
        ];
    }
}
