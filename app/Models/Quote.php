<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quote extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'company_id',
        'intake_id',
        'created_by',
        'reviewed_by',
        'status',
        'rejection_reason',
        'contract_duration_months',
        'total_amount',
        'signed_digitally',
        'signed_at',
        'sent_at',
        'intake_note_id',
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
            'company_id' => 'integer',
            'intake_id' => 'integer',
            'created_by' => 'integer',
            'reviewed_by' => 'integer',
            'contract_duration_months' => 'integer',
            'total_amount' => 'decimal:2',
            'signed_digitally' => 'boolean',
            'signed_at' => 'datetime',
            'sent_at' => 'datetime',
            'intake_note_id' => 'integer',
            'user_id' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function intakeNote(): BelongsTo
    {
        return $this->belongsTo(IntakeNote::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function intake(): BelongsTo
    {
        return $this->belongsTo(IntakeNote::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quoteItems(): HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
