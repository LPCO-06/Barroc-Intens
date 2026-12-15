<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'cups_per_day',
        'desired_machine_count',
        'recommended_machine_id',
        'preferred_bean_id',
        'wants_maintenance_contract',
        'maintenance_frequency',
        'notes',
        'user_id',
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
            'company_id' => 'integer',
            'sales_user_id' => 'integer',
            'cups_per_day' => 'integer',
            'desired_machine_count' => 'integer',
            'recommended_machine_id' => 'integer',
            'preferred_bean_id' => 'integer',
            'wants_maintenance_contract' => 'boolean',
            'user_id' => 'integer',
            'coffee_machine_id' => 'integer',
            'coffee_bean_id' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coffeeMachine(): BelongsTo
    {
        return $this->belongsTo(CoffeeMachine::class);
    }

    public function coffeeBean(): BelongsTo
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

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }
}
