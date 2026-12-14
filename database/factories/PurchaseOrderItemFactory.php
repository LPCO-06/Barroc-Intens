<?php

namespace Database\Factories;

use App\Models\Material;
use App\Models\PurchaseOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseOrderItemFactory extends Factory
{
    public function definition(): array
    {
        $ordered = fake()->numberBetween(5, 50);

        return [
            'purchase_order_id' => PurchaseOrder::factory(),
            'material_id' => Material::factory(),
            'quantity_ordered' => $ordered,
            'quantity_received' => fake()->numberBetween(0, $ordered),
            'unit_price' => fake()->randomFloat(2, 2, 150),
        ];
    }
}
