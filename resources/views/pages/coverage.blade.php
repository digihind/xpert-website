@php
    use App\Support\Company;
    use App\Support\IndiaMap;
    use App\Support\MediaUrl;

    $officesList = collect($offices)->values();
    $hq = $officesList->first(fn ($o) => ! empty($o['is_hq']))
        ?? $officesList->first(fn ($o) => strcasecmp((string) ($o['city'] ?? ''), 'Jamshedpur') === 0);
    $hqPoint = $hq['map'] ?? IndiaMap::pointForCity('Jamshedpur');

    $mapOffices = $officesList->map(function (array $office, int $i) {
        $phone = trim((string) ($office['phone'] ?? ''));
        $email = trim((string) ($office['email'] ?? ''));
        $pt = $office['map'] ?? null;

        return [
            'i' => $i,
            'city' => $office['city'] ?? '',
            'role' => $office['role'] ?? '',
            'address' => $office['address'] ?? '',
            'phone' => $phone !== '' ? $phone : null,
            'email' => $email !== '' ? $email : null,
            'phoneHref' => $phone !== '' ? 'tel:'.preg_replace('/[^\d+]/', '', $phone) : null,
            'image' => MediaUrl::url($office['image'] ?? null, 'images/graphics/about-operations.png'),
            'is_hq' => ! empty($office['is_hq']),
            'x' => $pt['x'] ?? null,
            'y' => $pt['y'] ?? null,
        ];
    })->values();
@endphp
@extends('layouts.app')

@section('title', $page['title'] ?? 'Our Locations')
@section('meta_description', Company::NAME.' locations — Head Office Jamshedpur and regional offices across India.')

@section('content')
<x-inner-hero
    :title="$page['title'] ?? 'Our Locations'"
    :eyebrow="$page['eyebrow'] ?? 'Our Network'"
    :subtitle="$page['lead'] ?? 'Pan-India presence to serve you better.'"
    :image="$page['image'] ?? 'hero-bg-geometric.png'"
/>

<section
    class="py-14 lg:py-16 bg-white relative overflow-hidden"
    x-data="{
        active: null,
        offices: {{ Js::from($mapOffices) }},
        get current() {
            return this.active === null ? null : (this.offices[this.active] || null);
        },
        popupStyle() {
            const o = this.current;
            if (!o || o.x === null || o.y === null) return { display: 'none' };
            const left = (o.x / {{ IndiaMap::VIEW_W }}) * 100;
            const top = (o.y / {{ IndiaMap::VIEW_H }}) * 100;
            const flipX = left > 62;
            const flipY = top < 28;
            return {
                left: left + '%',
                top: top + '%',
                transform: `translate(${flipX ? '-100%' : '0'}, ${flipY ? '12px' : 'calc(-100% - 14px)'})`,
            };
        }
    }"
