<?php

namespace App\Support;

use App\Models\CareerOpening;
use App\Models\CmsBlock;
use App\Models\CmsSetting;
use App\Models\Hub;
use App\Models\NewsPost;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Support\Str;

class CmsContent
{
    /**
     * @return array<string, mixed>
     */
    public static function home(): array
    {
        return HomeCms::content();
    }

    /**
     * @return array<string, mixed>
     */
    public static function about(): array
    {
        return AboutPageCms::content();
    }

    /**
     * @return list<array{year: int, items: list<string>}>
     */
    public static function aboutKeyFacts(): array
    {
        return AboutPageCms::content()['journey'];
    }

    /**
     * @return array<string, mixed>
     */
    public static function career(): array
    {
        $stored = CmsSetting::groupValues('career');

        $pillarsDefault = [
            ['icon' => 'fa-gauge-high', 'title' => 'Real ownership', 'copy' => 'You run lanes and exceptions with clear SOPs — not endless escalation theatre.'],
            ['icon' => 'fa-diagram-project', 'title' => 'Multimodal learning', 'copy' => 'Air, rail, surface, warehouse and QSS in one network — skills that travel with you.'],
            ['icon' => 'fa-shield-halved', 'title' => 'Quality culture', 'copy' => 'SFPM is a daily review habit. We celebrate clean PODs and honest ETAs.'],
            ['icon' => 'fa-map-location-dot', 'title' => 'Pan-India growth', 'copy' => 'Jamshedpur roots with regional desks — room to move as the network expands.'],
        ];

        return [
            'title' => $stored['career_title'] ?? 'Careers at Xpert',
            'eyebrow' => $stored['career_eyebrow'] ?? 'Join us',
            'lead' => $stored['career_lead'] ?? 'Build a career with a Jamshedpur-rooted logistics team that treats every consignment as a plant promise.',
            'image' => $stored['career_image'] ?? 'about-operations.png',
            'intro_label' => $stored['career_intro_label'] ?? 'Life at Xpert',
            'intro_title' => $stored['career_intro_title'] ?? 'Work where plant clocks set the pace',
            'intro_p1' => $stored['career_intro_p1'] ?? 'We hire people who own SLAs — hub ops, sales, warehouse and QSS desks that speak OEM language and stay calm when a line is waiting on a part.',
            'intro_p2' => $stored['career_intro_p2'] ?? 'From Jamshedpur HQ to regional corridors, you grow inside a multimodal network with clear SOPs, live visibility tools and a quality bar of <50 SFPM.',
            'pillars_label' => $stored['career_pillars_label'] ?? 'Why Xpert',
            'pillars_title' => $stored['career_pillars_title'] ?? 'A desk that still answers after shift change',
            'pillars_lead' => $stored['career_pillars_lead'] ?? 'We look for owners — not spectators. Here’s what you join when you join.',
            'pillars' => self::blocksAsCards('career', 'pillars', 'copy') ?: $pillarsDefault,
            'roles_label' => $stored['career_roles_label'] ?? 'Open roles',
            'roles_title' => $stored['career_roles_title'] ?? 'Where we need owners now',
            'roles_lead' => $stored['career_roles_lead'] ?? 'Filter by department — then tell us which seat fits your background.',
            'apply_label' => $stored['career_apply_label'] ?? 'Apply',
            'apply_title' => $stored['career_apply_title'] ?? 'Tell us where you fit',
            'apply_lead' => $stored['career_apply_lead'] ?? 'Share your background — our people desk will follow up on relevant openings.',
        ];
    }

