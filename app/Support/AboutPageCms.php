<?php

namespace App\Support;

use App\Models\CmsBlock;
use App\Models\CmsSetting;

/**
 * About company page — full CMS defaults + resolved content.
 */
class AboutPageCms
{
    /**
     * @return array<string, string>
     */
    public static function fieldDefaults(): array
    {
        return [
            'about_title' => 'About Xpert Logistics',
            'about_eyebrow' => 'Company',
            'about_lead' => 'We Run With Quality — multimodal freight for enterprise shippers across India.',
            'about_image' => 'about-operations.png',

            'about_intro_label' => 'The company',
            'about_intro_title' => 'Built for shippers who need certainty',
            'about_intro_p1' => 'Xpert Logistics is a Jamshedpur-rooted multimodal partner for OEMs, tier-1s and industrial shippers. Surface, air, rail, warehousing and QSS share one rhythm: clear owners, live milestones and dock-honest TATs.',
            'about_intro_p2' => 'Our quality bar is <50 SFPM — we treat service failures as desk work to prevent, not slogans to print. The promise on every lane remains simple: We Run With Quality.',

            'about_purpose_label' => 'Purpose',
            'about_purpose_title' => 'What drives every lane we run',
            'about_purpose_lead' => 'Mission, vision, values and clarity — the same language our desks use when a plant window is on the line.',

            'about_mission_title' => 'Mission',
            'about_mission_body' => 'Move enterprise freight with dock-honest TATs, live milestones and a quality bar of under 50 service failures per million — so every consignment keeps the plant promise.',
            'about_vision_title' => 'Vision',
            'about_vision_body' => 'Be India’s most trusted East-rooted multimodal partner for plant-critical freight — where OEMs, tier-1s and industrial shippers choose certainty over chance.',
            'about_values_title' => 'Values',
            'about_values_body' => 'Ownership on every lane. Honest ETAs. Quality as daily desk work, not a poster. Respect for every consignment — because someone is waiting on the other end.',
            'about_clarity_title' => 'Clarity',
            'about_clarity_body' => 'Clear owners, clear status language and transparent milestones — so plant, finance and logistics teams read the same story from booking to POD.',

            'about_cap_label' => 'Capabilities',
            'about_cap_title' => 'Multimodal by design',
            'about_cap_lead' => 'One operating rhythm across air, rail, surface and warehousing — pick a mode to see how we move your freight.',

            'about_stats_label' => 'Network',
            'about_stats_title' => 'Scale that backs every SLA',

            'about_journey_label' => 'Journey',
            'about_journey_title' => 'Milestones that shaped the network',

            'about_cta_title' => 'Talk with a shipping specialist',
            'about_cta_body' => 'We’ll design lanes around your SLA — not the other way around.',
            'about_cta_label' => 'Request a consultation',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function content(): array
    {
        $stored = CmsSetting::groupValues('about');
        $d = self::fieldDefaults();
        $v = static fn (string $key) => $stored[$key] ?? $d[$key];

        $modeBlocks = CmsBlock::forSection('about', 'modes');
        $statBlocks = CmsBlock::forSection('about', 'stats');
        $journeyBlocks = CmsBlock::forSection('about', 'journey');

        $modes = $modeBlocks->isNotEmpty()
            ? $modeBlocks->map(fn (CmsBlock $b) => [
                'label' => $b->title,
                'icon' => $b->icon ?: 'fa-truck',
                'image' => $b->image_path ?: 'about-modes/surface.png',
                'line' => $b->body ?: '',
            ])->all()
            : self::defaultModes();

        $stats = $statBlocks->isNotEmpty()
            ? $statBlocks->map(fn (CmsBlock $b) => [
                'num' => $b->metric ?: '',
                'label' => $b->title ?: '',
            ])->all()
            : self::defaultStats();

        $journey = $journeyBlocks->isNotEmpty()
            ? $journeyBlocks->map(fn (CmsBlock $b) => [
                'year' => (int) ($b->year ?: 0),
                'items' => $b->lines->pluck('body')->filter()->values()->all(),
            ])->all()
            : SiteContent::keyFacts();

        return [
            'title' => $v('about_title'),
            'eyebrow' => $v('about_eyebrow'),
            'lead' => $v('about_lead'),
            'image' => $v('about_image'),
            'intro_label' => $v('about_intro_label'),
            'intro_title' => $v('about_intro_title'),
            'intro_p1' => $v('about_intro_p1'),
            'intro_p2' => $v('about_intro_p2'),
            'purpose_label' => $v('about_purpose_label'),
            'purpose_title' => $v('about_purpose_title'),
            'purpose_lead' => $v('about_purpose_lead'),
            'pillars' => [
                [
                    'key' => 'mission',
                    'title' => $v('about_mission_title'),
                    'body' => $v('about_mission_body'),
                    'icon' => 'fa-bullseye',
                    'tone' => 'dark',
                ],
                [
                    'key' => 'vision',
                    'title' => $v('about_vision_title'),
                    'body' => $v('about_vision_body'),
                    'icon' => 'fa-eye',
                    'tone' => 'light',
                ],
                [
                    'key' => 'values',
                    'title' => $v('about_values_title'),
                    'body' => $v('about_values_body'),
                    'icon' => 'fa-handshake',
                    'tone' => 'light',
                ],
                [
                    'key' => 'clarity',
                    'title' => $v('about_clarity_title'),
                    'body' => $v('about_clarity_body'),
                    'icon' => 'fa-compass',
                    'tone' => 'accent',
                ],
            ],
            'cap_label' => $v('about_cap_label'),
            'cap_title' => $v('about_cap_title'),
            'cap_lead' => $v('about_cap_lead'),
            'modes' => $modes,
            'stats_label' => $v('about_stats_label'),
            'stats_title' => $v('about_stats_title'),
            'stats' => $stats,
            'journey_label' => $v('about_journey_label'),
            'journey_title' => $v('about_journey_title'),
            'journey' => $journey,
            'cta_title' => $v('about_cta_title'),
            'cta_body' => $v('about_cta_body'),
            'cta_label' => $v('about_cta_label'),
        ];
    }

    /**
     * @return list<array{label: string, icon: string, image: string, line: string}>
     */
    public static function defaultModes(): array
    {
        return [
            ['label' => 'Air', 'icon' => 'fa-plane', 'image' => 'about-modes/air.png', 'line' => 'Priority air for critical spares and high-value freight.'],
            ['label' => 'Rail', 'icon' => 'fa-train', 'image' => 'about-modes/rail.png', 'line' => 'Long-haul rail with predictable bulk capacity.'],
            ['label' => 'Surface', 'icon' => 'fa-truck', 'image' => 'about-modes/surface.png', 'line' => 'FTL, PTL and QSS express across India.'],
            ['label' => 'Warehouse', 'icon' => 'fa-warehouse', 'image' => 'about-modes/warehouse.png', 'line' => 'Storage, cross-dock and fulfilment capacity.'],
        ];
    }

    /**
     * @return list<array{num: string, label: string}>
     */
    public static function defaultStats(): array
    {
        return [
            ['num' => '15,000+', 'label' => 'Pincodes covered'],
            ['num' => '450K', 'label' => 'Sq. ft warehousing'],
            ['num' => '1,950+', 'label' => 'Corporate accounts'],
            ['num' => '24×7', 'label' => 'Operations desk'],
        ];
    }
}
