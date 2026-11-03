<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsignmentEvent extends Model
{
    protected $fillable = [
        'consignment_id',
        'status',
        'location',
        'hub_id',
        'remarks',
        'notify_sms',
        'notify_email',
        'event_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'notify_sms' => 'boolean',
            'notify_email' => 'boolean',
            'event_at' => 'datetime',
        ];
    }

    public function consignment(): BelongsTo
    {
        return $this->belongsTo(Consignment::class);
    }

    public function hub(): BelongsTo
    {
        return $this->belongsTo(Hub::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
