<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PincodeServiceability extends Model
{
    protected $fillable = [
        'origin_pincode',
        'destination_pincode',
        'service_type',
        'tat_days',
        'base_rate_per_kg',
        'min_charge',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tat_days' => 'integer',
            'base_rate_per_kg' => 'decimal:2',
            'min_charge' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
