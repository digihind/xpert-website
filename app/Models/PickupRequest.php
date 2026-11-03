<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PickupRequest extends Model
{
    protected $fillable = [
        'reference_no',
        'company_name',
        'contact_name',
        'email',
        'phone',
        'origin_pincode',
        'destination_pincode',
        'pickup_address',
        'city',
        'preferred_date',
        'preferred_time_slot',
        'service_type',
        'approx_weight_kg',
        'pieces',
        'cargo_description',
        'status',
        'assigned_to',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'approx_weight_kg' => 'decimal:2',
        ];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
