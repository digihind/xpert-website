<?php

namespace Database\Seeders;

use App\Models\CmsSetting;
use App\Models\FooterColumn;
use App\Models\FooterLink;
use App\Models\SitePage;
use App\Support\Company;
use App\Support\FooterCms;
use Illuminate\Database\Seeder;

class FooterSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();
        $this->seedPages();
        $this->seedMenus();
    }

    private function seedSettings(): void
    {
        foreach (FooterCms::defaults() as $key => $value) {
            CmsSetting::setValue($key, $value, 'footer', str_contains($key, 'subheading') || str_contains($key, 'address') ? 'textarea' : 'text', $key);
        }
    }

    private function seedPages(): void
    {
        $pages = [
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy',
                'eyebrow' => 'Legal',
                'lead' => 'How Xpert Logistics collects, uses and protects information.',
                'body' => $this->privacyBody(),
                'sort_order' => 1,
            ],
            [
                'slug' => 'terms-of-service',
                'title' => 'Terms & Conditions',
                'eyebrow' => 'Legal',
                'lead' => 'Terms that apply when you book or use Xpert Logistics services.',
                'body' => $this->termsBody(),
                'sort_order' => 2,
            ],
            [
                'slug' => 'banned-items',
                'title' => 'Banned / Dangerous Goods',
                'eyebrow' => 'Compliance',
                'lead' => 'Items that cannot move on standard surface, air or rail products without prior written clearance.',
                'body' => $this->bannedBody(),
                'sort_order' => 3,
            ],
        ];

        foreach ($pages as $page) {
            SitePage::query()->updateOrCreate(
                ['slug' => $page['slug']],
                [
                    ...$page,
                    'image_path' => 'images/graphics/hero-bg-geometric.png',
                    'is_published' => true,
                ]
            );
        }
    }

    private function seedMenus(): void
    {
        if (FooterColumn::query()->exists()) {
            return;
        }

        $locate = FooterColumn::query()->create([
            'title' => 'Locate Us',
            'type' => 'links',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $this->links($locate, [
            ['Track Shipments', 'route', 'tracking.page'],
            ['Our Network', 'route', 'coverage'],
            ['Contact', 'route', 'contact'],
            ['Sitemap', 'route', 'home'],
        ]);

        $read = FooterColumn::query()->create([
            'title' => 'Read',
            'type' => 'links',
            'sort_order' => 2,
            'is_active' => true,
        ]);
        $this->links($read, [
            ['Privacy Policy', 'page', 'privacy-policy'],
            ['Terms & Conditions', 'page', 'terms-of-service'],
            ['Banned / Dangerous Goods', 'page', 'banned-items'],
            ['About '.Company::NAME, 'route', 'about'],
        ]);

        $tools = FooterColumn::query()->create([
            'title' => 'Quick Tools',
            'type' => 'links',
            'sort_order' => 3,
            'is_active' => true,
        ]);
        $this->links($tools, [
            ['Track & Trace', 'route', 'tracking.page'],
            ['Get a Quote', 'route', 'quote'],
            ['Schedule Pickup', 'route', 'pickup'],
        ]);

        FooterColumn::query()->create([
            'title' => 'Contact Info',
            'type' => 'contact',
            'sort_order' => 4,
            'is_active' => true,
        ]);
    }

    /**
     * @param  list<array{0: string, 1: string, 2: string}>  $rows
     */
    private function links(FooterColumn $column, array $rows): void
    {
        foreach ($rows as $i => [$label, $type, $value]) {
            FooterLink::query()->create([
                'footer_column_id' => $column->id,
                'label' => $label,
                'link_type' => $type,
                'link_value' => $value,
                'sort_order' => $i,
                'is_active' => true,
            ]);
        }
    }

    private function privacyBody(): string
    {
        return <<<'TXT'
## Information we collect
When you use quote, pickup, tracking or contact forms, we may collect name, email, phone, company details and shipment-related information needed to respond and operate services.

## How we use information
Data is used to process inquiries, fulfil logistics services, improve operations, meet legal obligations and communicate service updates. We do not sell personal data.

## Retention & security
We retain information as required for operations, claims and compliance, and apply reasonable administrative and technical safeguards.

## Contact
Privacy questions: info@xpertlogistics.co · +91 657-2277008 · Jamshedpur, Jharkhand, India.
TXT;
    }

    private function termsBody(): string
    {
        return <<<'TXT'
## Use of services
By booking or using our services — including website tools — you agree to provide accurate shipment details, comply with banned-goods rules, and pay applicable charges.

## Liability
Liability for loss or damage is governed by the applicable contract of carriage, waybill terms and Indian law. Declared value and special cargo require prior agreement.

## Website tools
Tracking and pickup tools are provided for convenience. Operational status may lag real-time events; contact the desk for critical exceptions.

## Contact
Questions on terms: info@xpertlogistics.co · +91 657-2277008.
TXT;
    }

    private function bannedBody(): string
    {
        return <<<'TXT'
## Not accepted on standard products
These categories are generally not accepted on standard surface, air or rail products. Dangerous goods and specialty cargo require prior written clearance from operations.

## Examples
- Explosives, fireworks and ammunition
- Compressed gases and aerosols (restricted)
- Flammable liquids and solids without DG paperwork
- Toxic, infectious or radioactive materials
- Currency, bullion and high-value undeclared jewellery
- Live animals (except approved courier programmes)

## Need clearance?
Contact the operations desk before tendering restricted cargo. Undeclared banned goods may be refused, held or returned at the shipper’s cost.
TXT;
    }
}
