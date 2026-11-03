<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Service;
use App\Support\CmsContent;
use App\Support\FormSpamGuard;
use App\Support\LeadMailer;
use App\Support\MathCaptcha;
use App\Support\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function services(): View
    {
        $services = collect(CmsContent::publishedServices());
        $catalog = $services->keyBy('slug')->map(fn ($s) => (array) $s)->all();
        $page = CmsContent::servicesIndex();

        return view('pages.services', [
            'services' => $services,
            'catalog' => $catalog,
            'page' => $page,
        ]);
    }

    public function serviceShow(string $slug): View|RedirectResponse
    {
        if ($slug === 'multimodal') {
            return redirect()->route('services.index');
        }

        $service = CmsContent::service($slug);
        abort_unless($service, 404);

        $related = collect(CmsContent::publishedServices())
            ->reject(fn ($item) => $item->slug === $slug)
            ->take(3)
            ->values();

        return view('pages.service-show', [
            'service' => $service,
            'related' => $related,
        ]);
    }

    public function coverage(): View
    {
        return view('pages.coverage', [
            'offices' => CmsContent::locations(),
            'page' => CmsContent::coverage(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'page' => CmsContent::about(),
            'keyFacts' => CmsContent::aboutKeyFacts(),
        ]);
    }

    public function aboutSection(string $section): View
    {
        $content = CmsContent::aboutSection($section);

        $view = match ($section) {
            'technology' => 'pages.about-technology',
            'management' => 'pages.about-management',
            default => 'pages.about-section',
        };

        return view($view, [
            'section' => $section,
            'content' => $content,
            'title' => $content['title'],
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'page' => CmsContent::contact(),
        ]);
    }

    public function blog(): View
    {
        $posts = CmsContent::blogPosts();
        $tags = collect($posts)->pluck('tag')->unique()->values()->all();

        return view('pages.blog', [
            'posts' => $posts,
            'tags' => $tags,
            'page' => CmsContent::blogPage(),
        ]);
    }

    public function blogShow(string $slug): View
    {
        $post = CmsContent::blogPost($slug);
        abort_unless($post, 404);

        $related = collect(CmsContent::blogPosts())
            ->reject(fn (array $item) => $item['slug'] === $slug)
            ->take(3)
            ->values()
            ->all();

        return view('pages.blog-show', [
            'post' => $post,
            'related' => $related,
            'page' => CmsContent::blogPage(),
        ]);
    }

    public function career(): View
    {
        return view('pages.career', [
            'page' => CmsContent::career(),
            'openings' => CmsContent::careerOpenings(),
        ]);
    }

    public function franchise(): View
    {
        return view('pages.franchise', [
            'page' => CmsContent::franchise(),
        ]);
    }

    public function fleetJoin(): View
    {
        return view('pages.fleet-join');
    }

    public function quote(): View
    {
        return view('pages.quote', [
            'page' => CmsContent::quote(),
        ]);
    }

    public function pickup(): View
    {
        return view('pages.pickup', [
            'page' => CmsContent::pickup(),
        ]);
    }

    public function trackingPage(): View
    {
        return view('pages.tracking-landing', [
            'page' => CmsContent::tracking(),
            'initialAwb' => null,
        ]);
    }

    public function bannedItems(): View|\Illuminate\Http\RedirectResponse
    {
        $cms = \App\Models\SitePage::query()->where('slug', 'banned-items')->where('is_published', true)->first();
        if ($cms) {
            return redirect()->route('pages.show', $cms->slug);
        }

        return view('pages.banned-items', [
            'items' => SiteContent::bannedItems(),
        ]);
    }

    public function privacy(): View|\Illuminate\Http\RedirectResponse
    {
        $cms = \App\Models\SitePage::query()->where('slug', 'privacy-policy')->where('is_published', true)->first();
        if ($cms) {
            return redirect()->route('pages.show', $cms->slug);
        }

        return view('pages.legal', [
            'title' => 'Privacy Policy',
            'updated' => '1 August 2026',
            'kind' => 'privacy',
        ]);
    }

    public function terms(): View|\Illuminate\Http\RedirectResponse
    {
        $cms = \App\Models\SitePage::query()->where('slug', 'terms-of-service')->where('is_published', true)->first();
        if ($cms) {
            return redirect()->route('pages.show', $cms->slug);
        }

        return view('pages.legal', [
            'title' => 'Terms & Conditions',
            'updated' => '1 August 2026',
            'kind' => 'terms',
        ]);
    }

    public function sitePage(string $slug): View
    {
        $page = \App\Models\SitePage::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('pages.site-page', [
            'page' => $page,
        ]);
    }

    public function contactStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'contact_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'company_name' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:2000'],
            'type' => ['nullable', 'in:quote,general,franchise,support'],
            'origin_city' => ['nullable', 'string', 'max:120'],
            'destination_city' => ['nullable', 'string', 'max:120'],
            'origin_state' => ['nullable', 'string', 'max:120'],
            'destination_state' => ['nullable', 'string', 'max:120'],
            'origin_pincode' => ['nullable', 'string', 'max:10'],
            'destination_pincode' => ['nullable', 'string', 'max:10'],
            'service_interest' => ['nullable', 'string', 'max:120'],
            'approx_weight_kg' => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'packages' => ['nullable', 'string', 'max:40'],
            'dimensions' => ['nullable', 'string', 'max:120'],
            'pickup_date' => ['nullable', 'date'],
            ...MathCaptcha::rules(),
            ...FormSpamGuard::rules(),
        ], array_merge(MathCaptcha::messages(), FormSpamGuard::messages()));

        MathCaptcha::assertValid($request->input('captcha_answer'));
        FormSpamGuard::assertClean($request, 'contact');

        $type = $validated['type'] ?? 'general';
        $message = trim((string) ($validated['message'] ?? ''));

        if ($type === 'quote') {
            $request->validate([
                'origin_pincode' => ['required', 'digits:6', 'regex:/^[1-9][0-9]{5}$/'],
                'destination_pincode' => ['required', 'digits:6', 'regex:/^[1-9][0-9]{5}$/', 'different:origin_pincode'],
                'origin_city' => ['required', 'string', 'max:120'],
                'destination_city' => ['required', 'string', 'max:120'],
                'origin_state' => ['nullable', 'string', 'max:120'],
                'destination_state' => ['nullable', 'string', 'max:120'],
                'service_interest' => ['required', 'string', 'max:120'],
                'phone' => ['required', 'string', 'max:20'],
            ]);

            $originLabel = $validated['origin_city']
                .(! empty($validated['origin_state']) ? ', '.$validated['origin_state'] : '')
                .' ('.$validated['origin_pincode'].')';
            $destLabel = $validated['destination_city']
                .(! empty($validated['destination_state']) ? ', '.$validated['destination_state'] : '')
                .' ('.$validated['destination_pincode'].')';

            $lines = [
                'Origin: '.$originLabel,
                'Destination: '.$destLabel,
                'Service: '.$validated['service_interest'],
            ];
            if (! empty($validated['approx_weight_kg'])) {
                $lines[] = 'Approx weight (kg): '.$validated['approx_weight_kg'];
            }
            if (! empty($validated['pickup_date'])) {
                $lines[] = 'Preferred pickup: '.$validated['pickup_date'];
            }
            if ($message !== '') {
                $lines[] = 'Notes: '.$message;
            }
            $message = implode("\n", $lines);

            // Map UI labels to DB enum; keep full label in message above
            $validated['service_interest'] = match (true) {
                str_contains(strtolower($validated['service_interest']), 'ftl') && ! str_contains(strtolower($validated['service_interest']), 'ltl')
                    && ! str_contains(strtolower($validated['service_interest']), 'ptl') => 'ftl',
                str_contains(strtolower($validated['service_interest']), 'ltl')
                    || str_contains(strtolower($validated['service_interest']), 'ptl') => 'ltl',
                str_contains(strtolower($validated['service_interest']), 'qss')
                    || str_contains(strtolower($validated['service_interest']), 'express') => 'express',
                str_contains(strtolower($validated['service_interest']), 'air') => 'air',
                str_contains(strtolower($validated['service_interest']), 'rail') => 'rail',
                str_contains(strtolower($validated['service_interest']), 'warehous') => 'warehousing',
                str_contains(strtolower($validated['service_interest']), 'odc') => 'odc',
                default => 'other',
            };
        }

        if ($message === '') {
            return back()->withErrors(['message' => 'Please add shipment details or a message.'])->withInput();
        }

        $inquiry = Inquiry::create([
            'contact_name' => $validated['contact_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company_name' => $validated['company_name'] ?? null,
            'type' => $type,
            'origin_pincode' => $validated['origin_pincode'] ?? null,
            'destination_pincode' => $validated['destination_pincode'] ?? null,
            'service_interest' => $validated['service_interest'] ?? null,
            'approx_weight_kg' => $validated['approx_weight_kg'] ?? null,
            'message' => $message,
            'reference_no' => 'INQ-'.strtoupper(Str::random(8)),
            'status' => 'new',
        ]);

        LeadMailer::sendForInquiry($inquiry);

        return back()->with('success', $type === 'quote'
            ? 'Thank you. Your quote request has been received — our sales desk will respond shortly.'
            : 'Thank you. Your inquiry has been received.');
    }
}
