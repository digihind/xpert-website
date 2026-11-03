<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsSetting;
use App\Support\AboutPageCms;
use App\Support\AdminNav;
use App\Support\Company;
use App\Support\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CmsPageController extends Controller
{
    public function edit(string $page): View
    {
        $config = AdminNav::cmsPages()[$page] ?? null;
        abort_unless($config, 404);

        $stored = CmsSetting::groupValues($config['group']);
        $defaults = $this->defaults($page);
        $values = array_merge($defaults, $stored);

        foreach (AdminNav::cmsPageFields($page) as $field) {
            $key = $field['key'];
            if (str_ends_with($key, '_json') && is_array($values[$key] ?? null)) {
                $values[$key] = json_encode($values[$key], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }
        }

        return view('admin.cms.page', [
            'page' => $page,
            'config' => $config,
            'values' => $values,
        ]);
    }

    public function update(Request $request, string $page): RedirectResponse
    {
        $config = AdminNav::cmsPages()[$page] ?? null;
        abort_unless($config, 404);

        $rules = [];
        foreach (AdminNav::cmsPageFields($page) as $field) {
            $rules[$field['key']] = ['nullable', 'string'];
        }

        $data = $request->validate($rules);

        foreach ($data as $key => $value) {
            if (! str_ends_with($key, '_json') || ! filled($value)) {
                continue;
            }
            json_decode($value, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withInput()->withErrors([
                    $key => 'Invalid JSON: '.json_last_error_msg(),
                ]);
            }
        }

        AdminNav::saveCmsPage($page, $data);

        return back()->with('success', $config['label'].' saved.');
    }

    /**
     * @return array<string, string>
     */
    private function defaults(string $page): array
    {
        $sections = SiteContent::aboutSections();

        return match ($page) {
            'home' => \App\Support\HomeCms::fieldDefaults(),
            'about' => AboutPageCms::fieldDefaults(),
            'technology' => [
                'technology_title' => $sections['technology']['title'] ?? 'Technology',
                'technology_hero_suffix' => 'that moves freight',
                'technology_eyebrow' => $sections['technology']['eyebrow'] ?? 'About Us',
                'technology_lead' => $sections['technology']['lead'] ?? '',
                'technology_image' => $sections['technology']['image'] ?? 'service-qss.png',
                'technology_overlay_eyebrow' => 'Live product',
                'technology_overlay_text' => 'Client portal · map visibility · secure login',
                'technology_mobile_heading' => $sections['technology']['mobile']['heading'] ?? '',
                'technology_mobile_body' => $sections['technology']['mobile']['body'] ?? '',
                'technology_cta_title' => '',
                'technology_cta_body' => '',
                'technology_cta_label' => '',
            ],
            'management' => [
                'management_title' => $sections['management']['title'] ?? 'Our Management',
                'management_eyebrow' => $sections['management']['eyebrow'] ?? 'About Us',
                'management_lead' => $sections['management']['lead'] ?? '',
                'management_image' => $sections['management']['image'] ?? 'about-operations.png',
                'management_founded' => $sections['management']['founded'] ?? '2015',
                'management_founded_label' => 'Entrepreneurial foundation',
                'management_story_title' => 'From a 2015 start to a multimodal logistics partner',
                'management_story' => $sections['management']['story'] ?? '',
                'management_dir_eyebrow' => 'Directory',
                'management_dir_title' => 'Leadership',
                'management_dir_lead' => 'Two leaders stewarding strategy, operations and the Xpert quality promise.',
                'management_team_eyebrow' => 'People',
                'management_team_title' => 'Our team',
                'management_team_lead' => 'Operations, sales and desk owners across the Xpert network.',
                'management_cta_title' => '',
                'management_cta_body' => '',
                'management_cta_label' => '',
            ],
            'clientele-page' => [
                'clientele_title' => $sections['clientele']['title'] ?? 'Clientele',
                'clientele_eyebrow' => $sections['clientele']['eyebrow'] ?? 'About Us',
                'clientele_lead' => $sections['clientele']['lead'] ?? '',
                'clientele_image' => $sections['clientele']['image'] ?? 'service-multimodal.png',
                'clientele_grid_eyebrow' => 'Partners',
                'clientele_grid_title' => 'Trusted across industries',
                'clientele_featured_label' => 'Featured',
            ],
            'services-index' => [
                'services_title' => 'Logistics services built for plant clocks',
                'services_eyebrow' => 'Our services',
                'services_subtitle' => 'Surface, air, rail, warehousing, packaging, ODC, international and QSS — one network, clear owners, measurable TAT.',
                'services_mission_title' => 'Service failure per million',
                'services_mission_lead' => 'We design lanes for time-sensitive B2B freight. Veterans on our desks know what a missed plant window costs — and plan multimodal options before the exception becomes a crisis.',
                'services_image' => 'service-multimodal.png',
            ],
            'blog-page' => [
                'blog_title' => 'Insights from the Xpert network',
                'blog_eyebrow' => 'Knowledge',
                'blog_lead' => 'Practical notes from operations, quality and network teams — written for enterprise shippers, not brochure readers.',
                'blog_image' => 'about-operations.png',
            ],
            'contact' => [
                'contact_title' => 'Contact Xpert Logistics',
                'contact_eyebrow' => 'Get in touch',
                'contact_lead' => 'Talk to our Jamshedpur desk or regional teams for quotes, pickups and enterprise lane design.',
                'contact_phone' => Company::PHONE,
                'contact_email' => Company::EMAIL_INFO,
                'contact_address' => Company::HQ_ADDRESS,
                'contact_image' => 'about-operations.png',
            ],
            'career' => [
                'career_title' => 'Careers at Xpert',
                'career_eyebrow' => 'Join us',
                'career_lead' => 'Build a career with a Jamshedpur-rooted logistics team that treats every consignment as a plant promise.',
                'career_image' => 'about-operations.png',
                'career_intro_label' => 'Life at Xpert',
                'career_intro_title' => 'Work where plant clocks set the pace',
                'career_intro_p1' => 'We hire people who own SLAs — hub ops, sales, warehouse and QSS desks that speak OEM language and stay calm when a line is waiting on a part.',
                'career_intro_p2' => 'From Jamshedpur HQ to regional corridors, you grow inside a multimodal network with clear SOPs, live visibility tools and a quality bar of <50 SFPM.',
            ],
            'franchise' => [
                'franchise_title' => 'Franchise with us',
                'franchise_eyebrow' => 'Partner',
                'franchise_lead' => 'Bring Xpert Logistics to your city — multimodal products, shared SOPs and a control tower that stays on the line.',
                'franchise_image' => 'service-warehouse.png',
                'franchise_intro_label' => 'Partnership',
                'franchise_intro_title' => 'Extend the Xpert network in your market',
                'franchise_intro_p1' => 'Franchise and associate partners plug into booking, tracking and hub systems — with brand standards, training and shared SOPs from Jamshedpur.',
                'franchise_intro_p2' => 'You run the local desk. We back you with multimodal products, SFPM quality language and a control tower that treats every AWB as a plant promise.',
            ],
            'coverage' => [
                'coverage_title' => 'Our Locations',
                'coverage_eyebrow' => 'Our Network',
                'coverage_lead' => 'Pan-India presence to serve you better.',
                'coverage_image' => 'hero-bg-geometric.png',
                'coverage_section_title' => 'Locations',
                'coverage_section_lead' => 'Pan-India presence to serve you better.',
            ],
            'quote' => [
                'quote_title' => 'Get a Quote',
                'quote_eyebrow' => 'Sales desk',
                'quote_lead' => 'Quick smart quote — enter pincodes, review, and send. We’ll map the right multimodal option to your SLA.',
                'quote_image' => 'service-multimodal.png',
            ],
            'pickup' => [
                'pickup_title' => 'Schedule Pickup',
                'pickup_eyebrow' => 'Operations',
                'pickup_lead' => 'Book a door pickup online — the same desk that runs your lane confirms the slot.',
                'pickup_image' => 'service-surface.png',
                'pickup_intro_title' => 'Ready when your dock is ready',
                'pickup_intro_lead' => 'Share origin pincode, address, preferred date and cargo profile. Ops confirms the window — for ODC or project cargo, call before you book.',
            ],
            'tracking' => [
                'tracking_title' => 'Track Shipments',
                'tracking_eyebrow' => 'Visibility',
                'tracking_lead' => 'Enter your AWB / LR for live milestones — the same status language our control tower uses.',
                'tracking_image' => 'service-qss.png',
            ],
            'footer' => \App\Support\FooterCms::defaults(),
            default => [],
        };
    }
}
