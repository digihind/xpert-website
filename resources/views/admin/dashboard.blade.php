@extends('layouts.admin')

@section('title', 'Dashboard')
@section('eyebrow', 'Overview')
@section('heading', 'Dashboard')

@section('content')
<div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
    @foreach ([
        ['Services', $stats['services'], 'fa-truck', 'admin.services.edit', ['slug' => 'air-freight']],
        ['Blog posts', $stats['posts'], 'fa-newspaper', 'admin.blog.index', []],
        ['Client logos', $stats['clients'], 'fa-handshake', 'admin.cms.clientele', []],
        ['Locations', $stats['locations'], 'fa-location-dot', 'admin.cms.locations', []],
    ] as [$label, $value, $icon, $route, $params])
        <a href="{{ route($route, $params) }}" class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 hover:ring-xpert-red/40 transition">
            <div class="flex items-center justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-xpert-violet text-white">
                    <i class="fa-solid {{ $icon }} text-sm"></i>
                </span>
                <span class="text-2xl font-extrabold text-xpert-ink">{{ $value }}</span>
            </div>
            <p class="mt-3 text-sm font-bold text-slate-600">{{ $label }}</p>
        </a>
    @endforeach
</div>

<div class="mt-4 grid sm:grid-cols-2 xl:grid-cols-5 gap-4">
    @foreach ([
        ['New contact leads', $stats['contact_leads'], 'fa-envelope', 'admin.leads.contact'],
        ['New quote leads', $stats['quote_leads'], 'fa-file-invoice', 'admin.leads.quotes'],
        ['New pickup leads', $stats['pickup_leads'], 'fa-calendar-check', 'admin.leads.pickups'],
        ['New job requests', $stats['job_leads'], 'fa-briefcase', 'admin.leads.jobs'],
        ['New franchise', $stats['franchise_leads'], 'fa-store', 'admin.leads.franchise'],
        ['New fleet join', $stats['fleet_leads'] ?? 0, 'fa-truck', 'admin.leads.fleet'],
    ] as [$label, $value, $icon, $route])
        <a href="{{ route($route) }}" class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 hover:ring-xpert-red/40 transition">
            <div class="flex items-center justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-xpert-red text-white">
                    <i class="fa-solid {{ $icon }} text-sm"></i>
                </span>
                <span class="text-2xl font-extrabold text-xpert-ink">{{ $value }}</span>
            </div>
            <p class="mt-3 text-sm font-bold text-slate-600">{{ $label }}</p>
        </a>
    @endforeach
</div>

<div class="mt-8 rounded-2xl bg-white p-6 ring-1 ring-slate-200">
    <h2 class="text-lg font-extrabold text-xpert-ink">Quick links</h2>
    <div class="mt-4 grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
        <a href="{{ route('admin.leads.contact') }}" class="rounded-xl bg-xpert-slate px-4 py-3 text-sm font-semibold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red transition">Contact leads</a>
        <a href="{{ route('admin.leads.quotes') }}" class="rounded-xl bg-xpert-slate px-4 py-3 text-sm font-semibold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red transition">Quote leads</a>
        <a href="{{ route('admin.leads.pickups') }}" class="rounded-xl bg-xpert-slate px-4 py-3 text-sm font-semibold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red transition">Pickup leads</a>
        <a href="{{ route('admin.leads.jobs') }}" class="rounded-xl bg-xpert-slate px-4 py-3 text-sm font-semibold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red transition">Job requests</a>
        <a href="{{ route('admin.leads.franchise') }}" class="rounded-xl bg-xpert-slate px-4 py-3 text-sm font-semibold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red transition">Franchise requests</a>
        <a href="{{ route('admin.leads.fleet') }}" class="rounded-xl bg-xpert-slate px-4 py-3 text-sm font-semibold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red transition">Fleet join requests</a>
        <a href="{{ route('admin.cms.page', 'home') }}" class="rounded-xl bg-xpert-slate px-4 py-3 text-sm font-semibold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red transition">Edit Home page</a>
        <a href="{{ route('admin.cms.clientele') }}" class="rounded-xl bg-xpert-slate px-4 py-3 text-sm font-semibold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red transition">Manage Clientele</a>
        <a href="{{ route('admin.blog.create') }}" class="rounded-xl bg-xpert-slate px-4 py-3 text-sm font-semibold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red transition">New blog post</a>
    </div>
</div>
@endsection
