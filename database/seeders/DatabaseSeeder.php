<?php

namespace Database\Seeders;

use App\Enums\ConsignmentStatus;
use App\Enums\UserRole;
use App\Models\CmsSetting;
use App\Models\Consignment;
use App\Models\ConsignmentEvent;
use App\Models\Hub;
use App\Models\Pincode;
use App\Models\PincodeServiceability;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $hq = Hub::query()->create([
            'code' => 'JSR-HQ',
            'name' => 'Jamshedpur Head Office',
            'city' => 'Jamshedpur',
            'state' => 'Jharkhand',
            'pincode' => '831016',
            'address' => 'Road No-04, House No-02, Parwati Nagar, Jojobera, (Tata Motors South Gate), JH',
            'phone' => '6572277008',
            'email' => null,
            'type' => 'hq',
            'is_active' => true,
        ]);

        $this->call(LocationsSeeder::class);

        User::query()->create([
            'name' => 'Super Admin',
            'email' => 'admin@xpertlogistics.co',
            'password' => Hash::make('password'),
            'role' => UserRole::SuperAdmin,
            'phone' => '9876543210',
            'hub_id' => $hq->id,
            'is_active' => true,
        ]);

        $pins = [
            ['pincode' => '831001', 'city' => 'Jamshedpur', 'state' => 'Jharkhand', 'office_name' => 'Jamshedpur HO'],
            ['pincode' => '400001', 'city' => 'Mumbai', 'state' => 'Maharashtra', 'office_name' => 'Fort SO'],
            ['pincode' => '110001', 'city' => 'New Delhi', 'state' => 'Delhi', 'office_name' => 'Connaught Place'],
            ['pincode' => '700001', 'city' => 'Kolkata', 'state' => 'West Bengal', 'office_name' => 'BBD Bag'],
            ['pincode' => '560001', 'city' => 'Bengaluru', 'state' => 'Karnataka', 'office_name' => 'GPO'],
            ['pincode' => '600001', 'city' => 'Chennai', 'state' => 'Tamil Nadu', 'office_name' => 'GPO'],
        ];

        foreach ($pins as $pin) {
            Pincode::query()->create([
                ...$pin,
                'is_serviceable' => true,
                'surface_enabled' => true,
                'express_enabled' => true,
                'air_enabled' => true,
                'hub_id' => $hq->id,
            ]);
        }

        PincodeServiceability::query()->create([
            'origin_pincode' => '831001',
            'destination_pincode' => '400001',
            'service_type' => 'surface',
            'tat_days' => 4,
            'base_rate_per_kg' => 12.50,
            'min_charge' => 450,
            'is_active' => true,
        ]);

        PincodeServiceability::query()->create([
            'origin_pincode' => '831001',
            'destination_pincode' => '400001',
            'service_type' => 'express',
            'tat_days' => 2,
            'base_rate_per_kg' => 28.00,
            'min_charge' => 750,
            'is_active' => true,
        ]);

        $services = [
            ['slug' => 'surface-freight', 'title' => 'Surface Freight', 'icon' => 'fa-truck', 'excerpt' => 'FTL & LTL pan-India with hub-and-spoke reliability.', 'sort_order' => 1],
            ['slug' => 'express-cargo-qss', 'title' => 'QSS Express Cargo', 'icon' => 'fa-bolt', 'excerpt' => 'Time-definite express lanes with priority handling.', 'sort_order' => 2],
            ['slug' => 'multimodal', 'title' => 'Multimodal Air / Rail', 'icon' => 'fa-plane', 'excerpt' => 'Hybrid network lanes balancing speed and cost.', 'sort_order' => 3],
            ['slug' => 'warehousing', 'title' => 'Warehousing', 'icon' => 'fa-warehouse', 'excerpt' => 'Storage & distribution for B2B supply chains.', 'sort_order' => 4],
            ['slug' => 'odc-cargo', 'title' => 'Over Dimensional Cargo', 'icon' => 'fa-truck-ramp-box', 'excerpt' => 'Project & ODC moves with route surveys and escorts.', 'sort_order' => 5],
            ['slug' => 'air-freight', 'title' => 'Air Freight', 'icon' => 'fa-plane-departure', 'excerpt' => 'Priority air cargo for critical consignments.', 'sort_order' => 6],
            ['slug' => 'rail-freight', 'title' => 'Rail Freight', 'icon' => 'fa-train', 'excerpt' => 'Rail corridor capacity for scheduled enterprise moves.', 'sort_order' => 7],
            ['slug' => 'international', 'title' => 'International', 'icon' => 'fa-globe', 'excerpt' => 'Air & ocean forwarding with associate partners.', 'sort_order' => 8],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(
                ['slug' => $service['slug']],
                [
                    ...$service,
                    'is_featured' => true,
                    'is_published' => true,
                ]
            );
        }

        CmsSetting::query()->insert([
            [
                'group' => 'hero',
                'key' => 'hero_title',
                'value' => 'We Run With Quality Across India',
                'type' => 'text',
                'label' => 'Hero Title',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'group' => 'hero',
                'key' => 'hero_subtitle',
                'value' => 'Enterprise surface freight, express cargo, multimodal & warehousing — engineered for B2B reliability.',
                'type' => 'textarea',
                'label' => 'Hero Subtitle',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $consignment = Consignment::query()->create([
            'awb_number' => 'XPERT10000001',
            'lr_number' => 'LR-JSR-77821',
            'service_type' => 'express',
            'status' => ConsignmentStatus::InTransit,
            'origin_pincode' => '831001',
            'destination_pincode' => '400001',
            'origin_city' => 'Jamshedpur',
            'destination_city' => 'Mumbai',
            'shipper_name' => 'Xpert Demo Shipper',
            'shipper_phone' => '9876500001',
            'consignee_name' => 'Demo Consignee Pvt Ltd',
            'consignee_phone' => '9876500002',
            'actual_weight_kg' => 24.5,
            'volumetric_weight_kg' => 18.0,
            'chargeable_weight_kg' => 24.5,
            'pieces' => 2,
            'current_hub_id' => $hq->id,
            'current_location' => 'Nagpur Transit Hub',
            'booked_at' => now()->subDays(2),
            'picked_up_at' => now()->subDays(2)->addHours(4),
            'expected_delivery_at' => now()->addDay(),
        ]);

        $timeline = [
            ['status' => 'booked', 'location' => 'Jamshedpur HQ', 'remarks' => 'Consignment booked', 'hours' => 48],
            ['status' => 'picked_up', 'location' => 'Jamshedpur HQ', 'remarks' => 'Picked up from shipper', 'hours' => 44],
            ['status' => 'in_transit', 'location' => 'Ranchi Gateway', 'remarks' => 'Departed origin hub', 'hours' => 30],
            ['status' => 'at_hub', 'location' => 'Nagpur Transit Hub', 'remarks' => 'Arrived at transit hub', 'hours' => 8],
        ];

        foreach ($timeline as $event) {
            ConsignmentEvent::query()->create([
                'consignment_id' => $consignment->id,
                'status' => $event['status'],
                'location' => $event['location'],
                'remarks' => $event['remarks'],
                'hub_id' => $hq->id,
                'event_at' => now()->subHours($event['hours']),
            ]);
        }

        $this->call(CmsSeeder::class);
        $this->call(StructuredContentSeeder::class);
        $this->call(FooterSeeder::class);
    }
}
