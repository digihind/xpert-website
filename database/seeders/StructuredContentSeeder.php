<?php

namespace Database\Seeders;

use App\Models\CareerOpening;
use App\Models\ClientLogo;
use App\Models\CmsBlock;
use App\Models\Service;
use App\Models\TeamMember;
use App\Support\AboutPageCms;
use App\Support\HomeCms;
use App\Support\SiteContent;
use Illuminate\Database\Seeder;

class StructuredContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedServicesFromCatalog();
        $this->seedClientsFromJson();
        $this->seedTeam();
        $this->seedCareerOpenings();
        $this->seedHomeBlocks();
        $this->seedAboutBlocks();
        $this->seedTechnologyBlocks();
        $this->seedCareerFranchiseBlocks();
    }

    private function seedServicesFromCatalog(): void
    {
        foreach (SiteContent::services() as $slug => $item) {
            Service::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $item['title'],
                    'subtitle' => $item['subtitle'] ?? null,
                    'icon' => $item['icon'] ?? null,
                    'image_path' => $item['image'] ?? null,
                    'excerpt' => $item['excerpt'] ?? null,
                    'lead' => $item['lead'] ?? null,
                    'body' => isset($item['body']) ? implode("\n\n", $item['body']) : null,
                    'body_paragraphs' => $item['body'] ?? [],
                    'features' => $item['features'] ?? [],
                    'offerings' => $item['offerings'] ?? [],
                    'highlights' => $item['highlights'] ?? [],
                    'sort_order' => $item['sort_order'] ?? 0,
                    'is_featured' => true,
                    'is_published' => true,
                ]
            );
        }
    }

    private function seedClientsFromJson(): void
    {
        $path = resource_path('data/clientele.json');
        if (! is_file($path)) {
            return;
        }

        $rows = json_decode((string) file_get_contents($path), true) ?: [];
        $featuredNames = collect(SiteContent::featuredClientele())->pluck('name')->all();

        foreach ($rows as $i => $row) {
            if (empty($row['name']) || empty($row['logo'])) {
                continue;
            }

            ClientLogo::query()->updateOrCreate(
                ['name' => $row['name']],
                [
                    'logo_path' => $row['logo'],
                    'sector' => $row['sector'] ?? null,
                    'domain' => $row['domain'] ?? null,
                    'website_url' => isset($row['domain']) ? 'https://'.$row['domain'] : null,
                    'sort_order' => $i,
                    'is_active' => true,
                    'is_featured' => in_array($row['name'], $featuredNames, true),
                ]
            );
        }
    }

    private function seedTeam(): void
    {
        $people = SiteContent::aboutSections()['management']['people'] ?? [];
        foreach ($people as $i => $person) {
            TeamMember::query()->updateOrCreate(
                ['name' => $person['name']],
                [
                    'role' => $person['role'] ?? null,
                    'location' => $person['location'] ?? null,
                    'since' => $person['since'] ?? null,
                    'linkedin' => $person['linkedin'] ?? null,
                    'initials' => $person['initials'] ?? null,
                    'photo_path' => $person['photo'] ?? null,
                    'body' => $person['body'] ?? null,
                    'highlights' => $person['highlights'] ?? [],
                    'sort_order' => $i,
                    'is_active' => true,
                ]
            );
        }
    }

    private function seedCareerOpenings(): void
    {
        foreach (SiteContent::careers() as $i => $job) {
            CareerOpening::query()->updateOrCreate(
                ['title' => $job['title'], 'dept' => $job['dept'] ?? null],
                [
                    'location' => $job['location'] ?? null,
                    'sort_order' => $i,
                    'is_active' => true,
                ]
            );
        }
    }

    private function seedHomeBlocks(): void
    {
        $this->replaceSection('home', 'why_cards', collect(HomeCms::defaultWhyCards())->map(fn ($c, $i) => [
            'title' => $c['title'],
            'body' => $c['copy'],
            'icon' => $c['icon'],
            'sort_order' => $i,
        ])->all());

        $this->replaceSection('home', 'challenge_pains', collect(HomeCms::defaultPains())->map(fn ($t, $i) => [
            'title' => $t,
            'sort_order' => $i,
        ])->all());

        $this->replaceSection('home', 'challenge_solutions', collect(HomeCms::defaultSolutions())->map(fn ($t, $i) => [
            'title' => $t,
            'sort_order' => $i,
        ])->all());

        $this->replaceSection('home', 'stats', [
            ['metric' => '300514', 'title' => 'No. of Shipments', 'sort_order' => 0],
            ['metric' => '1750', 'title' => 'Happy Clients', 'sort_order' => 1],
            ['metric' => '12', 'title' => 'Years of Experience', 'sort_order' => 2],
            ['metric' => '20', 'title' => 'Times Award Winning', 'sort_order' => 3],
        ]);
    }

    private function seedAboutBlocks(): void
    {
        $this->replaceSection('about', 'modes', collect(AboutPageCms::defaultModes())->map(fn ($m, $i) => [
            'title' => $m['label'],
            'icon' => $m['icon'],
            'image_path' => $m['image'],
            'body' => $m['line'],
            'sort_order' => $i,
        ])->all());

        $this->replaceSection('about', 'stats', collect(AboutPageCms::defaultStats())->map(fn ($s, $i) => [
            'metric' => $s['num'],
            'title' => $s['label'],
            'sort_order' => $i,
        ])->all());

        CmsBlock::query()->where('group', 'about')->where('section', 'journey')->delete();
        foreach (SiteContent::keyFacts() as $i => $fact) {
            $block = CmsBlock::query()->create([
                'group' => 'about',
                'section' => 'journey',
                'year' => $fact['year'],
                'sort_order' => $i,
                'is_active' => true,
            ]);
            foreach ($fact['items'] as $li => $item) {
                $block->lines()->create(['body' => $item, 'sort_order' => $li]);
            }
        }
    }

    private function seedTechnologyBlocks(): void
    {
        $tech = SiteContent::aboutSections()['technology'] ?? [];

        $this->replaceSection('technology', 'platforms', collect($tech['platforms'] ?? [])->map(fn ($p, $i) => [
            'title' => $p['label'],
            'subtitle' => $p['hint'] ?? null,
            'icon' => $p['icon'] ?? null,
            'sort_order' => $i,
        ])->all());

        CmsBlock::query()->where('group', 'technology')->where('section', 'products')->delete();
        foreach ($tech['products'] ?? [] as $i => $product) {
            $block = CmsBlock::query()->create([
                'group' => 'technology',
                'section' => 'products',
                'subtitle' => $product['eyebrow'] ?? null,
                'title' => $product['heading'] ?? null,
                'body' => $product['body'] ?? null,
                'image_path' => $product['image'] ?? null,
                'frame' => $product['frame'] ?? 'browser',
                'sort_order' => $i,
                'is_active' => true,
            ]);
            foreach ($product['points'] ?? [] as $li => $point) {
                $block->lines()->create(['body' => $point, 'sort_order' => $li]);
            }
        }

        $this->replaceSection('technology', 'mobile_items', collect($tech['mobile']['items'] ?? [])->map(fn ($m, $i) => [
            'title' => $m['title'],
            'body' => $m['text'] ?? null,
            'icon' => $m['icon'] ?? null,
            'sort_order' => $i,
        ])->all());

        $this->replaceSection('technology', 'capabilities', collect($tech['capabilities'] ?? [])->map(fn ($c, $i) => [
            'title' => $c['title'],
            'body' => $c['text'] ?? null,
            'icon' => $c['icon'] ?? null,
            'sort_order' => $i,
        ])->all());
    }

    private function seedCareerFranchiseBlocks(): void
    {
        $pillars = [
            ['title' => 'Real ownership', 'body' => 'You run lanes and exceptions with clear SOPs — not endless escalation theatre.', 'icon' => 'fa-gauge-high'],
            ['title' => 'Multimodal learning', 'body' => 'Air, rail, surface, warehouse and QSS in one network — skills that travel with you.', 'icon' => 'fa-diagram-project'],
            ['title' => 'Quality culture', 'body' => 'SFPM is a daily review habit. We celebrate clean PODs and honest ETAs.', 'icon' => 'fa-shield-halved'],
            ['title' => 'Pan-India growth', 'body' => 'Jamshedpur roots with regional desks — room to move as the network expands.', 'icon' => 'fa-map-location-dot'],
        ];
        $this->replaceSection('career', 'pillars', collect($pillars)->map(fn ($p, $i) => [...$p, 'sort_order' => $i])->all());

        $benefits = [
            ['title' => 'Multimodal suite', 'body' => 'Air, rail, surface, warehousing, ODC and QSS — one product language your customers already expect.', 'icon' => 'fa-plane'],
            ['title' => 'SFPM quality SOPs', 'body' => 'Operating playbooks and service-failure discipline aligned with Jamshedpur HQ benchmarks.', 'icon' => 'fa-shield-halved'],
            ['title' => 'Digital booking & track', 'body' => 'Client portal, AWB milestones and POD workflows shared across the network.', 'icon' => 'fa-laptop'],
            ['title' => 'HQ & regional backing', 'body' => 'Desk support from Jamshedpur plus regional corridors when lanes get critical.', 'icon' => 'fa-headset'],
        ];
        $this->replaceSection('franchise', 'benefits', collect($benefits)->map(fn ($p, $i) => [...$p, 'sort_order' => $i])->all());

        $steps = [
            ['title' => 'Tell us your city', 'body' => 'Share territory, existing logistics experience and the lanes you want to open.'],
            ['title' => 'Fit & capability review', 'body' => 'Our partnership desk checks market overlap, infrastructure and quality fit.'],
            ['title' => 'Onboarding & training', 'body' => 'Brand, SOPs, systems and product briefing before you take the first booking.'],
            ['title' => 'Go live on network', 'body' => 'Start quoting under Xpert — with portal access and HQ escalation when needed.'],
        ];
        $this->replaceSection('franchise', 'steps', collect($steps)->map(fn ($p, $i) => [...$p, 'sort_order' => $i])->all());
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    private function replaceSection(string $group, string $section, array $rows): void
    {
        CmsBlock::query()->where('group', $group)->where('section', $section)->delete();
        foreach ($rows as $row) {
            CmsBlock::query()->create([
                'group' => $group,
                'section' => $section,
                'is_active' => true,
                ...$row,
            ]);
        }
    }
}
