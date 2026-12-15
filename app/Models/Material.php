<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'sku',
        'unit',
        'is_consumable',
        'stock_quantity',
        'min_stock_level',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'is_consumable' => 'boolean',
            'stock_quantity' => 'integer',
            'min_stock_level' => 'integer',
        ];
    }

    public function workOrderRequiredMaterials(): HasMany
    {
        return $this->hasMany(WorkOrderRequiredMaterial::class);
    }
}
