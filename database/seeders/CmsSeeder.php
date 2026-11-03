<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\ClientLogo;
use App\Models\CmsSetting;
use App\Models\Hub;
use App\Models\NewsPost;
use App\Models\Service;
use App\Models\User;
use App\Support\AdminNav;
use App\Support\Company;
use App\Support\SiteContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdminUser();
        $this->seedCmsSettings();
        $this->seedServices();
        $this->seedClientLogos();
        $this->seedLocations();
        $this->seedBlogPosts();
    }

    private function seedAdminUser(): void
    {
        $hq = Hub::query()->where('type', 'hq')->first();

        User::query()->updateOrCreate(
            ['email' => 'admin@xpertlogistics.co'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => UserRole::SuperAdmin,
                'phone' => '9876543210',
                'hub_id' => $hq?->id,
                'is_active' => true,
            ]
        );
    }

    private function seedCmsSettings(): void
    {
        $defaults = [
            ['group' => 'home', 'key' => 'hero_title', 'value' => 'We Run With Quality Across India', 'type' => 'text', 'label' => 'Hero title'],
            ['group' => 'home', 'key' => 'hero_subtitle', 'value' => 'Enterprise surface, air, rail, warehousing and QSS — planned from Jamshedpur for OEM and industrial docks across India.', 'type' => 'textarea', 'label' => 'Hero subtitle'],
            ['group' => 'home', 'key' => 'partners_heading', 'value' => 'Trusted partners', 'type' => 'text', 'label' => 'Partners heading'],
            ['group' => 'home', 'key' => 'partners_subheading', 'value' => 'OEMs, tier-1s and industrial shippers on Xpert lanes', 'type' => 'text', 'label' => 'Partners subheading'],
            ['group' => 'about', 'key' => 'about_title', 'value' => 'About Xpert Logistics', 'type' => 'text', 'label' => 'Page title'],
            ['group' => 'about', 'key' => 'about_eyebrow', 'value' => 'Company', 'type' => 'text', 'label' => 'Eyebrow'],
            ['group' => 'about', 'key' => 'about_lead', 'value' => 'Born from an entrepreneurial start in 2015 and rooted in Jamshedpur, Xpert Logistics runs multimodal B2B freight with a simple promise: We Run With Quality.', 'type' => 'textarea', 'label' => 'Lead'],
            ['group' => 'about', 'key' => 'about_image', 'value' => 'about-operations.png', 'type' => 'text', 'label' => 'Hero image'],
            ['group' => 'contact', 'key' => 'contact_title', 'value' => 'Contact Xpert Logistics', 'type' => 'text', 'label' => 'Page title'],
            ['group' => 'contact', 'key' => 'contact_eyebrow', 'value' => 'Get in touch', 'type' => 'text', 'label' => 'Eyebrow'],
            ['group' => 'contact', 'key' => 'contact_lead', 'value' => 'Talk to our Jamshedpur desk or regional teams for quotes, pickups and enterprise lane design.', 'type' => 'textarea', 'label' => 'Lead'],
            ['group' => 'contact', 'key' => 'contact_phone', 'value' => Company::PHONE, 'type' => 'text', 'label' => 'Phone'],
            ['group' => 'contact', 'key' => 'contact_email', 'value' => Company::EMAIL_INFO, 'type' => 'text', 'label' => 'Email'],
            ['group' => 'contact', 'key' => 'contact_address', 'value' => Company::HQ_ADDRESS, 'type' => 'textarea', 'label' => 'Address'],
            ['group' => 'contact', 'key' => 'contact_image', 'value' => 'about-operations.png', 'type' => 'text', 'label' => 'Hero image'],
            ['group' => 'services_index', 'key' => 'services_title', 'value' => 'Logistics services built for plant clocks', 'type' => 'text', 'label' => 'Hero title'],
            ['group' => 'services_index', 'key' => 'services_eyebrow', 'value' => 'Our services', 'type' => 'text', 'label' => 'Eyebrow'],
            ['group' => 'services_index', 'key' => 'services_subtitle', 'value' => 'Surface, air, rail, warehousing, packaging, ODC, international and QSS — one network, clear owners, measurable TAT.', 'type' => 'textarea', 'label' => 'Subtitle'],
            ['group' => 'services_index', 'key' => 'services_mission_title', 'value' => 'Service failure per million', 'type' => 'text', 'label' => 'Mission title'],
            ['group' => 'services_index', 'key' => 'services_mission_lead', 'value' => 'We design lanes for time-sensitive B2B freight. Veterans on our desks know what a missed plant window costs — and plan multimodal options before the exception becomes a crisis.', 'type' => 'textarea', 'label' => 'Mission lead'],
            ['group' => 'services_index', 'key' => 'services_image', 'value' => 'service-multimodal.png', 'type' => 'text', 'label' => 'Hero image'],
            ['group' => 'blog_page', 'key' => 'blog_title', 'value' => 'Insights from the Xpert network', 'type' => 'text', 'label' => 'Page title'],
            ['group' => 'blog_page', 'key' => 'blog_eyebrow', 'value' => 'Knowledge', 'type' => 'text', 'label' => 'Eyebrow'],
            ['group' => 'blog_page', 'key' => 'blog_lead', 'value' => 'Practical notes from operations, quality and network teams — written for enterprise shippers, not brochure readers.', 'type' => 'textarea', 'label' => 'Lead'],
            ['group' => 'blog_page', 'key' => 'blog_image', 'value' => 'about-operations.png', 'type' => 'text', 'label' => 'Hero image'],
        ];

        $sections = SiteContent::aboutSections();
        foreach (['technology', 'management'] as $key) {
            $section = $sections[$key] ?? [];
            $defaults[] = ['group' => $key, 'key' => $key.'_title', 'value' => $section['title'] ?? ucfirst($key), 'type' => 'text', 'label' => 'Page title'];
            $defaults[] = ['group' => $key, 'key' => $key.'_eyebrow', 'value' => $section['eyebrow'] ?? 'About Us', 'type' => 'text', 'label' => 'Eyebrow'];
            $defaults[] = ['group' => $key, 'key' => $key.'_lead', 'value' => $section['lead'] ?? '', 'type' => 'textarea', 'label' => 'Lead'];
            $defaults[] = ['group' => $key, 'key' => $key.'_image', 'value' => $section['image'] ?? 'about-operations.png', 'type' => 'text', 'label' => 'Hero image'];
        }

        $defaults[] = [
            'group' => 'management',
            'key' => 'management_people_json',
            'value' => json_encode($sections['management']['people'] ?? [], JSON_UNESCAPED_UNICODE),
            'type' => 'json',
            'label' => 'People JSON',
        ];

        foreach ($defaults as $row) {
            CmsSetting::query()->updateOrCreate(
                ['key' => $row['key']],
                [
                    'group' => $row['group'],
                    'value' => $row['value'],
                    'type' => $row['type'],
                    'label' => $row['label'],
                ]
            );
        }
    }

    private function seedServices(): void
    {
        $order = 0;
        foreach (AdminNav::serviceLabels() as $slug => $label) {
            AdminNav::ensureService($slug);
            Service::query()->where('slug', $slug)->update(['sort_order' => $order++]);
        }
    }

    private function seedClientLogos(): void
    {
        if (ClientLogo::query()->exists()) {
            return;
        }

        $path = resource_path('data/clientele.json');
        if (! is_file($path)) {
            foreach (SiteContent::featuredClientele() as $i => $row) {
                ClientLogo::query()->create([
                    'name' => $row['name'],
                    'logo_path' => $row['logo'],
                    'sort_order' => $i,
                    'is_active' => true,
                ]);
            }

            return;
        }

        $rows = json_decode((string) file_get_contents($path), true) ?: [];
        $featured = collect(SiteContent::featuredClientele())->pluck('name')->all();
        $order = 0;

        foreach ($rows as $row) {
            if (empty($row['name']) || empty($row['logo'])) {
                continue;
            }
            $active = in_array($row['name'], $featured, true) || $order < 40;
            ClientLogo::query()->create([
                'name' => $row['name'],
                'logo_path' => $row['logo'],
                'sort_order' => $order++,
                'is_active' => $active,
            ]);
        }
    }

    private function seedLocations(): void
    {
        $this->call(LocationsSeeder::class);
    }

    private function seedBlogPosts(): void
    {
        if (NewsPost::query()->exists()) {
            return;
        }

        $admin = User::query()->where('email', 'admin@xpertlogistics.co')->first();

        foreach (SiteContent::blogPosts() as $i => $post) {
            NewsPost::query()->create([
                'slug' => Str::slug($post['title']),
                'title' => $post['title'],
                'excerpt' => $post['excerpt'],
                'body' => $post['excerpt'],
                'category' => 'news',
                'is_published' => true,
                'published_at' => now()->subDays($i + 1),
                'author_id' => $admin?->id,
            ]);
        }
    }
}
