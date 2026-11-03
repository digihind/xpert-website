@php
    $cmsLinks = [
        ['route' => 'admin.cms.page', 'params' => ['page' => 'home'], 'label' => 'Home page', 'match' => 'home', 'icon' => 'fa-house'],
        ['route' => 'admin.cms.page', 'params' => ['page' => 'about'], 'label' => 'About', 'match' => 'about', 'icon' => 'fa-building'],
        ['route' => 'admin.cms.page', 'params' => ['page' => 'technology'], 'label' => 'Technology', 'match' => 'technology', 'icon' => 'fa-microchip'],
        ['route' => 'admin.cms.page', 'params' => ['page' => 'management'], 'label' => 'Our management', 'match' => 'management', 'icon' => 'fa-user-tie'],
        ['route' => 'admin.cms.team', 'params' => [], 'label' => 'Leadership & team', 'match' => null, 'icon' => 'fa-users'],
        ['route' => 'admin.cms.clientele', 'params' => [], 'label' => 'Clientele logos', 'match' => null, 'icon' => 'fa-handshake'],
        ['route' => 'admin.cms.media', 'params' => [], 'label' => 'Media library', 'match' => null, 'icon' => 'fa-images'],
        ['route' => 'admin.cms.page', 'params' => ['page' => 'clientele-page'], 'label' => 'Clientele page', 'match' => 'clientele-page', 'icon' => 'fa-users-rectangle'],
        ['route' => 'admin.cms.locations', 'params' => [], 'label' => 'Our Locations', 'match' => null, 'icon' => 'fa-location-dot'],
        ['route' => 'admin.cms.page', 'params' => ['page' => 'coverage'], 'label' => 'Coverage page', 'match' => 'coverage', 'icon' => 'fa-map'],
        ['route' => 'admin.cms.page', 'params' => ['page' => 'services-index'], 'label' => 'Logistics services', 'match' => 'services-index', 'icon' => 'fa-truck-fast'],
        ['route' => 'admin.cms.page', 'params' => ['page' => 'career'], 'label' => 'Careers page', 'match' => 'career', 'icon' => 'fa-briefcase'],
        ['route' => 'admin.cms.careers', 'params' => [], 'label' => 'Open roles', 'match' => null, 'icon' => 'fa-clipboard-list'],
        ['route' => 'admin.cms.page', 'params' => ['page' => 'franchise'], 'label' => 'Franchise', 'match' => 'franchise', 'icon' => 'fa-store'],
        ['route' => 'admin.cms.page', 'params' => ['page' => 'contact'], 'label' => 'Contact us', 'match' => 'contact', 'icon' => 'fa-envelope'],
        ['route' => 'admin.cms.page', 'params' => ['page' => 'quote'], 'label' => 'Get a Quote', 'match' => 'quote', 'icon' => 'fa-file-invoice'],
        ['route' => 'admin.cms.page', 'params' => ['page' => 'pickup'], 'label' => 'Schedule Pickup', 'match' => 'pickup', 'icon' => 'fa-calendar-check'],
        ['route' => 'admin.cms.page', 'params' => ['page' => 'tracking'], 'label' => 'Track & Trace', 'match' => 'tracking', 'icon' => 'fa-location-crosshairs'],
        ['route' => 'admin.cms.page', 'params' => ['page' => 'footer'], 'label' => 'Footer settings', 'match' => 'footer', 'icon' => 'fa-shoe-prints'],
        ['route' => 'admin.cms.footer.menus', 'params' => [], 'label' => 'Footer menus', 'match' => null, 'icon' => 'fa-sitemap'],
        ['route' => 'admin.cms.pages.index', 'params' => [], 'label' => 'All legal pages', 'match' => null, 'icon' => 'fa-file-contract'],
    ];

    $legalPageLinks = [
        ['slug' => 'privacy-policy', 'label' => 'Privacy Policy', 'icon' => 'fa-user-shield'],
        ['slug' => 'terms-of-service', 'label' => 'Terms & Conditions', 'icon' => 'fa-scale-balanced'],
        ['slug' => 'banned-items', 'label' => 'Banned / Dangerous Goods', 'icon' => 'fa-ban'],
    ];
    $legalPagesBySlug = \App\Models\SitePage::query()
        ->whereIn('slug', collect($legalPageLinks)->pluck('slug'))
        ->get()
        ->keyBy('slug');

    $listLinks = [
        ['group' => 'home', 'section' => 'why_cards', 'label' => 'Home — Why cards', 'icon' => 'fa-shield-halved'],
        ['group' => 'home', 'section' => 'challenge_pains', 'label' => 'Home — Pains', 'icon' => 'fa-triangle-exclamation'],
        ['group' => 'home', 'section' => 'challenge_solutions', 'label' => 'Home — Solutions', 'icon' => 'fa-circle-check'],
        ['group' => 'home', 'section' => 'stats', 'label' => 'Home — Stats', 'icon' => 'fa-chart-simple'],
        ['group' => 'about', 'section' => 'modes', 'label' => 'About — Modes', 'icon' => 'fa-layer-group'],
        ['group' => 'about', 'section' => 'journey', 'label' => 'About — Journey', 'icon' => 'fa-route'],
        ['group' => 'technology', 'section' => 'platforms', 'label' => 'Tech — Platforms', 'icon' => 'fa-cubes'],
        ['group' => 'technology', 'section' => 'products', 'label' => 'Tech — Products', 'icon' => 'fa-desktop'],
        ['group' => 'career', 'section' => 'pillars', 'label' => 'Career — Pillars', 'icon' => 'fa-columns'],
        ['group' => 'franchise', 'section' => 'benefits', 'label' => 'Franchise — Benefits', 'icon' => 'fa-handshake'],
    ];

    $serviceLinks = [
        ['slug' => 'air-freight', 'label' => 'Air Freight', 'icon' => 'fa-plane'],
        ['slug' => 'rail-freight', 'label' => 'Rail Freight', 'icon' => 'fa-train'],
        ['slug' => 'surface-freight', 'label' => 'Surface Freight', 'icon' => 'fa-truck'],
        ['slug' => 'warehousing', 'label' => 'Warehousing', 'icon' => 'fa-warehouse'],
        ['slug' => 'innovative-packaging', 'label' => 'Innovative Packaging Solutions Hub', 'icon' => 'fa-box-open'],
        ['slug' => 'odc-cargo', 'label' => 'Over Dimensional Cargo', 'icon' => 'fa-trailer'],
        ['slug' => 'international', 'label' => 'International', 'icon' => 'fa-globe'],
        ['slug' => 'express-cargo-qss', 'label' => 'QSS — 6 Hrs Service', 'icon' => 'fa-bolt'],
    ];

    $page = request()->route('page');
    $serviceSlug = request()->route('slug');
    $contentGroup = request()->route('group');
    $contentSection = request()->route('section');
    $blogPosts = \App\Models\NewsPost::query()
        ->orderByDesc('published_at')
        ->orderByDesc('updated_at')
        ->limit(40)
        ->get(['id', 'title', 'slug', 'is_published']);
    $blogPostParam = request()->route('blog');
