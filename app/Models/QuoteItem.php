<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'quote_id',
        'machine_id',
        'bean_id',
        'description',
        'quantity',
        'unit_price',
        'coffee_machine_id',
        'coffee_bean_id',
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
            'quote_id' => 'integer',
            'machine_id' => 'integer',
            'bean_id' => 'integer',
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'coffee_machine_id' => 'integer',
            'coffee_bean_id' => 'integer',
        ];
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function coffeeMachine(): BelongsTo
    {
        return $this->belongsTo(CoffeeMachine::class);
    }

    public function coffeeBean(): BelongsTo
    {
        return $this->belongsTo(CoffeeBean::class);
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(CoffeeMachine::class);
    }

    public function bean(): BelongsTo
    {
        return $this->belongsTo(CoffeeBean::class);
    }
}
