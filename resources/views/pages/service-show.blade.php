@extends('layouts.app')

@section('title', ($service->title ?? 'Service').' — Logistics Services')
@section('meta_description', $service->excerpt ?? ($service->lead ?? 'Logistics services'))

@push('json_ld')
<script type="application/ld+json">{!! json_encode(\App\Support\Seo::serviceSchema($service), JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP) !!}</script>
<script type="application/ld+json">{!! json_encode(\App\Support\Seo::breadcrumbSchema([
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Services', 'url' => route('services.index')],
    ['name' => $service->title ?? 'Service'],
]), JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP) !!}</script>
@endpush

@section('content')
<x-inner-hero
    :title="$service->title"
    eyebrow="Logistics Services"
    :subtitle="$service->subtitle"
    :image="$service->image ?? 'service-multimodal.png'"
    :priority="true"
>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('quote') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-xpert-red px-5 py-2.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/25">
            Get a quote
        </a>
        <a href="{{ route('pickup') }}"
           class="inline-flex items-center gap-2 rounded-lg border border-white/30 bg-white/5 px-5 py-2.5 text-sm font-bold text-white hover:border-xpert-red hover:text-xpert-red transition">
            Book pickup
        </a>
    </div>
</x-inner-hero>

{{-- Overview — one composition: copy + image --}}
<section class="relative overflow-hidden bg-white py-14 lg:py-20">
    <div class="pointer-events-none absolute -right-24 top-10 h-72 w-72 rounded-full bg-xpert-red/5 blur-3xl" aria-hidden="true"></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-16 items-center">
            <div class="lg:col-span-6 reveal">
                <p class="section-label mb-3">Overview</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-xpert-ink leading-tight tracking-tight">
                    {{ $service->title }}
                </h2>
                <div class="mt-4 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
                <p class="mt-6 text-slate-600 leading-relaxed text-base sm:text-lg">{{ $service->lead }}</p>
                @foreach ($service->body ?? [] as $para)
                    <p class="mt-4 text-slate-600 leading-relaxed">{{ $para }}</p>
                @endforeach
            </div>

            <div class="lg:col-span-6 reveal" style="--d: 120ms">
                <div class="relative">
                    <div class="absolute -inset-3 rounded-[1.75rem] bg-gradient-to-br from-xpert-violet/10 via-transparent to-xpert-red/10" aria-hidden="true"></div>
                    <div class="relative overflow-hidden rounded-2xl aspect-[16/11] bg-xpert-muted ring-1 ring-slate-200/80 shadow-[0_24px_60px_-28px_rgba(58,16,59,0.45)]">
                        <img
                            src="{{ \App\Support\MediaUrl::url($service->image ?? 'service-multimodal.png') }}"
                            alt="{{ $service->title }}"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-xpert-plum/85 via-xpert-plum/35 to-transparent px-5 py-5">
                            <div class="flex items-center gap-3 text-white">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-xpert-red text-white shadow-lg shadow-xpert-red/30">
                                    <i class="fa-solid {{ $service->icon ?? 'fa-truck' }} text-sm"></i>
                                </span>
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-white/70">Service lane</p>
                                    <p class="text-sm font-bold">{{ $service->title }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if (! empty($service->offerings))
{{-- Offerings — interactive accordion, one job --}}
<section class="py-14 lg:py-16 bg-xpert-slate/70 relative overflow-hidden">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-xpert-violet/20 to-transparent" aria-hidden="true"></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-14">
            <div class="lg:col-span-4 reveal">
                <x-section-heading
                    eyebrow="Services offered"
                    title="Built for your shipment window"
                    lead="Pick the product that matches your TAT, cargo profile and dooring needs — our desk will confirm lane rates."
                />
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('quote') }}" class="inline-flex items-center gap-2 text-sm font-bold text-xpert-red hover:text-xpert-red-dark transition">
                        Request consultation <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-8 reveal" style="--d: 100ms" x-data="{ open: 0 }">
                <div class="divide-y divide-slate-200/90 rounded-2xl bg-white/80 ring-1 ring-slate-200/80 overflow-hidden">
                    @foreach ($service->offerings as $idx => $offering)
                        <div class="px-5 sm:px-6">
                            <button
                                type="button"
                                class="flex w-full items-start gap-4 py-4 sm:py-5 text-left group"
                                @click="open = open === {{ $idx }} ? -1 : {{ $idx }}"
                                :aria-expanded="open === {{ $idx }}"
                            >
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-xpert-violet/8 text-[11px] font-extrabold text-xpert-violet ring-1 ring-xpert-violet/10">
                                    {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="flex-1 min-w-0">
                                    <span class="block text-sm sm:text-base font-bold text-xpert-ink group-hover:text-xpert-red transition">{{ $offering }}</span>
                                    <span
                                        x-show="open === {{ $idx }}"
                                        x-cloak
                                        class="mt-2 block text-sm text-slate-500 leading-relaxed"
                                    >
                                        Part of the {{ $service->title }} suite — ask for lane-specific TAT, capacity and pricing.
                                    </span>
                                </span>
                                <i
                                    class="fa-solid fa-chevron-down mt-2 text-[10px] text-xpert-red transition duration-300"
                                    :class="open === {{ $idx }} && 'rotate-180'"
                                ></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

@if (! empty($service->features))
{{-- Features — checklist, not a chip cloud --}}
<section class="py-14 lg:py-16 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading
            eyebrow="Salient features"
            title="What sets this lane apart"
            lead="Operational strengths that protect TAT, cargo integrity and visibility end to end."
        />
        <ul class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-5">
            @foreach ($service->features as $feature)
                <li class="flex gap-3 text-sm text-slate-700 leading-snug reveal" style="--d: {{ min($loop->index * 40, 280) }}ms">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-xpert-red/10 text-xpert-red">
                        <i class="fa-solid fa-check text-[10px]"></i>
                    </span>
                    <span>{{ $feature }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif

@if (! empty($service->highlights))
<section class="relative overflow-hidden py-14 lg:py-16 bg-xpert-violet">
    <div class="absolute inset-0 opacity-30 hero-mesh" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-xpert-red">Why it matters</p>
        <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Specialist notes for this service</h2>
        <div class="mt-8 grid md:grid-cols-2 gap-5">
            @foreach ($service->highlights as $note)
                <div class="border-l-2 border-xpert-red pl-5">
                    <p class="text-sm sm:text-base text-white/80 leading-relaxed">{{ $note }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if (($related ?? collect())->isNotEmpty())
<section class="py-14 lg:py-16 bg-xpert-slate/50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading
            eyebrow="Explore more"
            title="Related logistics services"
            lead="Continue across air, rail, surface and specialty lanes in the same network."
        />
        <div class="mt-10 grid sm:grid-cols-3 gap-6 lg:gap-8">
            @foreach ($related as $item)
                <a href="{{ route('services.show', $item->slug) }}" class="group block reveal" style="--d: {{ $loop->index * 80 }}ms">
                    @if (! empty($item->image))
                        <div class="aspect-[16/10] overflow-hidden rounded-2xl bg-xpert-muted ring-1 ring-slate-200/80">
                            <img
                                src="{{ asset('images/graphics/'.$item->image) }}"
                                alt=""
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]"
                            >
                        </div>
                    @endif
                    <div class="mt-4 flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-extrabold text-xpert-ink group-hover:text-xpert-red transition">{{ $item->title }}</h3>
                            <p class="mt-1 text-sm text-slate-500 line-clamp-2">{{ $item->excerpt ?? '' }}</p>
                        </div>
                        <i class="fa-solid fa-arrow-right mt-1 text-xs text-xpert-red opacity-0 -translate-x-1 transition group-hover:opacity-100 group-hover:translate-x-0"></i>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@include('partials.page-cta', [
    'ctaTitle' => 'Need '.$service->title.' for your next lane?',
    'ctaBody' => 'Talk with our shipping specialists for TAT, capacity and a free consultation.',
    'ctaLabel' => 'Request a free consultation',
])
@endsection