@endphp

<aside
    class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col bg-xpert-ink text-white shadow-xl lg:translate-x-0 transition"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5">
        <img src="{{ asset('images/logo/xpert-logo.png') }}" alt="Xpert" class="h-9 brightness-0 invert">
        <div class="min-w-0">
            <p class="text-sm font-extrabold truncate">Admin CMS</p>
            <p class="text-[10px] uppercase tracking-wider text-white/50">Xpert Logistics</p>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5 text-sm">
        <a href="{{ route('admin.dashboard') }}"
           @class([
               'flex items-center gap-2.5 rounded-lg px-3 py-2.5 font-semibold transition',
               'bg-xpert-red text-white' => request()->routeIs('admin.dashboard'),
               'text-white/80 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.dashboard'),
           ])>
            <i class="fa-solid fa-gauge-high w-4 text-center text-xs opacity-90"></i>
            Dashboard
        </a>

        <a href="{{ route('admin.settings.mail') }}"
           @class([
               'flex items-center gap-2.5 rounded-lg px-3 py-2.5 font-semibold transition',
               'bg-xpert-red text-white' => request()->routeIs('admin.settings.mail*'),
               'text-white/80 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.settings.mail*'),
           ])>
            <i class="fa-solid fa-envelope-circle-check w-4 text-center text-xs opacity-90"></i>
            Mail settings
        </a>

        <div x-data="{ open: {{ request()->routeIs('admin.leads.*') ? 'true' : 'false' }} }">
            <button type="button" @click="open = !open" class="flex w-full items-center justify-between rounded-lg px-3 py-2 font-bold uppercase tracking-wider text-[11px] text-white/50 hover:text-white">
                <span class="inline-flex items-center gap-2">
                    <i class="fa-solid fa-inbox w-3.5 text-center text-[10px]"></i>
                    Leads
                </span>
                <i class="fa-solid fa-chevron-down text-[10px] transition" :class="open && 'rotate-180'"></i>
            </button>
            <div x-show="open" x-cloak class="mt-1 space-y-0.5">
                <a href="{{ route('admin.leads.contact') }}"
                   @class([
                       'flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 transition',
                       'bg-white/15 text-white font-semibold' => request()->routeIs('admin.leads.contact'),
                       'text-white/70 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.leads.contact'),
                   ])>
                    <i class="fa-solid fa-envelope w-4 text-center text-xs opacity-80"></i>
                    <span>Contact</span>
                    @php $contactNew = \App\Models\Inquiry::query()->where('type', '!=', 'quote')->where('status', 'new')->count(); @endphp
                    @if ($contactNew > 0)
                        <span class="ml-auto rounded-full bg-xpert-red px-1.5 py-0.5 text-[10px] font-bold">{{ $contactNew }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.leads.quotes') }}"
                   @class([
                       'flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 transition',
                       'bg-white/15 text-white font-semibold' => request()->routeIs('admin.leads.quotes'),
                       'text-white/70 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.leads.quotes'),
                   ])>
                    <i class="fa-solid fa-file-invoice w-4 text-center text-xs opacity-80"></i>
                    <span>Get Quote</span>
                    @php $quoteNew = \App\Models\Inquiry::query()->where('type', 'quote')->where('status', 'new')->count(); @endphp
                    @if ($quoteNew > 0)
                        <span class="ml-auto rounded-full bg-xpert-red px-1.5 py-0.5 text-[10px] font-bold">{{ $quoteNew }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.leads.pickups') }}"
                   @class([
                       'flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 transition',
                       'bg-white/15 text-white font-semibold' => request()->routeIs('admin.leads.pickups*'),
                       'text-white/70 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.leads.pickups*'),
                   ])>
                    <i class="fa-solid fa-calendar-check w-4 text-center text-xs opacity-80"></i>
                    <span>Schedule Pickup</span>
                    @php $pickupNew = \App\Models\PickupRequest::query()->where('status', 'new')->count(); @endphp
                    @if ($pickupNew > 0)
                        <span class="ml-auto rounded-full bg-xpert-red px-1.5 py-0.5 text-[10px] font-bold">{{ $pickupNew }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.leads.jobs') }}"
                   @class([
                       'flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 transition',
                       'bg-white/15 text-white font-semibold' => request()->routeIs('admin.leads.jobs*'),
                       'text-white/70 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.leads.jobs*'),
                   ])>
                    <i class="fa-solid fa-briefcase w-4 text-center text-xs opacity-80"></i>
                    <span>Job requests</span>
                    @php $jobNew = \App\Models\JobApplication::query()->where('status', 'new')->count(); @endphp
                    @if ($jobNew > 0)
                        <span class="ml-auto rounded-full bg-xpert-red px-1.5 py-0.5 text-[10px] font-bold">{{ $jobNew }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.leads.franchise') }}"
                   @class([
                       'flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 transition',
                       'bg-white/15 text-white font-semibold' => request()->routeIs('admin.leads.franchise*'),
                       'text-white/70 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.leads.franchise*'),
                   ])>
                    <i class="fa-solid fa-store w-4 text-center text-xs opacity-80"></i>
                    <span>Franchise requests</span>
                    @php $franchiseNew = \App\Models\FranchiseApplication::query()->where('status', 'new')->count(); @endphp
                    @if ($franchiseNew > 0)
                        <span class="ml-auto rounded-full bg-xpert-red px-1.5 py-0.5 text-[10px] font-bold">{{ $franchiseNew }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.leads.fleet') }}"
                   @class([
                       'flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 transition',
                       'bg-white/15 text-white font-semibold' => request()->routeIs('admin.leads.fleet*'),
                       'text-white/70 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.leads.fleet*'),
                   ])>
                    <i class="fa-solid fa-truck w-4 text-center text-xs opacity-80"></i>
                    <span>Fleet join requests</span>
                    @php $fleetNew = \App\Models\FleetApplication::query()->where('status', 'new')->count(); @endphp
                    @if ($fleetNew > 0)
                        <span class="ml-auto rounded-full bg-xpert-red px-1.5 py-0.5 text-[10px] font-bold">{{ $fleetNew }}</span>
                    @endif
                </a>
            </div>
        </div>

        <div x-data="{ open: {{ request()->routeIs('admin.cms.*') && ! request()->routeIs('admin.cms.content.*') ? 'true' : 'false' }} }">
            <button type="button" @click="open = !open" class="flex w-full items-center justify-between rounded-lg px-3 py-2 font-bold uppercase tracking-wider text-[11px] text-white/50 hover:text-white">
                <span class="inline-flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square w-3.5 text-center text-[10px]"></i>
                    CMS pages
                </span>
                <i class="fa-solid fa-chevron-down text-[10px] transition" :class="open && 'rotate-180'"></i>
            </button>
            <div x-show="open" x-cloak class="mt-1 space-y-0.5">
                @foreach ($cmsLinks as $link)
                    @php
                        $active = match ($link['route']) {
                            'admin.cms.clientele' => request()->routeIs('admin.cms.clientele*'),
                            'admin.cms.media' => request()->routeIs('admin.cms.media*'),
                            'admin.cms.locations' => request()->routeIs('admin.cms.locations*'),
                            'admin.cms.team' => request()->routeIs('admin.cms.team*'),
                            'admin.cms.careers' => request()->routeIs('admin.cms.careers*'),
                            'admin.cms.footer.menus' => request()->routeIs('admin.cms.footer.*'),
                            'admin.cms.pages.index' => request()->routeIs('admin.cms.pages.index') || request()->routeIs('admin.cms.pages.create'),
                            'admin.cms.pages.edit' => false,
                            default => $page === ($link['match'] ?? null),
                        };
                    @endphp
                    <a href="{{ route($link['route'], $link['params']) }}"
                       @class([
                           'flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 transition',
                           'bg-white/15 text-white font-semibold' => $active,
                           'text-white/70 hover:bg-white/10 hover:text-white' => ! $active,
                       ])>
                        <i class="fa-solid {{ $link['icon'] }} w-4 text-center text-xs opacity-80"></i>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach

                <p class="px-4 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-white/35">Legal pages</p>
                @foreach ($legalPageLinks as $legal)
                    @php
                        $legalPage = $legalPagesBySlug->get($legal['slug']);
                        $legalActive = $legalPage
                            && request()->routeIs('admin.cms.pages.edit')
                            && (string) optional(request()->route('page'))->slug === $legal['slug'];
                    @endphp
                    @if ($legalPage)
                        <a href="{{ route('admin.cms.pages.edit', $legalPage) }}"
                           @class([
                               'flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 transition',
                               'bg-white/15 text-white font-semibold' => $legalActive,
                               'text-white/70 hover:bg-white/10 hover:text-white' => ! $legalActive,
                           ])>
                            <i class="fa-solid {{ $legal['icon'] }} w-4 text-center text-xs opacity-80"></i>
                            <span>{{ $legal['label'] }}</span>
                        </a>
                    @else
                        <a href="{{ route('admin.cms.pages.create') }}?slug={{ $legal['slug'] }}&title={{ urlencode($legal['label']) }}"
                           class="flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 text-white/50 hover:bg-white/10 hover:text-white transition">
                            <i class="fa-solid {{ $legal['icon'] }} w-4 text-center text-xs opacity-80"></i>
                            <span>{{ $legal['label'] }} <span class="text-[10px]">(add)</span></span>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        <div x-data="{ open: {{ request()->routeIs('admin.cms.content.*') ? 'true' : 'false' }} }">
            <button type="button" @click="open = !open" class="flex w-full items-center justify-between rounded-lg px-3 py-2 font-bold uppercase tracking-wider text-[11px] text-white/50 hover:text-white">
                <span class="inline-flex items-center gap-2">
                    <i class="fa-solid fa-list-ul w-3.5 text-center text-[10px]"></i>
                    Content lists
                </span>
                <i class="fa-solid fa-chevron-down text-[10px] transition" :class="open && 'rotate-180'"></i>
            </button>
            <div x-show="open" x-cloak class="mt-1 space-y-0.5">
                @foreach ($listLinks as $link)
                    @php
                        $active = $contentGroup === $link['group'] && $contentSection === $link['section'];
                    @endphp
                    <a href="{{ route('admin.cms.content.blocks', [$link['group'], $link['section']]) }}"
                       @class([
                           'flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 transition',
                           'bg-white/15 text-white font-semibold' => $active,
                           'text-white/70 hover:bg-white/10 hover:text-white' => ! $active,
                       ])>
                        <i class="fa-solid {{ $link['icon'] }} w-4 text-center text-xs opacity-80"></i>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div x-data="{ open: {{ request()->routeIs('admin.services.*') ? 'true' : 'false' }} }">
            <button type="button" @click="open = !open" class="flex w-full items-center justify-between rounded-lg px-3 py-2 font-bold uppercase tracking-wider text-[11px] text-white/50 hover:text-white">
                <span class="inline-flex items-center gap-2">
                    <i class="fa-solid fa-boxes-stacked w-3.5 text-center text-[10px]"></i>
                    Services
                </span>
                <i class="fa-solid fa-chevron-down text-[10px] transition" :class="open && 'rotate-180'"></i>
            </button>
            <div x-show="open" x-cloak class="mt-1 space-y-0.5">
                @foreach ($serviceLinks as $link)
                    <a href="{{ route('admin.services.edit', $link['slug']) }}"
                       @class([
                           'flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 transition',
                           'bg-white/15 text-white font-semibold' => $serviceSlug === $link['slug'],
                           'text-white/70 hover:bg-white/10 hover:text-white' => $serviceSlug !== $link['slug'],
                       ])>
                        <i class="fa-solid {{ $link['icon'] }} w-4 text-center text-xs opacity-80"></i>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div x-data="{ open: {{ request()->routeIs('admin.blog.*') || $page === 'blog-page' ? 'true' : 'false' }} }">
            <button type="button" @click="open = !open" class="flex w-full items-center justify-between rounded-lg px-3 py-2 font-bold uppercase tracking-wider text-[11px] text-white/50 hover:text-white">
                <span class="inline-flex items-center gap-2">
                    <i class="fa-solid fa-newspaper w-3.5 text-center text-[10px]"></i>
                    Blog
                </span>
                <i class="fa-solid fa-chevron-down text-[10px] transition" :class="open && 'rotate-180'"></i>
            </button>
            <div x-show="open" x-cloak class="mt-1 space-y-0.5">
                <a href="{{ route('admin.blog.index') }}"
                   @class([
                       'flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 transition',
                       'bg-white/15 text-white font-semibold' => request()->routeIs('admin.blog.index'),
                       'text-white/70 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.blog.index'),
                   ])>
                    <i class="fa-solid fa-table-list w-4 text-center text-xs opacity-80"></i>
                    <span>All posts</span>
                </a>
                <a href="{{ route('admin.blog.create') }}"
                   @class([
                       'flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 transition',
                       'bg-white/15 text-white font-semibold' => request()->routeIs('admin.blog.create'),
                       'text-white/70 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.blog.create'),
                   ])>
                    <i class="fa-solid fa-plus w-4 text-center text-xs opacity-80"></i>
                    <span>New post</span>
                </a>
                <a href="{{ route('admin.cms.page', 'blog-page') }}"
                   @class([
                       'flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 transition',
                       'bg-white/15 text-white font-semibold' => $page === 'blog-page',
                       'text-white/70 hover:bg-white/10 hover:text-white' => $page !== 'blog-page',
                   ])>
                    <i class="fa-solid fa-window-maximize w-4 text-center text-xs opacity-80"></i>
                    <span>Blog page</span>
                </a>
                @if ($blogPosts->isNotEmpty())
                    <p class="px-4 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-white/35">Posts</p>
                    @foreach ($blogPosts as $post)
                        @php
                            $postActive = $blogPostParam && (string) $blogPostParam->getKey() === (string) $post->id;
                        @endphp
                        <a href="{{ route('admin.blog.edit', $post) }}"
                           @class([
                               'flex items-center gap-2.5 rounded-lg px-3 py-2 pl-4 transition',
                               'bg-white/15 text-white font-semibold' => $postActive,
                               'text-white/70 hover:bg-white/10 hover:text-white' => ! $postActive,
                           ])
                           title="{{ $post->title }}">
                            <i class="fa-solid {{ $post->is_published ? 'fa-file-lines' : 'fa-file' }} w-4 text-center text-xs opacity-80"></i>
                            <span class="truncate">{{ $post->title }}</span>
                        </a>
                    @endforeach
                @endif
            </div>
        </div>
    </nav>

    <div class="border-t border-white/10 p-4">
        <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2 text-xs font-semibold text-white/60 hover:text-white transition">
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
            View website
        </a>
    </div>
</aside>
