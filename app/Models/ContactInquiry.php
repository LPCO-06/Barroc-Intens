<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactInquiry extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'company_name',
        'contact_name',
        'email',
        'phone_number',
        'interested_machine_id',
        'message',
        'confirmation_sent',
        'interested_machine_id_id',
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
            'interested_machine_id' => 'integer',
            'confirmation_sent' => 'boolean',
            'interested_machine_id_id' => 'integer',
        ];
    }

    public function interestedMachine(): BelongsTo
    {
        return $this->belongsTo(CoffeeMachine::class);
    }

    public function interestedMachine(): BelongsTo
    {
        return $this->belongsTo(CoffeeMachine::class);
    }
}