>
    <div class="pointer-events-none absolute inset-0 opacity-[0.35]" aria-hidden="true"
         style="background-image: radial-gradient(circle at 85% 20%, rgba(229,46,61,0.08), transparent 40%), radial-gradient(circle at 10% 80%, rgba(58,16,59,0.06), transparent 45%);"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading
            eyebrow="Our"
            :title="$page['section_title'] ?? 'Locations'"
            :lead="$page['section_lead'] ?? 'Pan-India presence to serve you better.'"
        />

        <div class="mt-10 grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            {{-- Location cards --}}
            <div class="lg:col-span-5 space-y-3 max-h-[38rem] lg:max-h-[42rem] overflow-y-auto pe-1 network-loc-scroll">
                @foreach ($officesList as $i => $office)
                    @php
                        $phone = trim((string) ($office['phone'] ?? ''));
                        $email = trim((string) ($office['email'] ?? ''));
                        $phoneHref = $phone !== '' ? 'tel:'.preg_replace('/[^\d+]/', '', $phone) : null;
                        $isHq = ! empty($office['is_hq']);
                    @endphp
                    <article
                        id="loc-{{ $i }}"
                        @mouseenter="active = {{ $i }}"
                        @mouseleave="active = null"
                        @click="active = {{ $i }}"
                        :class="active === {{ $i }} ? 'ring-xpert-red/45 shadow-md shadow-xpert-red/10' : 'ring-slate-200 hover:ring-xpert-red/30'"
                        class="rounded-2xl bg-white p-5 ring-1 transition cursor-default"
                    >
                        <div class="flex items-start gap-3">
                            <span @class([
                                'mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-sm',
                                'bg-xpert-red text-white' => $isHq,
                                'bg-xpert-red/10 text-xpert-red' => ! $isHq,
                            ])>
                                <i class="fa-solid {{ $isHq ? 'fa-building' : 'fa-location-dot' }}"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base font-extrabold text-xpert-ink leading-tight">{{ $office['city'] }}</h3>
                                    @if ($isHq)
                                        <span class="rounded-full bg-xpert-violet/10 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-xpert-violet">HQ</span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-sm text-slate-500">{{ $office['role'] }}</p>
                            </div>
                        </div>

                        @if (! empty($office['address']))
                            <p class="mt-3 text-sm text-slate-600 leading-relaxed">{{ $office['address'] }}</p>
                        @endif

                        @if ($phone !== '' || $email !== '')
                            <div class="mt-4 flex flex-wrap gap-x-4 gap-y-2">
                                @if ($phone !== '')
                                    <a href="{{ $phoneHref }}" class="inline-flex items-center gap-2 text-sm font-bold text-xpert-red hover:underline">
                                        <i class="fa-solid fa-phone text-xs" aria-hidden="true"></i>
                                        <span>{{ $phone }}</span>
                                    </a>
                                @endif
                                @if ($email !== '')
                                    <a href="mailto:{{ $email }}" class="inline-flex items-center gap-2 text-sm font-bold text-xpert-violet hover:text-xpert-red hover:underline transition">
                                        <i class="fa-solid fa-envelope text-xs" aria-hidden="true"></i>
                                        <span class="truncate max-w-[14rem]">{{ $email }}</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>

            {{-- India map --}}
            <div class="lg:col-span-7 lg:sticky lg:top-28">
                <div class="network-map relative rounded-3xl bg-gradient-to-br from-xpert-slate via-white to-xpert-muted/80 p-4 sm:p-6 ring-1 ring-slate-200 shadow-[0_24px_60px_-36px_rgba(58,16,59,0.35)] overflow-visible">
                    <div class="flex items-center justify-between gap-3 mb-3 px-1">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-xpert-red">Network map</p>
                            <p class="mt-1 text-sm font-semibold text-slate-600">Hover a pin for office details</p>
                        </div>
                        <div class="hidden sm:flex items-center gap-3 text-[11px] font-semibold text-slate-500">
                            <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-xpert-red"></span> HQ</span>
                            <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-xpert-violet"></span> Branch</span>
                        </div>
                    </div>

                    <div class="network-map__stage relative mx-auto w-full max-w-xl">
                        <svg
                            class="network-map__svg relative z-0 mx-auto w-full"
                            viewBox="0 0 {{ IndiaMap::VIEW_W }} {{ IndiaMap::VIEW_H }}"
                            role="img"
                            aria-label="India map showing Xpert Logistics branches connected from Jamshedpur"
                        >
                            <defs>
                                <linearGradient id="indiaFill" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#d7e8cf"/>
                                    <stop offset="100%" stop-color="#c3d9b8"/>
                                </linearGradient>
                                <filter id="softGlow" x="-40%" y="-40%" width="180%" height="180%">
                                    <feGaussianBlur stdDeviation="3" result="blur"/>
                                    <feMerge>
                                        <feMergeNode in="blur"/>
                                        <feMergeNode in="SourceGraphic"/>
                                    </feMerge>
                                </filter>
                            </defs>

                            <path
                                d="{{ IndiaMap::outlinePath() }}"
                                fill="url(#indiaFill)"
                                stroke="none"
                                fill-rule="evenodd"
                                class="network-map__land"
                            />

                            <g class="network-map__states" aria-hidden="true">
                                @foreach (IndiaMap::statePaths() as $state)
                                    <path
                                        d="{{ $state['d'] }}"
                                        fill="#cfe3c6"
                                        stroke="#ffffff"
                                        stroke-width="1.15"
                                        stroke-linejoin="round"
                                        class="network-map__state"
                                    >
                                        <title>{{ $state['name'] }}</title>
                                    </path>
                                @endforeach
                            </g>

                            <path
                                d="{{ IndiaMap::outlinePath() }}"
                                fill="none"
                                stroke="#3a103b"
                                stroke-width="1.6"
                                stroke-linejoin="round"
                                fill-rule="evenodd"
                                class="network-map__border"
                            />

                            @if ($hqPoint)
                                @foreach ($officesList as $i => $office)
                                    @continue(! empty($office['is_hq']) || empty($office['map']))
                                    @php $pt = $office['map']; @endphp
                                    <line
                                        x1="{{ $hqPoint['x'] }}"
                                        y1="{{ $hqPoint['y'] }}"
                                        x2="{{ $pt['x'] }}"
                                        y2="{{ $pt['y'] }}"
                                        class="network-map__line"
                                        :class="(active === null || active === {{ $i }}) ? 'is-on' : 'is-dim'"
                                        stroke="#e52e3d"
                                        stroke-width="1.75"
                                        stroke-linecap="round"
                                    />
                                @endforeach
                            @endif

                            @foreach ($officesList as $i => $office)
                                @continue(empty($office['map']))
                                @php
                                    $pt = $office['map'];
                                    $isHq = ! empty($office['is_hq']);
                                    $labelEnd = $pt['x'] > IndiaMap::VIEW_W * 0.72;
                                @endphp
                                <g
                                    class="network-map__pin"
                                    :class="active === {{ $i }} ? 'is-active' : ''"
                                    @mouseenter="active = {{ $i }}"
                                    @mouseleave="active = null"
                                    @click="document.getElementById('loc-{{ $i }}')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' }); active = {{ $i }}"
                                    style="cursor: pointer"
                                >
                                    {{-- Larger hit area --}}
                                    <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="16" fill="transparent"/>
                                    @if ($isHq)
                                        <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="14" fill="#e52e3d" opacity="0.18" class="network-map__pulse"/>
                                        <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="7.5" fill="#e52e3d" stroke="#fff" stroke-width="2.5" filter="url(#softGlow)"/>
                                    @else
                                        <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="6" fill="#3a103b" stroke="#fff" stroke-width="2"/>
                                    @endif
                                    <text
                                        x="{{ $labelEnd ? $pt['x'] - 10 : $pt['x'] + 10 }}"
                                        y="{{ $pt['y'] - 12 }}"
                                        text-anchor="{{ $labelEnd ? 'end' : 'start' }}"
                                        class="network-map__label"
                                        fill="#1a0a1b"
                                        font-size="12"
                                        font-weight="700"
                                    >{{ $office['city'] }}</text>
                                </g>
                            @endforeach
                        </svg>

                        {{-- Hover detail card --}}
                        <div
                            class="network-map__popup pointer-events-none absolute z-20 w-[17.5rem] overflow-hidden rounded-2xl bg-white shadow-[0_20px_50px_-20px_rgba(34,13,35,0.55)] ring-1 ring-slate-200/90"
                            x-show="current"
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            :style="popupStyle()"
                        >
                            <div class="relative h-28 overflow-hidden bg-xpert-slate">
                                <img
                                    :src="current?.image"
                                    :alt="current?.city"
                                    class="h-full w-full object-cover"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-xpert-ink/55 via-transparent to-transparent"></div>
                                <span
                                    class="absolute left-3 top-3 rounded-full px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white"
                                    :class="current?.is_hq ? 'bg-xpert-red' : 'bg-xpert-violet/90'"
                                    x-text="current?.is_hq ? 'Head office' : 'Regional'"
                                ></span>
                            </div>
                            <div class="p-3.5">
                                <p class="text-base font-extrabold text-xpert-ink leading-tight" x-text="current?.city"></p>
                                <p class="mt-0.5 text-xs font-bold text-xpert-red" x-text="current?.role"></p>
                                <p class="mt-2 text-xs text-slate-600 leading-relaxed line-clamp-3" x-show="current?.address" x-text="current?.address"></p>

                                <div class="mt-3 flex flex-wrap gap-2" x-show="current?.phone || current?.email">
                                    <template x-if="current?.phone">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-xpert-red/10 px-2 py-1 text-[11px] font-bold text-xpert-red">
                                            <i class="fa-solid fa-phone text-[10px]"></i>
                                            <span x-text="current.phone"></span>
                                        </span>
                                    </template>
                                    <template x-if="current?.email">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-xpert-violet/10 px-2 py-1 text-[11px] font-bold text-xpert-violet">
                                            <i class="fa-solid fa-envelope text-[10px]"></i>
                                            <span class="truncate max-w-[9rem]" x-text="current.email"></span>
                                        </span>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.page-cta')
@endsection
