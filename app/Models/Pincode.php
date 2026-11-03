<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pincode extends Model
{
    protected $fillable = [
        'pincode',
        'office_name',
        'city',
        'district',
        'state',
        'region',
        'is_serviceable',
        'surface_enabled',
        'express_enabled',
        'air_enabled',
        'hub_id',
    ];

    protected function casts(): array
    {
        return [
            'is_serviceable' => 'boolean',
            'surface_enabled' => 'boolean',
            'express_enabled' => 'boolean',
            'air_enabled' => 'boolean',
        ];
    }

    public function hub(): BelongsTo
    {
        return $this->belongsTo(Hub::class);
    }

    public static function isValidIndianPin(string $pincode): bool
    {
        return (bool) preg_match('/^[1-9][0-9]{5}$/', $pincode);
    }
}
