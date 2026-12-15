<?php

namespace Database\Factories;

use App\Models\Material;
use App\Models\WorkOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkOrderRequiredMaterialFactory extends Factory
{
    public function definition(): array
    {
        $required = fake()->numberBetween(1, 10);

        return [
            'work_order_id' => WorkOrder::factory(),
            'material_id' => Material::factory(),
            'required_quantity' => $required,
            'used_quantity' => fake()->numberBetween(0, $required),
        ];
    }
}
