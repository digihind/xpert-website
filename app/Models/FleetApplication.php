<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FleetApplication extends Model
{
    protected $fillable = [
        'reference_no',
        'contact_name',
        'email',
        'phone',
        'company_name',
        'city',
        'applicant_type',
        'vehicle_count',
        'vehicle_types',
        'message',
        'status',
        'admin_notes',
    ];

    /**
     * @return array<string, string>
     */
    public static function applicantTypes(): array
    {
        return [
            'fleet_owner' => 'Fleet owner',
            'driver' => 'Driver',
            'vendor' => 'Vendor / transporter',
            'aggregator' => 'Aggregator / broker',
        ];
    }

    public function applicantTypeLabel(): string
    {
        return self::applicantTypes()[$this->applicant_type] ?? ucfirst(str_replace('_', ' ', (string) $this->applicant_type));
    }
}
