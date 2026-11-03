<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hub extends Model
{
    protected $fillable = [
        'code',
        'name',
        'city',
        'state',
        'pincode',
        'address',
        'phone',
        'email',
        'image_path',
        'type',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function pincodes(): HasMany
    {
        return $this->hasMany(Pincode::class);
    }

    public function consignments(): HasMany
    {
        return $this->hasMany(Consignment::class, 'current_hub_id');
    }
}
