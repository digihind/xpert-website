<?php

namespace App\Models;

use App\Enums\ConsignmentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consignment extends Model
{
    protected $fillable = [
        'awb_number',
        'lr_number',
        'service_type',
        'status',
        'origin_pincode',
        'destination_pincode',
        'origin_city',
        'destination_city',
        'shipper_name',
        'shipper_phone',
        'shipper_address',
        'consignee_name',
        'consignee_phone',
        'consignee_address',
        'actual_weight_kg',
        'volumetric_weight_kg',
        'chargeable_weight_kg',
        'pieces',
        'contents',
        'declared_value',
        'current_hub_id',
        'current_location',
        'pod_path',
        'booked_at',
        'picked_up_at',
        'delivered_at',
        'expected_delivery_at',
        'created_by',
        'client_user_id',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'status' => ConsignmentStatus::class,
            'actual_weight_kg' => 'decimal:3',
            'volumetric_weight_kg' => 'decimal:3',
            'chargeable_weight_kg' => 'decimal:3',
            'declared_value' => 'decimal:2',
            'booked_at' => 'datetime',
            'picked_up_at' => 'datetime',
            'delivered_at' => 'datetime',
            'expected_delivery_at' => 'datetime',
        ];
    }

    public function events(): HasMany
    {
        return $this->hasMany(ConsignmentEvent::class)->orderBy('event_at');
    }

    public function currentHub(): BelongsTo
    {
        return $this->belongsTo(Hub::class, 'current_hub_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_user_id');
    }

    public function hasPod(): bool
    {
        return filled($this->pod_path);
    }
}
