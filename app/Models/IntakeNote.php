<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class IntakeNote extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'company_id',
        'sales_user_id',
        'employee_count',
        'cups_per_day',
        'desired_machine_count',
        'recommended_machine_id',
        'preferred_bean_id',
        'wants_maintenance_contract',
        'maintenance_frequency',
        'notes',
        'sales_user_id_id',
        'recommended_machine_id_id',
        'preferred_bean_id_id',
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
            'sales_user_id' => 'integer',
            'recommended_machine_id' => 'integer',
            'preferred_bean_id' => 'integer',
            'wants_maintenance_contract' => 'boolean',
            'sales_user_id_id' => 'integer',
            'recommended_machine_id_id' => 'integer',
            'preferred_bean_id_id' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function salesUser(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function recommendedMachine(): BelongsTo
    {
        return $this->belongsTo(CoffeeMachine::class);
    }

    public function preferredBean(): BelongsTo
    {
        return $this->belongsTo(CoffeeBean::class);
    }

    public function salesUser(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function recommendedMachine(): BelongsTo
    {
        return $this->belongsTo(CoffeeMachine::class);
    }

    public function preferredBean(): BelongsTo
    {
        return $this->belongsTo(CoffeeBean::class);
    }

    public function quote(): HasOne
    {
        return $this->hasOne(Quote::class);
    }
}
