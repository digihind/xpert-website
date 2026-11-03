<?php

namespace App\Support;

use App\Models\NewsPost;
use App\Models\Service;
use App\Models\SitePage;
use Illuminate\Support\Carbon;

/**
 * SEO helpers — meta, crawlables, and JSON-LD for public pages.
 */
class Seo
{
    public static function siteName(): string
    {
        return Company::NAME;
    }

    public static function tagline(): string
    {
        return Company::TAGLINE;
    }

    public static function defaultDescription(): string
    {
        return Company::NAME.' — Jamshedpur-based multimodal B2B freight across India. Surface, air, rail, warehousing, ODC & QSS. '.Company::TAGLINE.'.';
    }

    public static function defaultOgImage(): string
    {
        return url('images/brand/og-image.png');
    }

    public static function logoUrl(): string
    {
        return url('images/brand/xpert-icon.png');
    }

    /**
     * Absolute URL for a public path or asset.
     */
    public static function absolute(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return url(ltrim($path, '/'));
    }

    /**
     * @return list<array{loc: string, lastmod?: string, changefreq?: string, priority?: string}>
     */
    public static function sitemapUrls(): array
    {
        $urls = [];

        $static = [
            ['route' => 'home', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['route' => 'about', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['route' => 'about.technology', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['route' => 'about.management', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['route' => 'about.clientele', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['route' => 'services.index', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['route' => 'coverage', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['route' => 'blog', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['route' => 'career', 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['route' => 'franchise', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['route' => 'fleet.page', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['route' => 'contact', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['route' => 'quote', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['route' => 'pickup', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['route' => 'tracking.page', 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['route' => 'banned-items', 'priority' => '0.4', 'changefreq' => 'yearly'],
            ['route' => 'privacy', 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['route' => 'terms', 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        foreach ($static as $item) {
            $urls[] = [
                'loc' => route($item['route']),
                'changefreq' => $item['changefreq'],
                'priority' => $item['priority'],
                'lastmod' => now()->toAtomString(),
            ];
        }

        Service::query()
            ->where('is_published', true)
            ->where('slug', '!=', 'multimodal')
            ->orderBy('sort_order')
            ->get(['slug', 'updated_at'])
            ->each(function (Service $service) use (&$urls): void {
                $urls[] = [
                    'loc' => route('services.show', $service->slug),
                    'lastmod' => optional($service->updated_at)->toAtomString() ?? now()->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                ];
            });

        NewsPost::query()
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->get(['slug', 'updated_at', 'published_at'])
            ->each(function (NewsPost $post) use (&$urls): void {
                $urls[] = [
                    'loc' => route('blog.show', $post->slug),
                    'lastmod' => optional($post->updated_at ?? $post->published_at)->toAtomString() ?? now()->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.6',
                ];
            });

        SitePage::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get(['slug', 'updated_at'])
            ->each(function (SitePage $page) use (&$urls): void {
                $urls[] = [
                    'loc' => route('pages.show', $page->slug),
                    'lastmod' => optional($page->updated_at)->toAtomString() ?? now()->toAtomString(),
                    'changefreq' => 'yearly',
                    'priority' => '0.4',
                ];
            });

        return $urls;
    }

    /**
     * @return array<string, mixed>
     */
    public static function organizationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => url('/').'#organization',
            'name' => Company::NAME,
            'legalName' => Company::NAME,
            'url' => url('/'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => self::logoUrl(),
                'width' => 512,
                'height' => 512,
            ],
            'image' => self::defaultOgImage(),
            'slogan' => Company::TAGLINE,
            'email' => Company::EMAIL_INFO,
            'telephone' => Company::PHONE,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => Company::HQ_ADDRESS,
                'addressLocality' => 'Jamshedpur',
                'addressRegion' => 'Jharkhand',
                'postalCode' => '831016',
                'addressCountry' => 'IN',
            ],
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'telephone' => Company::PHONE,
                    'contactType' => 'customer service',
                    'email' => Company::EMAIL_INFO,
                    'areaServed' => 'IN',
                    'availableLanguage' => ['English', 'Hindi'],
                ],
            ],
            'sameAs' => array_values(array_filter(
                collect(FooterCms::content()['socials'] ?? [])
                    ->pluck('url')
                    ->all()
            )),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function websiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => url('/').'#website',
            'name' => Company::NAME,
            'url' => url('/'),
            'description' => self::defaultDescription(),
            'publisher' => ['@id' => url('/').'#organization'],
            'inLanguage' => 'en-IN',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => route('tracking.page').'?awb={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function localBusinessSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => url('/').'#localbusiness',
            'name' => Company::NAME,
            'image' => self::logoUrl(),
            'url' => url('/'),
            'telephone' => Company::PHONE,
            'email' => Company::EMAIL_INFO,
            'priceRange' => '$$',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => Company::HQ_ADDRESS,
                'addressLocality' => 'Jamshedpur',
                'addressRegion' => 'Jharkhand',
                'postalCode' => '831016',
                'addressCountry' => 'IN',
            ],
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'India',
            ],
            'parentOrganization' => ['@id' => url('/').'#organization'],
        ];
    }

    /**
     * @param  list<array{name: string, url?: string|null}>  $crumbs
     * @return array<string, mixed>
     */
    public static function breadcrumbSchema(array $crumbs): array
    {
        $items = [];
        foreach (array_values($crumbs) as $i => $crumb) {
            $entry = [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $crumb['name'],
            ];
            if (! empty($crumb['url'])) {
                $entry['item'] = $crumb['url'];
            }
            $items[] = $entry;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }

    /**
     * @param  array{title: string, excerpt?: string|null, slug: string, date?: string|null, cover?: string|null, body?: string|null}  $post
     * @return array<string, mixed>
     */
    public static function articleSchema(array $post): array
    {
        $published = null;
        if (! empty($post['date'])) {
            try {
                $published = Carbon::parse($post['date'])->toAtomString();
            } catch (\Throwable) {
                $published = null;
            }
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $post['title'],
            'description' => $post['excerpt'] ?? '',
            'image' => self::absolute($post['cover'] ?? null) ?? self::defaultOgImage(),
            'datePublished' => $published,
            'dateModified' => $published,
            'author' => [
                '@type' => 'Organization',
                'name' => Company::NAME,
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => Company::NAME,
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => self::logoUrl(),
                ],
            ],
            'mainEntityOfPage' => route('blog.show', $post['slug']),
        ];
    }

    /**
     * @param  object|array{title?: string, excerpt?: string|null, lead?: string|null, slug: string, image_path?: string|null}  $service
     * @return array<string, mixed>
     */
    public static function serviceSchema(object|array $service): array
    {
        $data = is_array($service) ? $service : (array) $service;

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $data['title'] ?? 'Logistics service',
            'description' => $data['excerpt'] ?? $data['lead'] ?? '',
            'provider' => ['@id' => url('/').'#organization'],
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'India',
            ],
            'url' => route('services.show', $data['slug']),
            'image' => self::absolute($data['image_path'] ?? $data['image'] ?? null) ?? self::defaultOgImage(),
        ];
    }
}
