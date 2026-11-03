<?php

namespace App\Support;

/**
 * Catalog of DB-managed list sections (replaces JSON textareas in admin).
 */
class CmsBlockCatalog
{
    /**
     * @return array<string, array{label: string, sections: array<string, array{label: string, fields: list<string>, has_lines?: bool, lines_label?: string}>}>
     */
    public static function groups(): array
    {
        return [
            'home' => [
                'label' => 'Home page lists',
                'sections' => [
                    'why_cards' => [
                        'label' => 'Why Choose Us cards',
                        'fields' => ['title', 'body', 'icon', 'sort_order'],
                    ],
                    'challenge_pains' => [
                        'label' => 'Challenge — pains',
                        'fields' => ['title', 'sort_order'],
                    ],
                    'challenge_solutions' => [
                        'label' => 'Challenge — solutions',
                        'fields' => ['title', 'sort_order'],
                    ],
                    'stats' => [
                        'label' => 'Stats bar',
                        'fields' => ['metric', 'title', 'sort_order'],
                    ],
                ],
            ],
            'about' => [
                'label' => 'About page lists',
                'sections' => [
                    'modes' => [
                        'label' => 'Capability modes',
                        'fields' => ['title', 'icon', 'image_path', 'body', 'sort_order'],
                    ],
                    'stats' => [
                        'label' => 'Network stats',
                        'fields' => ['metric', 'title', 'sort_order'],
                    ],
                    'journey' => [
                        'label' => 'Journey milestones',
                        'fields' => ['year', 'sort_order'],
                        'has_lines' => true,
                        'lines_label' => 'Facts (one per line)',
                    ],
                ],
            ],
            'technology' => [
                'label' => 'Technology lists',
                'sections' => [
                    'platforms' => [
                        'label' => 'Platform strip',
                        'fields' => ['title', 'subtitle', 'icon', 'sort_order'],
                    ],
                    'products' => [
                        'label' => 'Product showcases',
                        'fields' => ['subtitle', 'title', 'body', 'image_path', 'frame', 'sort_order'],
                        'has_lines' => true,
                        'lines_label' => 'Bullet points (one per line)',
                    ],
                    'mobile_items' => [
                        'label' => 'Mobile items',
                        'fields' => ['title', 'body', 'icon', 'sort_order'],
                    ],
                    'capabilities' => [
                        'label' => 'Capabilities grid',
                        'fields' => ['title', 'body', 'icon', 'sort_order'],
                    ],
                ],
            ],
            'career' => [
                'label' => 'Careers lists',
                'sections' => [
                    'pillars' => [
                        'label' => 'Why join pillars',
                        'fields' => ['title', 'body', 'icon', 'sort_order'],
                    ],
                ],
            ],
            'franchise' => [
                'label' => 'Franchise lists',
                'sections' => [
                    'benefits' => [
                        'label' => 'Partner benefits',
                        'fields' => ['title', 'body', 'icon', 'sort_order'],
                    ],
                    'steps' => [
                        'label' => 'Path steps',
                        'fields' => ['title', 'body', 'sort_order'],
                    ],
                ],
            ],
        ];
    }

    public static function sectionConfig(string $group, string $section): ?array
    {
        return self::groups()[$group]['sections'][$section] ?? null;
    }

    /**
     * Field labels for forms.
     *
     * @return array<string, string>
     */
    public static function fieldLabels(): array
    {
        return [
            'title' => 'Title',
            'subtitle' => 'Subtitle / eyebrow',
            'body' => 'Body / description',
            'icon' => 'Icon (Font Awesome class, e.g. fa-truck)',
            'image_path' => 'Image',
            'link_url' => 'Link URL',
            'metric' => 'Number / metric',
            'year' => 'Year',
            'frame' => 'Frame (browser / split)',
            'sort_order' => 'Sort order',
        ];
    }
}
