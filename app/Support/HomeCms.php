<?php

namespace App\Support;

use App\Models\CmsSetting;

/**
 * Home page CMS defaults + resolved content for the public homepage.
 */
class HomeCms
{
    /**
     * Flat field defaults for admin form + storage keys.
     *
     * @return array<string, string>
     */
    public static function fieldDefaults(): array
    {
        return [
            'hero_eyebrow' => 'Jamshedpur · Multimodal · India',
            'hero_title' => 'We Run With Quality Across India',
            'hero_subtitle' => 'Enterprise surface, air, rail, warehousing and QSS — planned from Jamshedpur for OEM and industrial docks across India.',
            'hero_cta_locate' => 'Locate Us',
            'hero_cta_pickup' => 'Book a Pickup',
            'hero_cta_quote' => 'Get Quote',

            'partners_heading' => 'Trusted partners',
            'partners_subheading' => 'OEMs, tier-1s and industrial shippers on Xpert lanes',

            'home_about_label' => 'About Us',
            'home_about_title' => 'Welcome to Xpert Logistics',
            'home_about_subtitle' => 'Plant clocks, not brochure promises',
            'home_about_lead' => 'From Jamshedpur, Xpert plans air, rail, surface and warehouse moves around OEM and industrial docks — so the part arrives when the line needs it, not when a generic SLA says it might.',
            'home_about_cta' => 'Read More',
            'home_about_modes_json' => json_encode(self::defaultAboutModesEditable(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),

            'multimodal_label' => 'Air / Rail / Surface / Warehouse / ODC / International',
            'multimodal_title' => 'The Multimodal Service',
            'multimodal_lead' => 'An end-to-end logistics service provider offering effective solutions to freight complexities — air, land, rail and warehouse services across our national network.',
            'multimodal_link' => 'Read More →',
            'multimodal_cards_json' => json_encode(self::defaultMultimodalCards(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),

            'challenge_label' => 'Challenge to Solution',
            'challenge_title' => 'We turn logistics friction into flow',
            'challenge_lead' => 'Common shipping pain points on one side — Xpert’s disciplined SFPM response on the other.',
            'challenge_pain_label' => 'Are you suffering from these?',
            'challenge_bridge' => 'Xpert has the solution',
            'challenge_solution_label' => 'Xpert Logistics has the solution',
            'challenge_pains_json' => json_encode(self::defaultPains(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            'challenge_solutions_json' => json_encode(self::defaultSolutions(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),

            'why_title' => 'Why Choose Us',
            'why_subtitle' => 'Service Failures per Million (SFPM)',
            'why_lead' => "Partnering with a Jamshedpur-rooted desk that owns your freight end-to-end\nSFPM treated as daily work — from pickup through consignee POD\nNot a quality poster on the wall — a live operating habit\nPAN India network coverage",
            'why_cards_json' => json_encode(self::defaultWhyCards(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),

            'stat_shipments' => '300514',
            'stat_shipments_label' => 'No. of Shipments',
            'stat_clients' => '1750',
            'stat_clients_label' => 'Happy Clients',
            'stat_years' => '12',
            'stat_years_label' => 'Years of Experience',
            'stat_awards' => '20',
            'stat_awards_label' => 'Times Award Winning',
        ];
    }

    /**
     * Structured content for the public home view.
     *
     * @return array<string, mixed>
     */
    public static function content(): array
    {
        $stored = CmsSetting::groupValues('home');
        $d = self::fieldDefaults();
        $v = static fn (string $key) => $stored[$key] ?? $d[$key];

        $modesEditable = self::decodeList($stored['home_about_modes_json'] ?? null, self::defaultAboutModesEditable());
        $modes = self::mergeAboutModes($modesEditable);

        $whyBlocks = \App\Models\CmsBlock::forSection('home', 'why_cards');
        $painBlocks = \App\Models\CmsBlock::forSection('home', 'challenge_pains');
        $solBlocks = \App\Models\CmsBlock::forSection('home', 'challenge_solutions');
        $statBlocks = \App\Models\CmsBlock::forSection('home', 'stats');

        $whyCards = $whyBlocks->isNotEmpty()
            ? $whyBlocks->map(fn ($b) => ['icon' => $b->icon, 'title' => $b->title, 'copy' => $b->body])->all()
            : self::defaultWhyCards();

        $pains = $painBlocks->isNotEmpty()
            ? $painBlocks->pluck('title')->filter()->values()->all()
            : self::defaultPains();

        $solutions = $solBlocks->isNotEmpty()
            ? $solBlocks->pluck('title')->filter()->values()->all()
            : self::defaultSolutions();

        $stats = $statBlocks->isNotEmpty()
            ? [
                'shipments' => (int) ($statBlocks[0]->metric ?? 300514),
                'shipments_label' => $statBlocks[0]->title ?? 'No. of Shipments',
                'clients' => (int) ($statBlocks[1]->metric ?? 1750),
                'clients_label' => $statBlocks[1]->title ?? 'Happy Clients',
                'years' => (int) ($statBlocks[2]->metric ?? 12),
                'years_label' => $statBlocks[2]->title ?? 'Years of Experience',
                'awards' => (int) ($statBlocks[3]->metric ?? 20),
                'awards_label' => $statBlocks[3]->title ?? 'Times Award Winning',
            ]
            : [
                'shipments' => (int) $v('stat_shipments'),
                'shipments_label' => $v('stat_shipments_label'),
                'clients' => (int) $v('stat_clients'),
                'clients_label' => $v('stat_clients_label'),
                'years' => (int) $v('stat_years'),
                'years_label' => $v('stat_years_label'),
                'awards' => (int) $v('stat_awards'),
                'awards_label' => $v('stat_awards_label'),
            ];

        $serviceCards = \App\Models\Service::query()
            ->where('is_published', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($s) {
                $img = $s->image_path ?: 'service-multimodal.png';
                $img = str_replace(['images/graphics/', 'images/'], '', $img);

                return [
                    'slug' => $s->slug,
                    'title' => $s->title,
                    'sub' => $s->subtitle ?: ($s->excerpt ?? ''),
                    'icon' => $s->icon ?: 'fa-truck',
                    'img' => $img,
                ];
            })
            ->all();

        if ($serviceCards === []) {
            $serviceCards = self::decodeList($stored['multimodal_cards_json'] ?? null, self::defaultMultimodalCards());
        }

        return [
            'hero' => [
                'eyebrow' => $v('hero_eyebrow'),
                'title' => $v('hero_title'),
                'subtitle' => $v('hero_subtitle'),
                'cta_locate' => $v('hero_cta_locate'),
                'cta_pickup' => $v('hero_cta_pickup'),
                'cta_quote' => $v('hero_cta_quote'),
            ],
            'partners' => [
                'heading' => $v('partners_heading'),
                'subheading' => $v('partners_subheading'),
            ],
            'about' => [
                'label' => $v('home_about_label'),
                'title' => $v('home_about_title'),
                'subtitle' => $v('home_about_subtitle'),
                'lead' => $v('home_about_lead'),
                'cta' => $v('home_about_cta'),
                'modes' => $modes,
            ],
            'multimodal' => [
                'label' => $v('multimodal_label'),
                'title' => $v('multimodal_title'),
                'lead' => $v('multimodal_lead'),
                'link' => $v('multimodal_link'),
                'cards' => $serviceCards,
            ],
            'challenge' => [
                'label' => $v('challenge_label'),
                'title' => $v('challenge_title'),
                'lead' => $v('challenge_lead'),
                'pain_label' => $v('challenge_pain_label'),
                'bridge' => $v('challenge_bridge'),
                'solution_label' => $v('challenge_solution_label'),
                'pains' => $pains,
                'solutions' => $solutions,
            ],
            'why' => [
                'title' => $v('why_title'),
                'subtitle' => $v('why_subtitle'),
                'lead' => $v('why_lead'),
                'points' => self::parseWhyPoints($v('why_lead')),
                'cards' => $whyCards,
            ],
            'stats' => $stats,
            'hero_title' => $v('hero_title'),
            'hero_subtitle' => $v('hero_subtitle'),
            'partners_heading' => $v('partners_heading'),
            'partners_subheading' => $v('partners_subheading'),
        ];
    }

    /**
     * Editable mode copy only (geometry stays in code).
     *
     * @return list<array<string, mixed>>
     */
    public static function defaultAboutModesEditable(): array
    {
        return [
            [
                'key' => 'Air',
                'icon' => 'fa-plane',
                'line' => 'Priority air corridors for critical spares & high-value freight.',
                'chipA' => ['value' => '12h', 'label' => 'Critical Air TAT'],
                'chipB' => ['title' => 'Air Desk', 'value' => 'Metro gateways'],
                'chipC' => 'Flight lane live · DEL · BOM · MAA',
            ],
            [
                'key' => 'Rail',
                'icon' => 'fa-train',
                'line' => 'Reliable rail lanes linking plants, ports and inland hubs.',
                'chipA' => ['value' => 'FTL', 'label' => 'Rail Corridors'],
                'chipB' => ['title' => 'Rail Desk', 'value' => 'Plant ↔ Port'],
                'chipC' => 'Rail lane live · JSR · NGP · CNB',
            ],
            [
                'key' => 'Surface',
                'icon' => 'fa-truck',
                'line' => 'Pan-India surface network with disciplined TAT & POD.',
                'chipA' => ['value' => '<50', 'label' => 'SFPM Quality'],
                'chipB' => ['title' => 'Network', 'value' => 'Pan-India Hubs'],
                'chipC' => 'Surface lane live · Pan-India',
            ],
            [
                'key' => 'Warehouse',
                'icon' => 'fa-warehouse',
                'line' => 'Hub warehousing & ODC handling near your demand centres.',
                'chipA' => ['value' => '24×7', 'label' => 'Hub Ops'],
                'chipB' => ['title' => 'Storage', 'value' => 'Bonded & ODC'],
                'chipC' => 'WMS live · Inbound · Putaway · Dispatch',
            ],
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $editable
     * @return list<array<string, mixed>>
     */
    public static function mergeAboutModes(array $editable): array
    {
        $geometry = self::aboutModeGeometry();
        $merged = [];

        foreach ($geometry as $i => $geo) {
            $edit = $editable[$i] ?? self::defaultAboutModesEditable()[$i] ?? [];
            $merged[] = array_merge($geo, [
                'key' => $edit['key'] ?? $geo['key'],
                'icon' => $edit['icon'] ?? $geo['icon'],
                'line' => $edit['line'] ?? '',
                'chipA' => $edit['chipA'] ?? ['value' => '', 'label' => ''],
                'chipB' => $edit['chipB'] ?? ['title' => '', 'value' => ''],
                'chipC' => $edit['chipC'] ?? '',
                'bg' => asset('images/graphics/about-modes/'.$geo['bg_file']),
            ]);
        }

        return $merged;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function aboutModeGeometry(): array
    {
        return [
            [
                'key' => 'Air',
                'icon' => 'fa-plane',
                'bg_file' => 'air.png',
                'hubs' => [
                    ['x' => 48, 'y' => 168, 'label' => 'Origin'],
                    ['x' => 210, 'y' => 78, 'label' => 'Hub'],
                    ['x' => 360, 'y' => 128, 'label' => 'Gateway'],
                    ['x' => 490, 'y' => 52, 'label' => 'Consignee'],
                ],
                'path' => 'M48 168 C 110 150, 150 90, 210 78 S 300 150, 360 128 S 440 70, 490 52',
            ],
            [
                'key' => 'Rail',
                'icon' => 'fa-train',
                'bg_file' => 'rail.png',
                'hubs' => [
                    ['x' => 40, 'y' => 150, 'label' => 'Plant'],
                    ['x' => 180, 'y' => 100, 'label' => 'ICD'],
                    ['x' => 330, 'y' => 150, 'label' => 'Yard'],
                    ['x' => 490, 'y' => 70, 'label' => 'Port'],
                ],
                'path' => 'M40 150 L 120 150 L 180 100 L 250 100 L 330 150 L 400 150 L 490 70',
            ],
            [
                'key' => 'Surface',
                'icon' => 'fa-truck',
                'bg_file' => 'surface.png',
                'hubs' => [
                    ['x' => 55, 'y' => 170, 'label' => 'Pickup'],
                    ['x' => 190, 'y' => 90, 'label' => 'Hub'],
                    ['x' => 310, 'y' => 150, 'label' => 'Relay'],
                    ['x' => 480, 'y' => 60, 'label' => 'Delivery'],
                ],
                'path' => 'M55 170 C 100 120, 140 90, 190 90 S 270 170, 310 150 S 400 60, 480 60',
            ],
            [
                'key' => 'Warehouse',
                'icon' => 'fa-warehouse',
                'bg_file' => 'warehouse.png',
                'hubs' => [
                    ['x' => 70, 'y' => 160, 'label' => 'Inbound'],
                    ['x' => 200, 'y' => 80, 'label' => 'Putaway'],
                    ['x' => 340, 'y' => 140, 'label' => 'Pick'],
                    ['x' => 480, 'y' => 70, 'label' => 'Dispatch'],
                ],
                'path' => 'M70 160 L 140 160 L 200 80 L 270 80 L 340 140 L 410 140 L 480 70',
            ],
        ];
    }

    /**
     * @return list<array{slug: string, title: string, sub: string, icon: string, img: string}>
     */
    public static function defaultMultimodalCards(): array
    {
        return [
            ['slug' => 'surface-freight', 'title' => 'Surface Freight', 'sub' => 'FTL & LTL pan-India', 'icon' => 'fa-truck', 'img' => 'service-surface.png'],
            ['slug' => 'express-cargo-qss', 'title' => 'QSS Express Cargo', 'sub' => 'Time-definite express', 'icon' => 'fa-bolt', 'img' => 'service-qss.png'],
            ['slug' => 'multimodal', 'title' => 'Multimodal Air / Rail', 'sub' => 'Hybrid network lanes', 'icon' => 'fa-plane', 'img' => 'service-multimodal.png'],
            ['slug' => 'warehousing', 'title' => 'Warehousing', 'sub' => 'Storage & distribution', 'icon' => 'fa-warehouse', 'img' => 'service-warehouse.png'],
            ['slug' => 'odc-cargo', 'title' => 'Over Dimensional Cargo', 'sub' => 'Project & ODC moves', 'icon' => 'fa-truck-ramp-box', 'img' => 'service-odc.png'],
            ['slug' => 'air-freight', 'title' => 'Air Freight', 'sub' => 'Priority air cargo', 'icon' => 'fa-plane-departure', 'img' => 'service-air.png'],
            ['slug' => 'rail-freight', 'title' => 'Rail Freight', 'sub' => 'Rail corridor capacity', 'icon' => 'fa-train', 'img' => 'service-rail.png'],
            ['slug' => 'international', 'title' => 'International', 'sub' => 'Air & ocean forwarding', 'icon' => 'fa-globe', 'img' => 'service-international.png'],
        ];
    }

    /**
     * @return list<string>
     */
    public static function defaultPains(): array
    {
        return [
            'Unpredictable transit times & missed TATs',
            'Poor visibility after pickup',
            'Fragmented multimodal coordination',
            'Weak POD discipline for plant audits',
            'High service failures on critical lanes',
        ];
    }

    /**
     * @return list<string>
     */
    public static function defaultSolutions(): array
    {
        return [
            'Lane plans matched to plant windows and cube',
            'Desks that speak OEM, tier-1 and GRN language',
            'Air–rail–road hybrids quoted before the crisis',
            'GPS, e-lock and digital POD on critical moves',
            'QSS backup when a stock-out will stop the line',
            'One owner from booking through Jamshedpur control',
        ];
    }

    /**
     * @return list<array{icon: string, title: string, copy: string}>
     */
    public static function defaultWhyCards(): array
    {
        return [
            [
                'icon' => 'https://cdn.lordicon.com/msoeawqm.json',
                'title' => 'Visibility',
                'copy' => 'AWB milestones, SMS/email alerts and digital POD your plant and finance teams can both use.',
            ],
            [
                'icon' => 'https://cdn.lordicon.com/bhfjfgqz.json',
                'title' => 'Desk ownership',
                'copy' => 'Ops people who know OEM dock language, GRN pressure and what a missed window costs.',
            ],
            [
                'icon' => 'https://cdn.lordicon.com/kbtmbyzy.json',
                'title' => 'Network reach',
                'copy' => 'East India strength with regional desks across auto and industrial corridors.',
            ],
            [
                'icon' => 'https://cdn.lordicon.com/slduhdil.json',
                'title' => 'Mode mix',
                'copy' => 'Surface, air, rail, warehouse and QSS planned together so you are not stitching vendors alone.',
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function decodeList(mixed $raw, array $fallback): array
    {
        if (is_array($raw) && $raw !== []) {
            return $raw;
        }
        if (! is_string($raw) || trim($raw) === '') {
            return $fallback;
        }
        $decoded = json_decode($raw, true);

        return is_array($decoded) && $decoded !== [] ? $decoded : $fallback;
    }

    /**
     * @return list<string>
     */
    private static function decodeStringList(mixed $raw, array $fallback): array
    {
        $list = self::decodeList($raw, $fallback);

        return array_values(array_map(static fn ($item) => is_string($item) ? $item : (string) ($item['text'] ?? $item['title'] ?? ''), $list));
    }

    /**
     * Why Choose Us lead → key pointers.
     * Prefer one item per line from the CMS textarea; fall back to splitting
     * a legacy single paragraph so older saved copy still becomes a list.
     *
     * @return list<string>
     */
    public static function parseWhyPoints(string $lead): array
    {
        $lead = trim($lead);
        if ($lead === '') {
            return [];
        }

        $lines = preg_split('/\R+/', $lead) ?: [];
        $points = array_values(array_filter(array_map(
            static fn ($line) => trim(preg_replace('/^[\-\*\•\d\.\)\s]+/u', '', (string) $line) ?? ''),
            $lines
        ), static fn ($line) => $line !== ''));

        // Legacy single paragraph → break into readable pointers.
        if (count($points) === 1 && mb_strlen($points[0]) > 110) {
            $chunk = $points[0];
            $parts = preg_split('/\s*[—–]\s*|\.\s+(?=[A-Z])/', $chunk) ?: [];
            $parts = array_values(array_filter(array_map('trim', $parts), static fn ($p) => $p !== ''));
            if (count($parts) >= 2) {
                $points = array_map(static function (string $p): string {
                    return rtrim($p, " \t\n\r\0\x0B.");
                }, $parts);
            }
        }

        return $points;
    }
}
