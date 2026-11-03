<?php

namespace Database\Seeders;

use App\Models\Hub;
use App\Support\SiteContent;
use Illuminate\Database\Seeder;

class LocationsSeeder extends Seeder
{
    public function run(): void
    {
        $codes = [];

        foreach (SiteContent::networkOffices() as $office) {
            $code = $office['code'] ?? strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $office['city']), 0, 3)).'-RG';
            $codes[] = $code;

            Hub::query()->updateOrCreate(
                ['code' => $code],
                [
                    'name' => $office['city'].' '.$office['role'],
                    'city' => $office['city'],
                    'state' => $office['state'] ?? 'India',
                    'pincode' => $office['pincode'] ?? '000000',
                    'address' => $office['address'] ?? null,
                    'phone' => $office['phone'] ?? null,
                    'email' => $office['email'] ?? null,
                    'type' => str_contains(strtolower($office['role']), 'head') ? 'hq' : 'regional',
                    'is_active' => true,
                ]
            );
        }

        // Keep legacy hubs (e.g. Mumbai demo) off the public coverage page
        Hub::query()
            ->whereNotIn('code', $codes)
            ->update(['is_active' => false]);
    }
}
