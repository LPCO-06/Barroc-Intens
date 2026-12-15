<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceRequest extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'company_id',
        'machine_id',
        'request_type',
        'department_location',
        'responsible_person',
        'priority',
        'status',
        'description',
        'coffee_machine_id',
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
            'company_id' => 'integer',
            'machine_id' => 'integer',
            'priority' => 'integer',
            'coffee_machine_id' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function coffeeMachine(): BelongsTo
    {
        return $this->belongsTo(CoffeeMachine::class);
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(CoffeeMachine::class);
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }
}
