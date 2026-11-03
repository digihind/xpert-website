<?php

namespace App\Support;

use App\Models\CmsSetting;
use App\Models\Service;

/**
 * Maps admin-editable CMS groups and service slugs.
 */
class AdminNav
{
    /**
     * @return array<string, array{label: string, group: string, sections: list<array{id: string, label: string, icon?: string, fields: list<array{key: string, label: string, type: string, rows?: int}>}>}>
     */
    public static function cmsPages(): array
    {
        return [
            'home' => [
                'label' => 'Home page',
                'group' => 'home',
                'sections' => [
                    [
                        'id' => 'hero',
                        'label' => 'Hero',
                        'icon' => 'fa-image',
                        'fields' => [
                            ['key' => 'hero_eyebrow', 'label' => 'Hero eyebrow', 'type' => 'text'],
                            ['key' => 'hero_title', 'label' => 'Hero title', 'type' => 'text'],
                            ['key' => 'hero_subtitle', 'label' => 'Hero subtitle', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'hero_cta_locate', 'label' => 'CTA — Locate Us', 'type' => 'text'],
                            ['key' => 'hero_cta_pickup', 'label' => 'CTA — Book a Pickup', 'type' => 'text'],
                            ['key' => 'hero_cta_quote', 'label' => 'CTA — Get Quote', 'type' => 'text'],
                        ],
                    ],
                    [
                        'id' => 'partners',
                        'label' => 'Partners',
                        'icon' => 'fa-handshake',
                        'fields' => [
                            ['key' => 'partners_heading', 'label' => 'Partners heading', 'type' => 'text'],
                            ['key' => 'partners_subheading', 'label' => 'Partners subheading', 'type' => 'text'],
                        ],
                    ],
                    [
                        'id' => 'about',
                        'label' => 'About band',
                        'icon' => 'fa-building',
                        'fields' => [
                            ['key' => 'home_about_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'home_about_title', 'label' => 'Heading', 'type' => 'text'],
                            ['key' => 'home_about_subtitle', 'label' => 'Subheading', 'type' => 'text'],
                            ['key' => 'home_about_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 4],
                            ['key' => 'home_about_cta', 'label' => 'CTA button text', 'type' => 'text'],
                        ],
                    ],
                    [
                        'id' => 'multimodal',
                        'label' => 'Multimodal',
                        'icon' => 'fa-truck-fast',
                        'fields' => [
                            ['key' => 'multimodal_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'multimodal_title', 'label' => 'Heading', 'type' => 'text'],
                            ['key' => 'multimodal_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'multimodal_link', 'label' => 'Read more link text', 'type' => 'text'],
                        ],
                        'manage' => [
                            ['label' => 'Manage featured services (home cards)', 'route' => 'admin.services.edit', 'params' => ['slug' => 'air-freight']],
                        ],
                    ],
                    [
                        'id' => 'challenge',
                        'label' => 'Challenge → Solution',
                        'icon' => 'fa-arrows-turn-to-dots',
                        'fields' => [
                            ['key' => 'challenge_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'challenge_title', 'label' => 'Heading', 'type' => 'text'],
                            ['key' => 'challenge_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'challenge_pain_label', 'label' => 'Pains row label', 'type' => 'text'],
                            ['key' => 'challenge_bridge', 'label' => 'Bridge badge text', 'type' => 'text'],
                            ['key' => 'challenge_solution_label', 'label' => 'Solutions row label', 'type' => 'text'],
                        ],
                        'manage' => [
                            ['label' => 'Manage pains', 'route' => 'admin.cms.content.blocks', 'params' => ['group' => 'home', 'section' => 'challenge_pains']],
                            ['label' => 'Manage solutions', 'route' => 'admin.cms.content.blocks', 'params' => ['group' => 'home', 'section' => 'challenge_solutions']],
                        ],
                    ],
                    [
                        'id' => 'why',
                        'label' => 'Why Choose Us',
                        'icon' => 'fa-shield-halved',
                        'fields' => [
                            ['key' => 'why_title', 'label' => 'Heading', 'type' => 'text'],
                            ['key' => 'why_subtitle', 'label' => 'Subtitle (SFPM line)', 'type' => 'text'],
                            ['key' => 'why_lead', 'label' => 'Key pointers (one per line)', 'type' => 'textarea', 'rows' => 6],
                        ],
                        'manage' => [
                            ['label' => 'Manage Why Choose Us cards', 'route' => 'admin.cms.content.blocks', 'params' => ['group' => 'home', 'section' => 'why_cards']],
                        ],
                    ],
                    [
                        'id' => 'stats',
                        'label' => 'Stats bar',
                        'icon' => 'fa-chart-simple',
                        'fields' => [],
                        'manage' => [
                            ['label' => 'Manage stats bar numbers', 'route' => 'admin.cms.content.blocks', 'params' => ['group' => 'home', 'section' => 'stats']],
                        ],
                    ],
                ],
            ],
            'about' => [
                'label' => 'About',
                'group' => 'about',
                'sections' => [
                    [
                        'id' => 'hero',
                        'label' => 'Hero',
                        'icon' => 'fa-image',
                        'fields' => [
                            ['key' => 'about_title', 'label' => 'Hero title', 'type' => 'text'],
                            ['key' => 'about_eyebrow', 'label' => 'Hero eyebrow', 'type' => 'text'],
                            ['key' => 'about_lead', 'label' => 'Hero subtitle', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'about_image', 'label' => 'Intro image', 'type' => 'image'],
                        ],
                    ],
                    [
                        'id' => 'intro',
                        'label' => 'Intro',
                        'icon' => 'fa-align-left',
                        'fields' => [
                            ['key' => 'about_intro_label', 'label' => 'Intro section label', 'type' => 'text'],
                            ['key' => 'about_intro_title', 'label' => 'Intro heading', 'type' => 'text'],
                            ['key' => 'about_intro_p1', 'label' => 'Intro paragraph 1', 'type' => 'textarea', 'rows' => 4],
                            ['key' => 'about_intro_p2', 'label' => 'Intro paragraph 2', 'type' => 'textarea', 'rows' => 4],
                        ],
                    ],
                    [
                        'id' => 'purpose',
                        'label' => 'Mission · Vision · Values · Clarity',
                        'icon' => 'fa-compass',
                        'fields' => [
                            ['key' => 'about_purpose_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'about_purpose_title', 'label' => 'Section heading', 'type' => 'text'],
                            ['key' => 'about_purpose_lead', 'label' => 'Section lead', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'about_mission_title', 'label' => 'Mission title', 'type' => 'text'],
                            ['key' => 'about_mission_body', 'label' => 'Mission body', 'type' => 'textarea', 'rows' => 4],
                            ['key' => 'about_vision_title', 'label' => 'Vision title', 'type' => 'text'],
                            ['key' => 'about_vision_body', 'label' => 'Vision body', 'type' => 'textarea', 'rows' => 4],
                            ['key' => 'about_values_title', 'label' => 'Values title', 'type' => 'text'],
                            ['key' => 'about_values_body', 'label' => 'Values body', 'type' => 'textarea', 'rows' => 4],
                            ['key' => 'about_clarity_title', 'label' => 'Clarity title', 'type' => 'text'],
                            ['key' => 'about_clarity_body', 'label' => 'Clarity body', 'type' => 'textarea', 'rows' => 4],
                        ],
                    ],
                    [
                        'id' => 'capabilities',
                        'label' => 'Capabilities',
                        'icon' => 'fa-layer-group',
                        'fields' => [
                            ['key' => 'about_cap_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'about_cap_title', 'label' => 'Heading', 'type' => 'text'],
                            ['key' => 'about_cap_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 3],
                        ],
                        'manage' => [
                            ['label' => 'Manage capability modes', 'route' => 'admin.cms.content.blocks', 'params' => ['group' => 'about', 'section' => 'modes']],
                        ],
                    ],
                    [
                        'id' => 'network',
                        'label' => 'Network',
                        'icon' => 'fa-chart-simple',
                        'fields' => [
                            ['key' => 'about_stats_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'about_stats_title', 'label' => 'Heading', 'type' => 'text'],
                        ],
                        'manage' => [
                            ['label' => 'Manage network stats', 'route' => 'admin.cms.content.blocks', 'params' => ['group' => 'about', 'section' => 'stats']],
                        ],
                    ],
                    [
                        'id' => 'journey',
                        'label' => 'Journey',
                        'icon' => 'fa-route',
                        'fields' => [
                            ['key' => 'about_journey_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'about_journey_title', 'label' => 'Heading', 'type' => 'text'],
                        ],
                        'manage' => [
                            ['label' => 'Manage journey milestones', 'route' => 'admin.cms.content.blocks', 'params' => ['group' => 'about', 'section' => 'journey']],
                        ],
                    ],
                    [
                        'id' => 'cta',
                        'label' => 'CTA',
                        'icon' => 'fa-bullhorn',
                        'fields' => [
                            ['key' => 'about_cta_title', 'label' => 'CTA title', 'type' => 'text'],
                            ['key' => 'about_cta_body', 'label' => 'CTA body', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'about_cta_label', 'label' => 'CTA button text', 'type' => 'text'],
                        ],
                    ],
                ],
            ],
            'technology' => [
                'label' => 'Technology',
                'group' => 'technology',
                'sections' => [
                    [
                        'id' => 'hero',
                        'label' => 'Hero',
                        'icon' => 'fa-image',
                        'fields' => [
                            ['key' => 'technology_title', 'label' => 'Page title', 'type' => 'text'],
                            ['key' => 'technology_hero_suffix', 'label' => '"that moves freight" suffix', 'type' => 'text'],
                            ['key' => 'technology_eyebrow', 'label' => 'Eyebrow', 'type' => 'text'],
                            ['key' => 'technology_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 4],
                            ['key' => 'technology_image', 'label' => 'Hero image', 'type' => 'image'],
                            ['key' => 'technology_overlay_eyebrow', 'label' => 'Overlay eyebrow', 'type' => 'text'],
                            ['key' => 'technology_overlay_text', 'label' => 'Overlay text', 'type' => 'textarea', 'rows' => 3],
                        ],
                    ],
                    [
                        'id' => 'platforms',
                        'label' => 'Platforms',
                        'icon' => 'fa-cubes',
                        'fields' => [],
                        'manage' => [
                            ['label' => 'Manage platforms', 'route' => 'admin.cms.content.blocks', 'params' => ['group' => 'technology', 'section' => 'platforms']],
                        ],
                    ],
                    [
                        'id' => 'products',
                        'label' => 'Products',
                        'icon' => 'fa-desktop',
                        'fields' => [],
                        'manage' => [
                            ['label' => 'Manage product showcases', 'route' => 'admin.cms.content.blocks', 'params' => ['group' => 'technology', 'section' => 'products']],
                        ],
                    ],
                    [
                        'id' => 'mobile',
                        'label' => 'Mobile',
                        'icon' => 'fa-mobile-screen',
                        'fields' => [
                            ['key' => 'technology_mobile_heading', 'label' => 'Heading', 'type' => 'text'],
                            ['key' => 'technology_mobile_body', 'label' => 'Body', 'type' => 'textarea', 'rows' => 3],
                        ],
                        'manage' => [
                            ['label' => 'Manage mobile items', 'route' => 'admin.cms.content.blocks', 'params' => ['group' => 'technology', 'section' => 'mobile_items']],
                        ],
                    ],
                    [
                        'id' => 'capabilities',
                        'label' => 'Capabilities',
                        'icon' => 'fa-layer-group',
                        'fields' => [],
                        'manage' => [
                            ['label' => 'Manage capabilities', 'route' => 'admin.cms.content.blocks', 'params' => ['group' => 'technology', 'section' => 'capabilities']],
                        ],
                    ],
                    [
                        'id' => 'cta',
                        'label' => 'CTA (optional)',
                        'icon' => 'fa-bullhorn',
                        'fields' => [
                            ['key' => 'technology_cta_title', 'label' => 'CTA title', 'type' => 'text'],
                            ['key' => 'technology_cta_body', 'label' => 'CTA body', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'technology_cta_label', 'label' => 'CTA button text', 'type' => 'text'],
                        ],
                    ],
                ],
            ],
            'management' => [
                'label' => 'Our management',
                'group' => 'management',
                'sections' => [
                    [
                        'id' => 'hero',
                        'label' => 'Hero',
                        'icon' => 'fa-image',
                        'fields' => [
                            ['key' => 'management_title', 'label' => 'Page title', 'type' => 'text'],
                            ['key' => 'management_eyebrow', 'label' => 'Eyebrow', 'type' => 'text'],
                            ['key' => 'management_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 4],
                            ['key' => 'management_image', 'label' => 'Hero image', 'type' => 'image'],
                        ],
                    ],
                    [
                        'id' => 'story',
                        'label' => 'Story',
                        'icon' => 'fa-book-open',
                        'fields' => [
                            ['key' => 'management_founded', 'label' => 'Founded year', 'type' => 'text'],
                            ['key' => 'management_founded_label', 'label' => 'Founded label', 'type' => 'text'],
                            ['key' => 'management_story_title', 'label' => 'Story title', 'type' => 'text'],
                            ['key' => 'management_story', 'label' => 'Story body', 'type' => 'textarea', 'rows' => 6],
                        ],
                    ],
                    [
                        'id' => 'directory',
                        'label' => 'Directory',
                        'icon' => 'fa-address-book',
                        'fields' => [
                            ['key' => 'management_dir_eyebrow', 'label' => 'Leadership eyebrow', 'type' => 'text'],
                            ['key' => 'management_dir_title', 'label' => 'Leadership title', 'type' => 'text'],
                            ['key' => 'management_dir_lead', 'label' => 'Leadership lead', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'management_team_eyebrow', 'label' => 'Team eyebrow', 'type' => 'text'],
                            ['key' => 'management_team_title', 'label' => 'Team title', 'type' => 'text'],
                            ['key' => 'management_team_lead', 'label' => 'Team lead', 'type' => 'textarea', 'rows' => 3],
                        ],
                    ],
                    [
                        'id' => 'people',
                        'label' => 'People',
                        'icon' => 'fa-users',
                        'fields' => [],
                        'manage' => [
                            ['label' => 'Manage leadership & team', 'route' => 'admin.cms.team'],
                        ],
                    ],
                    [
                        'id' => 'cta',
                        'label' => 'CTA',
                        'icon' => 'fa-bullhorn',
                        'fields' => [
                            ['key' => 'management_cta_title', 'label' => 'CTA title', 'type' => 'text'],
                            ['key' => 'management_cta_body', 'label' => 'CTA body', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'management_cta_label', 'label' => 'CTA button text', 'type' => 'text'],
                        ],
                    ],
                ],
            ],
            'clientele-page' => [
                'label' => 'Clientele page',
                'group' => 'clientele_page',
                'sections' => [
                    [
                        'id' => 'hero',
                        'label' => 'Hero',
                        'icon' => 'fa-image',
                        'fields' => [
                            ['key' => 'clientele_title', 'label' => 'Page title', 'type' => 'text'],
                            ['key' => 'clientele_eyebrow', 'label' => 'Eyebrow', 'type' => 'text'],
                            ['key' => 'clientele_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'clientele_image', 'label' => 'Hero image', 'type' => 'image'],
                        ],
                    ],
                    [
                        'id' => 'grid',
                        'label' => 'Grid',
                        'icon' => 'fa-table-cells',
                        'fields' => [
                            ['key' => 'clientele_grid_eyebrow', 'label' => 'Grid eyebrow', 'type' => 'text'],
                            ['key' => 'clientele_grid_title', 'label' => 'Grid title', 'type' => 'text'],
                            ['key' => 'clientele_featured_label', 'label' => 'Featured label', 'type' => 'text'],
                        ],
                        'manage' => [
                            ['label' => 'Manage client logos & sectors', 'route' => 'admin.cms.clientele'],
                        ],
                    ],
                ],
            ],
            'services-index' => [
                'label' => 'Logistics services',
                'group' => 'services_index',
                'sections' => [
                    [
                        'id' => 'hero',
                        'label' => 'Hero',
                        'icon' => 'fa-image',
                        'fields' => [
                            ['key' => 'services_title', 'label' => 'Hero title', 'type' => 'text'],
                            ['key' => 'services_eyebrow', 'label' => 'Eyebrow', 'type' => 'text'],
                            ['key' => 'services_subtitle', 'label' => 'Hero subtitle', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'services_image', 'label' => 'Hero image', 'type' => 'image'],
                        ],
                    ],
                    [
                        'id' => 'mission',
                        'label' => 'Mission',
                        'icon' => 'fa-bullseye',
                        'fields' => [
                            ['key' => 'services_mission_title', 'label' => 'Mission title', 'type' => 'text'],
                            ['key' => 'services_mission_lead', 'label' => 'Mission lead', 'type' => 'textarea', 'rows' => 4],
                        ],
                    ],
                    [
                        'id' => 'cta',
                        'label' => 'CTA',
                        'icon' => 'fa-bullhorn',
                        'fields' => [
                            ['key' => 'services_cta_title', 'label' => 'CTA title', 'type' => 'text'],
                            ['key' => 'services_cta_body', 'label' => 'CTA body', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'services_cta_label', 'label' => 'CTA button text', 'type' => 'text'],
                        ],
                    ],
                ],
            ],
            'blog-page' => [
                'label' => 'Blog page',
                'group' => 'blog_page',
                'sections' => [
                    [
                        'id' => 'hero',
                        'label' => 'Hero',
                        'icon' => 'fa-image',
                        'fields' => [
                            ['key' => 'blog_title', 'label' => 'Page title', 'type' => 'text'],
                            ['key' => 'blog_eyebrow', 'label' => 'Eyebrow', 'type' => 'text'],
                            ['key' => 'blog_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'blog_image', 'label' => 'Hero image', 'type' => 'image'],
                        ],
                    ],
                    [
                        'id' => 'browse',
                        'label' => 'Browse',
                        'icon' => 'fa-newspaper',
                        'fields' => [
                            ['key' => 'blog_browse_label', 'label' => 'Browse section label', 'type' => 'text'],
                            ['key' => 'blog_browse_title', 'label' => 'Browse title', 'type' => 'text'],
                            ['key' => 'blog_browse_lead', 'label' => 'Browse lead', 'type' => 'textarea', 'rows' => 3],
                        ],
                    ],
                ],
            ],
            'contact' => [
                'label' => 'Contact us',
                'group' => 'contact',
                'sections' => [
                    [
                        'id' => 'hero',
                        'label' => 'Hero',
                        'icon' => 'fa-image',
                        'fields' => [
                            ['key' => 'contact_title', 'label' => 'Page title', 'type' => 'text'],
                            ['key' => 'contact_eyebrow', 'label' => 'Eyebrow', 'type' => 'text'],
                            ['key' => 'contact_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'contact_image', 'label' => 'Hero image', 'type' => 'image'],
                        ],
                    ],
                    [
                        'id' => 'details',
                        'label' => 'Contact details',
                        'icon' => 'fa-address-card',
                        'fields' => [
                            ['key' => 'contact_phone', 'label' => 'Phone', 'type' => 'text'],
                            ['key' => 'contact_email', 'label' => 'Email', 'type' => 'text'],
                            ['key' => 'contact_address', 'label' => 'Address', 'type' => 'textarea', 'rows' => 3],
                        ],
                    ],
                    [
                        'id' => 'form',
                        'label' => 'Form',
                        'icon' => 'fa-envelope',
                        'fields' => [
                            ['key' => 'contact_form_label', 'label' => 'Form section label', 'type' => 'text'],
                            ['key' => 'contact_form_title', 'label' => 'Form title', 'type' => 'text'],
                            ['key' => 'contact_form_lead', 'label' => 'Form lead', 'type' => 'textarea', 'rows' => 3],
                        ],
                    ],
                ],
            ],
            'career' => [
                'label' => 'Careers',
                'group' => 'career',
                'sections' => [
                    [
                        'id' => 'hero',
                        'label' => 'Hero',
                        'icon' => 'fa-image',
                        'fields' => [
                            ['key' => 'career_title', 'label' => 'Hero title', 'type' => 'text'],
                            ['key' => 'career_eyebrow', 'label' => 'Hero eyebrow', 'type' => 'text'],
                            ['key' => 'career_lead', 'label' => 'Hero subtitle', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'career_image', 'label' => 'Hero image', 'type' => 'image'],
                        ],
                    ],
                    [
                        'id' => 'intro',
                        'label' => 'Intro',
                        'icon' => 'fa-align-left',
                        'fields' => [
                            ['key' => 'career_intro_label', 'label' => 'Intro section label', 'type' => 'text'],
                            ['key' => 'career_intro_title', 'label' => 'Intro heading', 'type' => 'text'],
                            ['key' => 'career_intro_p1', 'label' => 'Intro paragraph 1', 'type' => 'textarea', 'rows' => 4],
                            ['key' => 'career_intro_p2', 'label' => 'Intro paragraph 2', 'type' => 'textarea', 'rows' => 4],
                        ],
                    ],
                    [
                        'id' => 'pillars',
                        'label' => 'Pillars',
                        'icon' => 'fa-columns',
                        'fields' => [
                            ['key' => 'career_pillars_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'career_pillars_title', 'label' => 'Heading', 'type' => 'text'],
                            ['key' => 'career_pillars_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 3],
                        ],
                        'manage' => [
                            ['label' => 'Manage career pillars', 'route' => 'admin.cms.content.blocks', 'params' => ['group' => 'career', 'section' => 'pillars']],
                        ],
                    ],
                    [
                        'id' => 'openings',
                        'label' => 'Open roles',
                        'icon' => 'fa-briefcase',
                        'fields' => [
                            ['key' => 'career_roles_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'career_roles_title', 'label' => 'Heading', 'type' => 'text'],
                            ['key' => 'career_roles_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 3],
                        ],
                        'manage' => [
                            ['label' => 'Manage open roles', 'route' => 'admin.cms.careers'],
                        ],
                    ],
                    [
                        'id' => 'apply',
                        'label' => 'Apply',
                        'icon' => 'fa-paper-plane',
                        'fields' => [
                            ['key' => 'career_apply_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'career_apply_title', 'label' => 'Heading', 'type' => 'text'],
                            ['key' => 'career_apply_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 3],
                        ],
                    ],
                ],
            ],
            'franchise' => [
                'label' => 'Franchise',
                'group' => 'franchise',
                'sections' => [
                    [
                        'id' => 'hero',
                        'label' => 'Hero',
                        'icon' => 'fa-image',
                        'fields' => [
                            ['key' => 'franchise_title', 'label' => 'Hero title', 'type' => 'text'],
                            ['key' => 'franchise_eyebrow', 'label' => 'Hero eyebrow', 'type' => 'text'],
                            ['key' => 'franchise_lead', 'label' => 'Hero subtitle', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'franchise_image', 'label' => 'Hero image', 'type' => 'image'],
                        ],
                    ],
                    [
                        'id' => 'intro',
                        'label' => 'Intro',
                        'icon' => 'fa-align-left',
                        'fields' => [
                            ['key' => 'franchise_intro_label', 'label' => 'Intro section label', 'type' => 'text'],
                            ['key' => 'franchise_intro_title', 'label' => 'Intro heading', 'type' => 'text'],
                            ['key' => 'franchise_intro_p1', 'label' => 'Intro paragraph 1', 'type' => 'textarea', 'rows' => 4],
                            ['key' => 'franchise_intro_p2', 'label' => 'Intro paragraph 2', 'type' => 'textarea', 'rows' => 4],
                        ],
                    ],
                    [
                        'id' => 'benefits',
                        'label' => 'Benefits',
                        'icon' => 'fa-handshake',
                        'fields' => [
                            ['key' => 'franchise_benefits_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'franchise_benefits_title', 'label' => 'Heading', 'type' => 'text'],
                            ['key' => 'franchise_benefits_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 3],
                        ],
                        'manage' => [
                            ['label' => 'Manage partner benefits', 'route' => 'admin.cms.content.blocks', 'params' => ['group' => 'franchise', 'section' => 'benefits']],
                        ],
                    ],
                    [
                        'id' => 'path',
                        'label' => 'Path',
                        'icon' => 'fa-route',
                        'fields' => [
                            ['key' => 'franchise_steps_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'franchise_steps_title', 'label' => 'Heading', 'type' => 'text'],
                            ['key' => 'franchise_steps_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 3],
                        ],
                        'manage' => [
                            ['label' => 'Manage franchise steps', 'route' => 'admin.cms.content.blocks', 'params' => ['group' => 'franchise', 'section' => 'steps']],
                        ],
                    ],
                    [
                        'id' => 'apply',
                        'label' => 'Apply',
                        'icon' => 'fa-paper-plane',
                        'fields' => [
                            ['key' => 'franchise_apply_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'franchise_apply_title', 'label' => 'Heading', 'type' => 'text'],
                            ['key' => 'franchise_apply_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 3],
                        ],
                    ],
                ],
            ],
            'coverage' => [
                'label' => 'Coverage / Locations',
                'group' => 'coverage',
                'sections' => [
                    [
                        'id' => 'hero',
                        'label' => 'Hero',
                        'icon' => 'fa-image',
                        'fields' => [
                            ['key' => 'coverage_title', 'label' => 'Hero title', 'type' => 'text'],
                            ['key' => 'coverage_eyebrow', 'label' => 'Hero eyebrow', 'type' => 'text'],
                            ['key' => 'coverage_lead', 'label' => 'Hero subtitle', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'coverage_image', 'label' => 'Hero image', 'type' => 'image'],
                        ],
                    ],
                    [
                        'id' => 'list',
                        'label' => 'Locations list',
                        'icon' => 'fa-map-location-dot',
                        'fields' => [
                            ['key' => 'coverage_section_title', 'label' => 'Section title', 'type' => 'text'],
                            ['key' => 'coverage_section_lead', 'label' => 'Section lead', 'type' => 'textarea', 'rows' => 2],
                        ],
                    ],
                ],
            ],
            'quote' => [
                'label' => 'Get a Quote',
                'group' => 'quote',
                'sections' => [
                    [
                        'id' => 'hero',
                        'label' => 'Hero',
                        'icon' => 'fa-image',
                        'fields' => [
                            ['key' => 'quote_title', 'label' => 'Hero title', 'type' => 'text'],
                            ['key' => 'quote_eyebrow', 'label' => 'Hero eyebrow', 'type' => 'text'],
                            ['key' => 'quote_lead', 'label' => 'Hero subtitle', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'quote_image', 'label' => 'Hero image', 'type' => 'image'],
                        ],
                    ],
                ],
            ],
            'pickup' => [
                'label' => 'Schedule Pickup',
                'group' => 'pickup',
                'sections' => [
                    [
                        'id' => 'hero',
                        'label' => 'Hero',
                        'icon' => 'fa-image',
                        'fields' => [
                            ['key' => 'pickup_title', 'label' => 'Hero title', 'type' => 'text'],
                            ['key' => 'pickup_eyebrow', 'label' => 'Hero eyebrow', 'type' => 'text'],
                            ['key' => 'pickup_lead', 'label' => 'Hero subtitle', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'pickup_image', 'label' => 'Hero image', 'type' => 'image'],
                        ],
                    ],
                    [
                        'id' => 'intro',
                        'label' => 'Intro',
                        'icon' => 'fa-align-left',
                        'fields' => [
                            ['key' => 'pickup_intro_title', 'label' => 'Intro heading', 'type' => 'text'],
                            ['key' => 'pickup_intro_lead', 'label' => 'Intro paragraph', 'type' => 'textarea', 'rows' => 4],
                        ],
                    ],
                    [
                        'id' => 'tips',
                        'label' => 'Tips',
                        'icon' => 'fa-lightbulb',
                        'fields' => [
                            ['key' => 'pickup_tips_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'pickup_tips_title', 'label' => 'Heading', 'type' => 'text'],
                        ],
                    ],
                    [
                        'id' => 'book',
                        'label' => 'Book',
                        'icon' => 'fa-calendar-check',
                        'fields' => [
                            ['key' => 'pickup_book_title', 'label' => 'Book title', 'type' => 'text'],
                            ['key' => 'pickup_book_lead', 'label' => 'Book lead', 'type' => 'textarea', 'rows' => 3],
                        ],
                    ],
                ],
            ],
            'tracking' => [
                'label' => 'Track & Trace',
                'group' => 'tracking',
                'sections' => [
                    [
                        'id' => 'hero',
                        'label' => 'Hero',
                        'icon' => 'fa-image',
                        'fields' => [
                            ['key' => 'tracking_title', 'label' => 'Hero title', 'type' => 'text'],
                            ['key' => 'tracking_eyebrow', 'label' => 'Hero eyebrow', 'type' => 'text'],
                            ['key' => 'tracking_lead', 'label' => 'Hero subtitle', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'tracking_image', 'label' => 'Hero image', 'type' => 'image'],
                        ],
                    ],
                    [
                        'id' => 'panel',
                        'label' => 'Panel',
                        'icon' => 'fa-window-maximize',
                        'fields' => [
                            ['key' => 'tracking_panel_label', 'label' => 'Panel section label', 'type' => 'text'],
                            ['key' => 'tracking_panel_title', 'label' => 'Panel title', 'type' => 'text'],
                            ['key' => 'tracking_panel_lead', 'label' => 'Panel lead', 'type' => 'textarea', 'rows' => 3],
                        ],
                    ],
                    [
                        'id' => 'features',
                        'label' => 'Features',
                        'icon' => 'fa-list-check',
                        'fields' => [
                            ['key' => 'tracking_features_label', 'label' => 'Section label', 'type' => 'text'],
                            ['key' => 'tracking_features_title', 'label' => 'Heading', 'type' => 'text'],
                            ['key' => 'tracking_features_lead', 'label' => 'Lead paragraph', 'type' => 'textarea', 'rows' => 3],
                        ],
                    ],
                ],
            ],
            'footer' => [
                'label' => 'Footer settings',
                'group' => 'footer',
                'sections' => [
                    [
                        'id' => 'band',
                        'label' => 'Top band',
                        'icon' => 'fa-heading',
                        'fields' => [
                            ['key' => 'footer_heading', 'label' => 'Heading', 'type' => 'text'],
                            ['key' => 'footer_subheading', 'label' => 'Subheading', 'type' => 'text'],
                        ],
                        'manage' => [
                            ['label' => 'Manage footer menus & links', 'route' => 'admin.cms.footer.menus'],
                            ['label' => 'Manage footer pages', 'route' => 'admin.cms.pages.index'],
                        ],
                    ],
                    [
                        'id' => 'social',
                        'label' => 'Social links',
                        'icon' => 'fa-share-nodes',
                        'hint' => 'Leave a field blank to hide that icon on the website. Only filled URLs are shown.',
                        'fields' => [
                            ['key' => 'social_facebook', 'label' => 'Facebook URL (leave blank to hide)', 'type' => 'text', 'placeholder' => 'https://facebook.com/yourpage'],
                            ['key' => 'social_twitter', 'label' => 'X / Twitter URL (leave blank to hide)', 'type' => 'text', 'placeholder' => 'https://x.com/yourhandle'],
                            ['key' => 'social_linkedin', 'label' => 'LinkedIn URL (leave blank to hide)', 'type' => 'text', 'placeholder' => 'https://linkedin.com/company/...'],
                            ['key' => 'social_instagram', 'label' => 'Instagram URL (leave blank to hide)', 'type' => 'text', 'placeholder' => 'https://instagram.com/...'],
                            ['key' => 'social_youtube', 'label' => 'YouTube URL (leave blank to hide)', 'type' => 'text', 'placeholder' => 'https://youtube.com/@...'],
                        ],
                    ],
                    [
                        'id' => 'contact',
                        'label' => 'Contact column',
                        'icon' => 'fa-address-card',
                        'fields' => [
                            ['key' => 'footer_contact_label', 'label' => 'Column title', 'type' => 'text'],
                            ['key' => 'footer_contact_hq_label', 'label' => 'HQ label', 'type' => 'text'],
                            ['key' => 'footer_contact_address', 'label' => 'Address', 'type' => 'textarea', 'rows' => 3],
                            ['key' => 'footer_contact_phone', 'label' => 'Phone', 'type' => 'text'],
                            ['key' => 'footer_contact_email_info', 'label' => 'Info email', 'type' => 'text'],
                        ],
                    ],
                    [
                        'id' => 'legal',
                        'label' => 'Bottom bar',
                        'icon' => 'fa-copyright',
                        'fields' => [
                            ['key' => 'footer_copyright', 'label' => 'Copyright line', 'type' => 'text'],
                            ['key' => 'footer_tagline', 'label' => 'Tagline', 'type' => 'text'],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Flatten all fields for a CMS page (for validation / save).
     *
     * @return list<array{key: string, label: string, type: string, rows?: int}>
     */
    public static function cmsPageFields(string $page): array
    {
        $config = self::cmsPages()[$page] ?? null;
        if (! $config) {
            return [];
        }

        $fields = [];
        foreach ($config['sections'] as $section) {
            foreach ($section['fields'] ?? [] as $field) {
                $fields[] = $field;
            }
        }

        return $fields;
    }

    /**
     * Regex fragment for CMS page route parameter.
     */
    public static function cmsPagePattern(): string
    {
        return implode('|', array_keys(self::cmsPages()));
    }

    /**
     * @return array<string, string>
     */
    public static function serviceLabels(): array
    {
        return [
            'air-freight' => 'Air Freight',
            'rail-freight' => 'Rail Freight',
            'surface-freight' => 'Surface Freight',
            'warehousing' => 'Warehousing',
            'innovative-packaging' => 'Innovative Packaging Solutions Hub',
            'odc-cargo' => 'Over Dimensional Cargo',
            'international' => 'International',
            'express-cargo-qss' => 'QSS — 6 Hrs Service',
        ];
    }

    public static function ensureService(string $slug): Service
    {
        $labels = self::serviceLabels();
        abort_unless(isset($labels[$slug]), 404);

        $existing = Service::query()->where('slug', $slug)->first();
        if ($existing) {
            return $existing;
        }

        $catalog = SiteContent::services()[$slug] ?? null;
        abort_unless($catalog, 404);

        return Service::query()->create([
            'slug' => $slug,
            'title' => $catalog['title'],
            'subtitle' => $catalog['subtitle'] ?? null,
            'icon' => $catalog['icon'] ?? null,
            'image_path' => $catalog['image'] ?? null,
            'excerpt' => $catalog['excerpt'] ?? null,
            'lead' => $catalog['lead'] ?? null,
            'body' => isset($catalog['body']) ? implode("\n\n", $catalog['body']) : null,
            'body_paragraphs' => $catalog['body'] ?? [],
            'features' => $catalog['features'] ?? [],
            'offerings' => $catalog['offerings'] ?? [],
            'highlights' => $catalog['highlights'] ?? [],
            'sort_order' => array_search($slug, array_keys($labels), true) ?: 0,
            'is_featured' => true,
            'is_published' => true,
        ]);
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public static function saveCmsPage(string $page, array $values): void
    {
        $config = self::cmsPages()[$page] ?? null;
        abort_unless($config, 404);

        foreach (self::cmsPageFields($page) as $field) {
            $key = $field['key'];
            if (! array_key_exists($key, $values)) {
                continue;
            }
            $type = ($field['type'] ?? 'text') === 'textarea' && str_ends_with($key, '_json')
                ? 'json'
                : (($field['type'] ?? 'text') === 'textarea' ? 'textarea' : 'text');

            $value = $values[$key];
            if (str_starts_with($key, 'social_')) {
                $value = FooterCms::normalizeSocialUrl($value) ?? '';
            }

            CmsSetting::setValue($key, $value, $config['group'], $type, $field['label']);
        }
    }
}
