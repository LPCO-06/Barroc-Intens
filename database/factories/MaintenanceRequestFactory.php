<?php

namespace Database\Factories;

use App\Models\CoffeeMachine;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaintenanceRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'machine_id' => CoffeeMachine::factory(),
            'request_type' => fake()->randomElement(['storing', 'herhaaldelijk_checkup', 'levering_apparaat', 'voorraad_op']),
            'department_location' => fake()->randomElement(['Kantine', 'Receptie', '2e verdieping', 'Directiekamer']),
            'responsible_person' => fake()->name(),
            'priority' => fake()->numberBetween(1, 3),
            'status' => fake()->randomElement(['nieuw', 'aanpak_ready', 'ingepland', 'afgerond']),
            'description' => fake()->sentence(),
        ];
    }
}