    /**
     * @return list<array{title: string, location: string, dept: string}>
     */
    public static function careerOpenings(): array
    {
        $rows = CareerOpening::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        if ($rows->isNotEmpty()) {
            return $rows->map(fn (CareerOpening $job) => [
                'id' => $job->id,
                'title' => $job->title,
                'location' => $job->location ?: '',
                'dept' => $job->dept ?: '',
            ])->all();
        }

        return collect(SiteContent::careers())
            ->map(fn (array $job) => array_merge($job, ['id' => null]))
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public static function franchise(): array
    {
        $stored = CmsSetting::groupValues('franchise');

        $benefitsDefault = [
            ['icon' => 'fa-plane', 'title' => 'Multimodal suite', 'copy' => 'Air, rail, surface, warehousing, ODC and QSS — one product language your customers already expect.'],
            ['icon' => 'fa-shield-halved', 'title' => 'SFPM quality SOPs', 'copy' => 'Operating playbooks and service-failure discipline aligned with Jamshedpur HQ benchmarks.'],
            ['icon' => 'fa-laptop', 'title' => 'Digital booking & track', 'copy' => 'Client portal, AWB milestones and POD workflows shared across the network.'],
            ['icon' => 'fa-headset', 'title' => 'HQ & regional backing', 'copy' => 'Desk support from Jamshedpur plus regional corridors when lanes get critical.'],
        ];
        $stepsDefault = [
            ['title' => 'Tell us your city', 'copy' => 'Share territory, existing logistics experience and the lanes you want to open.'],
            ['title' => 'Fit & capability review', 'copy' => 'Our partnership desk checks market overlap, infrastructure and quality fit.'],
            ['title' => 'Onboarding & training', 'copy' => 'Brand, SOPs, systems and product briefing before you take the first booking.'],
            ['title' => 'Go live on network', 'copy' => 'Start quoting under Xpert — with portal access and HQ escalation when needed.'],
        ];

        return [
            'title' => $stored['franchise_title'] ?? 'Franchise with us',
            'eyebrow' => $stored['franchise_eyebrow'] ?? 'Partner',
            'lead' => $stored['franchise_lead'] ?? 'Bring Xpert Logistics to your city — multimodal products, shared SOPs and a control tower that stays on the line.',
            'image' => $stored['franchise_image'] ?? 'service-warehouse.png',
            'intro_label' => $stored['franchise_intro_label'] ?? 'Partnership',
            'intro_title' => $stored['franchise_intro_title'] ?? 'Extend the Xpert network in your market',
            'intro_p1' => $stored['franchise_intro_p1'] ?? 'Franchise and associate partners plug into booking, tracking and hub systems — with brand standards, training and shared SOPs from Jamshedpur.',
            'intro_p2' => $stored['franchise_intro_p2'] ?? 'You run the local desk. We back you with multimodal products, SFPM quality language and a control tower that treats every AWB as a plant promise.',
            'benefits_label' => $stored['franchise_benefits_label'] ?? 'What partners get',
            'benefits_title' => $stored['franchise_benefits_title'] ?? 'Tools and lanes — not just a logo on the door',
            'benefits_lead' => $stored['franchise_benefits_lead'] ?? 'Everything a city desk needs to book, move and close quality freight under the Xpert banner.',
            'benefits' => self::blocksAsCards('franchise', 'benefits', 'copy') ?: $benefitsDefault,
            'steps_label' => $stored['franchise_steps_label'] ?? 'How it works',
            'steps_title' => $stored['franchise_steps_title'] ?? 'From interest to live desk',
            'steps_lead' => $stored['franchise_steps_lead'] ?? 'A clear path — so you know what happens after you hit submit.',
            'steps' => self::blocksAsCards('franchise', 'steps', 'copy') ?: $stepsDefault,
            'apply_label' => $stored['franchise_apply_label'] ?? 'Apply',
            'apply_title' => $stored['franchise_apply_title'] ?? 'Tell us where you want to grow',
            'apply_lead' => $stored['franchise_apply_lead'] ?? 'Share your city and experience — our partnership desk will respond.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function coverage(): array
    {
        $stored = CmsSetting::groupValues('coverage');

        return [
            'title' => $stored['coverage_title'] ?? 'Our Locations',
            'eyebrow' => $stored['coverage_eyebrow'] ?? 'Our Network',
            'lead' => $stored['coverage_lead'] ?? 'Pan-India presence to serve you better.',
            'image' => $stored['coverage_image'] ?? 'hero-bg-geometric.png',
            'section_title' => $stored['coverage_section_title'] ?? 'Locations',
            'section_lead' => $stored['coverage_section_lead'] ?? 'Pan-India presence to serve you better.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function quote(): array
    {
        $stored = CmsSetting::groupValues('quote');

        return [
            'title' => $stored['quote_title'] ?? 'Get a Quote',
            'eyebrow' => $stored['quote_eyebrow'] ?? 'Sales desk',
            'lead' => $stored['quote_lead'] ?? 'Quick smart quote — enter pincodes, review, and send. We’ll map the right multimodal option to your SLA.',
            'image' => $stored['quote_image'] ?? 'service-multimodal.png',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function pickup(): array
    {
        $stored = CmsSetting::groupValues('pickup');

        return [
            'title' => $stored['pickup_title'] ?? 'Schedule Pickup',
            'eyebrow' => $stored['pickup_eyebrow'] ?? 'Operations',
            'lead' => $stored['pickup_lead'] ?? 'Book a door pickup online — the same desk that runs your lane confirms the slot.',
            'image' => $stored['pickup_image'] ?? 'service-surface.png',
            'intro_title' => $stored['pickup_intro_title'] ?? 'Door pickup on your clock',
            'intro_lead' => $stored['pickup_intro_lead'] ?? 'Share origin, cargo basics and preferred window. Our desk confirms and keeps the AWB visible from first mile.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function tracking(): array
    {
        $stored = CmsSetting::groupValues('tracking');

        return [
            'title' => $stored['tracking_title'] ?? 'Track Shipments',
            'eyebrow' => $stored['tracking_eyebrow'] ?? 'Visibility',
            'lead' => $stored['tracking_lead'] ?? 'Enter your AWB / LR for live milestones — the same status language our control tower uses.',
            'image' => $stored['tracking_image'] ?? 'service-qss.png',
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function decodeJsonList(mixed $raw): array
    {
        if (is_array($raw)) {
            return $raw !== [] ? $raw : [];
        }

        if (! is_string($raw) || trim($raw) === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) && $decoded !== [] ? $decoded : [];
    }

    /**
     * @return array{title: string, eyebrow: string, subtitle: string, image: string, mission_title: string, mission_lead: string}
     */
    public static function servicesIndex(): array
    {
        $stored = CmsSetting::groupValues('services_index');

        return [
            'title' => $stored['services_title'] ?? 'Logistics services built for plant clocks',
            'eyebrow' => $stored['services_eyebrow'] ?? 'Our services',
            'subtitle' => $stored['services_subtitle'] ?? 'Surface, air, rail, warehousing, packaging, ODC, international and QSS — one network, clear owners, measurable TAT.',
            'image' => $stored['services_image'] ?? 'service-multimodal.png',
            'mission_title' => $stored['services_mission_title'] ?? 'Service failure per million',
            'mission_lead' => $stored['services_mission_lead'] ?? 'We design lanes for time-sensitive B2B freight. Veterans on our desks know what a missed plant window costs — and plan multimodal options before the exception becomes a crisis.',
        ];
    }

    /**
     * @return array{title: string, eyebrow: string, lead: string, image: string}
     */
    public static function blogPage(): array
    {
        $stored = CmsSetting::groupValues('blog_page');

        return [
            'title' => $stored['blog_title'] ?? 'Insights from the Xpert network',
            'eyebrow' => $stored['blog_eyebrow'] ?? 'Knowledge',
            'lead' => $stored['blog_lead'] ?? 'Practical notes from operations, quality and network teams — written for enterprise shippers, not brochure readers.',
            'image' => $stored['blog_image'] ?? 'about-operations.png',
        ];
    }

    /**
     * @return array{title: string, eyebrow: string, lead: string, image: string, phone: string, email: string, address: string}
     */
    public static function contact(): array
    {
        $stored = CmsSetting::groupValues('contact');

        return [
            'title' => $stored['contact_title'] ?? 'Contact Xpert Logistics',
            'eyebrow' => $stored['contact_eyebrow'] ?? 'Get in touch',
            'lead' => $stored['contact_lead'] ?? 'Talk to our Jamshedpur desk or regional teams for quotes, pickups and enterprise lane design.',
            'image' => $stored['contact_image'] ?? 'about-operations.png',
            'phone' => $stored['contact_phone'] ?? Company::PHONE,
            'email' => $stored['contact_email'] ?? Company::EMAIL_INFO,
            'address' => $stored['contact_address'] ?? Company::HQ_ADDRESS,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function aboutSection(string $section): array
    {
        $base = SiteContent::aboutSections()[$section] ?? null;
        abort_unless($base, 404);

        if ($section === 'technology') {
            $stored = CmsSetting::groupValues('technology');
            $base['title'] = $stored['technology_title'] ?? $base['title'];
            $base['hero_suffix'] = $stored['technology_hero_suffix'] ?? 'that moves freight';
            $base['eyebrow'] = $stored['technology_eyebrow'] ?? $base['eyebrow'];
            $base['lead'] = $stored['technology_lead'] ?? $base['lead'];
            $base['image'] = $stored['technology_image'] ?? ($base['image'] ?? 'service-qss.png');
            $base['overlay_eyebrow'] = $stored['technology_overlay_eyebrow'] ?? 'Live product';
            $base['overlay_text'] = $stored['technology_overlay_text'] ?? 'Client portal · map visibility · secure login';
            $platforms = CmsBlock::forSection('technology', 'platforms');
            if ($platforms->isNotEmpty()) {
                $base['platforms'] = $platforms->map(fn (CmsBlock $b) => [
                    'label' => $b->title,
                    'icon' => $b->icon ?: 'fa-cube',
                    'hint' => $b->subtitle ?: '',
                ])->all();
            }

            $products = CmsBlock::forSection('technology', 'products');
            if ($products->isNotEmpty()) {
                $base['products'] = $products->map(fn (CmsBlock $b) => [
                    'eyebrow' => $b->subtitle ?: '',
                    'heading' => $b->title ?: '',
                    'body' => $b->body ?: '',
                    'points' => $b->lines->pluck('body')->filter()->values()->all(),
                    'image' => $b->image_path ?: 'service-qss.png',
                    'image_alt' => $b->title ?: 'Technology product',
                    'frame' => $b->frame ?: 'browser',
                ])->all();
            }

            $base['mobile']['heading'] = $stored['technology_mobile_heading'] ?? ($base['mobile']['heading'] ?? '');
            $base['mobile']['body'] = $stored['technology_mobile_body'] ?? ($base['mobile']['body'] ?? '');
            $mobileItems = CmsBlock::forSection('technology', 'mobile_items');
            if ($mobileItems->isNotEmpty()) {
                $base['mobile']['items'] = $mobileItems->map(fn (CmsBlock $b) => [
                    'icon' => $b->icon ?: 'fa-mobile',
                    'title' => $b->title,
                    'text' => $b->body ?: '',
                ])->all();
            }
            $caps = CmsBlock::forSection('technology', 'capabilities');
            if ($caps->isNotEmpty()) {
                $base['capabilities'] = $caps->map(fn (CmsBlock $b) => [
                    'icon' => $b->icon ?: 'fa-check',
                    'title' => $b->title,
                    'text' => $b->body ?: '',
                ])->all();
            }
            $base['cta_title'] = $stored['technology_cta_title'] ?? null;
            $base['cta_body'] = $stored['technology_cta_body'] ?? null;
            $base['cta_label'] = $stored['technology_cta_label'] ?? null;
        }

        if ($section === 'management') {
            $stored = CmsSetting::groupValues('management');
            $base['title'] = $stored['management_title'] ?? $base['title'];
            $base['eyebrow'] = $stored['management_eyebrow'] ?? $base['eyebrow'];
            $base['lead'] = $stored['management_lead'] ?? $base['lead'];
            $base['image'] = $stored['management_image'] ?? ($base['image'] ?? 'about-operations.png');
            $base['founded'] = $stored['management_founded'] ?? ($base['founded'] ?? '2015');
            $base['founded_label'] = $stored['management_founded_label'] ?? 'Entrepreneurial foundation';
            $base['story_title'] = $stored['management_story_title'] ?? 'From a 2015 start to a multimodal logistics partner';
            $base['story'] = $stored['management_story'] ?? ($base['story'] ?? '');
            $base['dir_eyebrow'] = $stored['management_dir_eyebrow'] ?? 'Directory';
            $base['dir_title'] = $stored['management_dir_title'] ?? 'Leadership';
            $base['dir_lead'] = $stored['management_dir_lead'] ?? 'Two leaders stewarding strategy, operations and the Xpert quality promise.';
            $base['team_eyebrow'] = $stored['management_team_eyebrow'] ?? 'People';
            $base['team_title'] = $stored['management_team_title'] ?? 'Our team';
            $base['team_lead'] = $stored['management_team_lead'] ?? 'Operations, sales and desk owners across the Xpert network.';
            $team = TeamMember::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
            if ($team->isNotEmpty()) {
                $mapPerson = fn (TeamMember $m) => [
                    'name' => $m->name,
                    'role' => $m->role ?: '',
                    'location' => $m->location ?: '',
                    'since' => $m->since ?: '',
                    'linkedin' => $m->linkedin,
                    'email' => $m->email ?: null,
                    'phone' => $m->phone ?: null,
                    'initials' => $m->initials ?: Str::upper(Str::substr($m->name, 0, 2)),
                    'photo' => $m->photo_path,
                    'body' => $m->body ?: '',
                    'highlights' => $m->highlights ?? [],
                ];
                $leadership = $team->filter(fn (TeamMember $m) => $m->isLeadership())->values()->map($mapPerson)->all();
                $staff = $team->reject(fn (TeamMember $m) => $m->isLeadership())->values()->map($mapPerson)->all();
                $base['people'] = $leadership;
                $base['blocks'] = $leadership;
                $base['team'] = $staff;
            } else {
                $base['team'] = $base['team'] ?? [];
            }
            $base['cta_title'] = $stored['management_cta_title'] ?? null;
            $base['cta_body'] = $stored['management_cta_body'] ?? null;
            $base['cta_label'] = $stored['management_cta_label'] ?? null;
        }

        if ($section === 'clientele') {
            $stored = CmsSetting::groupValues('clientele_page');
            $base['title'] = $stored['clientele_title'] ?? $base['title'];
            $base['eyebrow'] = $stored['clientele_eyebrow'] ?? $base['eyebrow'];
            $base['lead'] = $stored['clientele_lead'] ?? $base['lead'];
            $base['image'] = $stored['clientele_image'] ?? ($base['image'] ?? 'service-multimodal.png');
            $base['grid_eyebrow'] = $stored['clientele_grid_eyebrow'] ?? 'Partners';
            $base['grid_title'] = $stored['clientele_grid_title'] ?? 'Trusted across industries';
            $base['featured_label'] = $stored['clientele_featured_label'] ?? 'Featured';
            $base['clients'] = SiteContent::clienteleClients();
            $base['sectors'] = SiteContent::clienteleSectors();
            $base['featured'] = SiteContent::featuredClientele();
        }

        return $base;
    }

    /**
     * @return list<array{icon: string, title: string, copy?: string, text?: string}>
     */
    private static function blocksAsCards(string $group, string $section, string $bodyKey = 'copy'): array
    {
        $blocks = CmsBlock::forSection($group, $section);
        if ($blocks->isEmpty()) {
            return [];
        }

        return $blocks->map(fn (CmsBlock $b) => [
            'icon' => $b->icon ?: 'fa-circle-check',
            'title' => $b->title ?: '',
            $bodyKey => $b->body ?: '',
        ])->all();
    }

    /**
     * @return list<object>
     */
    public static function publishedServices(): array
    {
        $db = Service::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get();

        if ($db->isNotEmpty()) {
            return $db->map(fn (Service $s) => $s->toPublicObject())->all();
        }

        return collect(SiteContent::services())
            ->map(fn ($item, $slug) => (object) array_merge($item, ['slug' => $slug]))
            ->values()
            ->all();
    }

    public static function service(string $slug): ?object
    {
        $db = Service::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        if ($db) {
            return $db->toPublicObject();
        }

        $catalog = SiteContent::services()[$slug] ?? null;
        if (! $catalog) {
            return null;
        }

        return (object) array_merge($catalog, ['slug' => $slug]);
    }

    /**
     * @return list<array{
     *   city: string,
     *   role: string,
     *   address?: string|null,
     *   phone: string|null,
     *   email: string|null,
     *   is_hq: bool,
     *   map: array{x: float, y: float, lat: float, lng: float}|null
     * }>
     */
    public static function locations(): array
    {
        $hubs = Hub::query()->where('is_active', true)
            ->orderByRaw("CASE type WHEN 'hq' THEN 1 WHEN 'regional' THEN 2 WHEN 'branch' THEN 3 ELSE 4 END")
            ->orderBy('city')
            ->get();

        if ($hubs->isEmpty()) {
            return collect(SiteContent::networkOffices())->map(function (array $office) {
                $city = (string) $office['city'];
                $phone = trim((string) ($office['phone'] ?? ''));
                $email = trim((string) ($office['email'] ?? ''));
                $isHq = ($office['role'] ?? '') === 'Head Office'
                    || Str::lower($city) === 'jamshedpur';

                return [
                    'city' => $city,
                    'role' => $office['role'] ?? 'Branch Office',
                    'address' => $office['address'] ?? null,
                    'phone' => $phone !== '' ? $phone : null,
                    'email' => $email !== '' ? $email : null,
                    'image' => $office['image'] ?? null,
                    'is_hq' => $isHq,
                    'map' => IndiaMap::pointForCity($city),
                ];
            })->all();
        }

        return $hubs->map(function (Hub $hub) {
            $phone = trim((string) ($hub->phone ?? ''));
            $email = trim((string) ($hub->email ?? ''));

            return [
                'city' => $hub->city,
                'role' => match ($hub->type) {
                    'hq' => 'Head Office',
                    'regional' => 'Regional Office',
                    'franchise' => 'Franchise',
                    default => 'Branch Office',
                },
                'address' => $hub->address,
                'phone' => $phone !== '' ? $phone : null,
                'email' => $email !== '' ? $email : null,
                'image' => $hub->image_path ?: null,
                'is_hq' => $hub->type === 'hq' || Str::lower($hub->city) === 'jamshedpur',
                'map' => IndiaMap::pointForCity($hub->city),
            ];
        })->all();
    }

    /**
     * @return list<array{title: string, excerpt: string, tag: string, slug: string, icon: string, date: string|null, body: string|null}>
     */
    public static function blogPosts(): array
    {
        $posts = NewsPost::query()
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->get();

        if ($posts->isEmpty()) {
            return collect(SiteContent::blogPosts())->map(fn (array $post, int $i) => [
                ...$post,
                'date' => now()->subDays($i + 1)->format('d M Y'),
                'body' => null,
            ])->all();
        }

        return $posts->map(function (NewsPost $post) {
            $meta = SiteContent::blogPostMeta($post->slug)
                ?? SiteContent::blogPostMeta($post->title);

            return [
                'title' => $post->title,
                'excerpt' => $post->excerpt ?: Str::limit(strip_tags((string) $post->body), 160),
                'tag' => $meta['tag'] ?? ucfirst((string) $post->category),
                'slug' => $post->slug,
                'icon' => $meta['icon'] ?? 'fa-newspaper',
                'date' => $post->published_at?->format('d M Y'),
                'body' => $post->body,
                'cover' => $post->cover_image,
            ];
        })->all();
    }

    /**
     * @return array{title: string, excerpt: string, tag: string, slug: string, icon: string, date: string|null, body: string, cover?: string|null}|null
     */
    public static function blogPost(string $slug): ?array
    {
        $post = NewsPost::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        if ($post) {
            $meta = SiteContent::blogPostMeta($post->slug)
                ?? SiteContent::blogPostMeta($post->title);

            return [
                'title' => $post->title,
                'excerpt' => $post->excerpt ?: Str::limit(strip_tags((string) $post->body), 160),
                'tag' => $meta['tag'] ?? ucfirst((string) $post->category),
                'slug' => $post->slug,
                'icon' => $meta['icon'] ?? 'fa-newspaper',
                'date' => $post->published_at?->format('d M Y'),
                'body' => (string) $post->body,
                'cover' => $post->cover_image,
            ];
        }

        $fallback = SiteContent::blogPostMeta($slug);
        if (! $fallback) {
            return null;
        }

        return [
            ...$fallback,
            'date' => now()->format('d M Y'),
            'body' => $fallback['excerpt']."\n\n"
                ."This note reflects how Xpert Logistics teams talk about the topic internally — grounded in Jamshedpur-rooted operations, automotive and industrial lanes, and the quality promise behind We Run With Quality.\n\n"
                .'For lane-specific advice, speak with our sales or control-tower desk.',
        ];
    }
}
