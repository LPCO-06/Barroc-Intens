<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseOrder extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'order_number',
        'supplier_name',
        'ordered_by',
        'status',
        'ordered_at',
        'expected_delivery_date',
        'received_at',
        'notes',
        'ordered_by_id',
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
            'ordered_by' => 'integer',
            'ordered_at' => 'datetime',
            'expected_delivery_date' => 'date',
            'received_at' => 'datetime',
            'ordered_by_id' => 'integer',
        ];
    }

    public function orderedBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orderedBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function purchaseOrderItems(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }
}
