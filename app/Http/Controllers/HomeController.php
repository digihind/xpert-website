<?php

namespace App\Http\Controllers;

use App\Models\ClientLogo;
use App\Models\Service;
use App\Support\CmsContent;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $services = Service::query()
            ->where('is_published', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->get();

        if ($services->isEmpty()) {
            $services = collect(CmsContent::publishedServices())
                ->take(8)
                ->map(fn ($s) => (object) [
                    'slug' => $s->slug,
                    'title' => $s->title,
                    'excerpt' => $s->excerpt ?? '',
                    'icon' => $s->icon ?? 'fa-truck',
                ]);
        }

        $clientLogos = ClientLogo::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->get();

        if ($clientLogos->isEmpty()) {
            $clientLogos = ClientLogo::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->limit(24)
                ->get();
        }

        if ($clientLogos->isEmpty()) {
            $clientLogos = Collection::make(\App\Support\SiteContent::featuredClientele())
                ->map(fn (array $row) => (object) [
                    'name' => $row['name'],
                    'logo_path' => $row['logo'],
                ]);
        }

        $home = CmsContent::home();

        return view('pages.home', [
            'home' => $home,
            'heroTitle' => $home['hero']['title'],
            'heroSubtitle' => $home['hero']['subtitle'],
            'partnersHeading' => $home['partners']['heading'],
            'partnersSubheading' => $home['partners']['subheading'],
            'services' => $services,
            'clientLogos' => $clientLogos,
        ]);
    }
}
