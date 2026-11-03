<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    protected $fillable = [
        'reference_no',
        'type',
        'company_name',
        'contact_name',
        'email',
        'phone',
        'origin_pincode',
        'destination_pincode',
        'service_interest',
        'approx_weight_kg',
        'message',
        'status',
        'assigned_to',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'approx_weight_kg' => 'decimal:2',
        ];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
