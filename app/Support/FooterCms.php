<?php

namespace App\Support;

use App\Models\CmsSetting;
use App\Models\FooterColumn;
use App\Models\SitePage;

class FooterCms
{
    /**
     * @return array<string, mixed>
     */
    public static function content(): array
    {
        $stored = CmsSetting::groupValues('footer');
        $d = self::defaults();
        $v = static fn (string $key) => $stored[$key] ?? $d[$key];

        $columns = FooterColumn::query()
            ->where('is_active', true)
            ->with(['activeLinks'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (FooterColumn $col) => [
                'title' => $col->title,
                'type' => $col->type,
                'links' => $col->activeLinks->map(fn ($link) => [
                    'label' => $link->label,
                    'href' => $link->href(),
                    'new_tab' => $link->open_in_new_tab,
                ])->all(),
            ])
            ->all();

        if ($columns === []) {
            $columns = self::fallbackColumns();
        }

        $socials = [];
        foreach (['facebook', 'twitter', 'linkedin', 'instagram', 'youtube'] as $network) {
            // Prefer DB value only — never fall back to a default URL
            $url = self::normalizeSocialUrl($stored['social_'.$network] ?? null);
            if ($url === null) {
                continue;
            }
            $socials[] = [
                'network' => $network,
                'url' => $url,
                'icon' => $network === 'twitter' ? 'x-twitter' : $network,
            ];
        }

        return [
            'heading' => $v('footer_heading'),
            'subheading' => $v('footer_subheading'),
            'copyright' => $v('footer_copyright'),
            'tagline' => $v('footer_tagline'),
            'socials' => $socials,
            'columns' => $columns,
            'contact' => [
                'label' => $v('footer_contact_label'),
                'hq_label' => $v('footer_contact_hq_label'),
                'address' => $v('footer_contact_address'),
                'phone' => $v('footer_contact_phone'),
                'email_info' => $v('footer_contact_email_info'),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'footer_heading' => 'Stay Connected With Us',
            'footer_subheading' => 'Enterprise logistics desk · '.Company::HQ_CITY,
            'footer_copyright' => '© '.date('Y').' '.Company::NAME.'. All rights reserved.',
            'footer_tagline' => Company::TAGLINE,
            'footer_contact_label' => 'Contact Info',
            'footer_contact_hq_label' => Company::HQ_LABEL,
            'footer_contact_address' => Company::HQ_ADDRESS,
            'footer_contact_phone' => Company::PHONE,
            'footer_contact_email_info' => Company::EMAIL_INFO,
            'social_facebook' => '',
            'social_twitter' => '',
            'social_linkedin' => '',
            'social_instagram' => '',
            'social_youtube' => '',
        ];
    }

    /**
     * Only real profile URLs count — blank / # / junk stays hidden on the site.
     */
    public static function normalizeSocialUrl(mixed $raw): ?string
    {
        if (! is_string($raw)) {
            return null;
        }

        $url = trim($raw);
        if ($url === '' || $url === '#' || strcasecmp($url, 'null') === 0) {
            return null;
        }

        if (! preg_match('#^https?://#i', $url)) {
            $url = 'https://'.$url;
        }

        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $host = parse_url($url, PHP_URL_HOST);
        if (! is_string($host) || $host === '') {
            return null;
        }

        return $url;
    }

    /**
     * Common named routes for admin link picker.
     *
     * @return array<string, string>
     */
    public static function routeOptions(): array
    {
        return [
            'home' => 'Home',
            'about' => 'About',
            'about.technology' => 'Technology',
            'about.management' => 'Management',
            'about.clientele' => 'Clientele',
            'services.index' => 'Services',
            'coverage' => 'Our Network / Coverage',
            'blog' => 'Blog',
            'career' => 'Careers',
            'franchise' => 'Franchise',
            'contact' => 'Contact',
            'quote' => 'Get a Quote',
            'pickup' => 'Schedule Pickup',
            'tracking.page' => 'Track & Trace',
            'privacy' => 'Privacy Policy (legacy URL)',
            'terms' => 'Terms (legacy URL)',
            'banned-items' => 'Banned Items',
        ];
    }

    /**
     * @return list<array{slug: string, title: string}>
     */
    public static function pageOptions(): array
    {
        return SitePage::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get(['slug', 'title'])
            ->map(fn (SitePage $p) => ['slug' => $p->slug, 'title' => $p->title])
            ->all();
    }

    /**
     * @return list<array{title: string, type: string, links: list<array{label: string, href: string, new_tab: bool}>}>
     */
    private static function fallbackColumns(): array
    {
        return [
            [
                'title' => 'Locate Us',
                'type' => 'links',
                'links' => [
                    ['label' => 'Track Shipments', 'href' => route('tracking.page'), 'new_tab' => false],
                    ['label' => 'Our Network', 'href' => route('coverage'), 'new_tab' => false],
                    ['label' => 'Contact', 'href' => route('contact'), 'new_tab' => false],
                ],
            ],
            [
                'title' => 'Read',
                'type' => 'links',
                'links' => [
                    ['label' => 'Privacy Policy', 'href' => route('privacy'), 'new_tab' => false],
                    ['label' => 'Terms & Conditions', 'href' => route('terms'), 'new_tab' => false],
                    ['label' => 'Banned / Dangerous Goods', 'href' => route('banned-items'), 'new_tab' => false],
                    ['label' => 'About '.Company::NAME, 'href' => route('about'), 'new_tab' => false],
                ],
            ],
            [
                'title' => 'Quick Tools',
                'type' => 'links',
                'links' => [
                    ['label' => 'Track & Trace', 'href' => route('tracking.page'), 'new_tab' => false],
                    ['label' => 'Get a Quote', 'href' => route('quote'), 'new_tab' => false],
                    ['label' => 'Schedule Pickup', 'href' => route('pickup'), 'new_tab' => false],
                ],
            ],
            [
                'title' => 'Contact Info',
                'type' => 'contact',
                'links' => [],
            ],
        ];
    }
}
