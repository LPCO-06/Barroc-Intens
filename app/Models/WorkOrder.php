<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkOrder extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'request_id',
        'lead_user_id',
        'scheduled_date',
        'scheduled_time',
        'delivery_device_count',
        'is_delivered',
        'is_completed',
        'notes',
        'completed_at',
        'maintenance_request_id',
        'user_id',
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
            'request_id' => 'integer',
            'lead_user_id' => 'integer',
            'scheduled_date' => 'date',
            'delivery_device_count' => 'integer',
            'is_delivered' => 'boolean',
            'is_completed' => 'boolean',
            'completed_at' => 'datetime',
            'maintenance_request_id' => 'integer',
            'user_id' => 'integer',
        ];
    }

    public function maintenanceRequest(): BelongsTo
    {
        return $this->belongsTo(MaintenanceRequest::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(MaintenanceRequest::class);
    }

    public function leadUser(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function workOrderRequiredMaterials(): HasMany
    {
        return $this->hasMany(WorkOrderRequiredMaterial::class);
    }

    public function plannerSchedules(): HasMany
    {
        return $this->hasMany(PlannerSchedule::class);
    }
}
