<?php

namespace Database\Factories;

use App\Models\Material;
use App\Models\WorkOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkOrderRequiredMaterialFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'work_order_id' => WorkOrder::factory(),
            'material_id' => Material::factory(),
            'required_quantity' => fake()->numberBetween(-10000, 10000),
            'used_quantity' => fake()->numberBetween(-10000, 10000),
        ];
    }
}
