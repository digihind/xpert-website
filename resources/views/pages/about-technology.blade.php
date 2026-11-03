@php use App\Support\Company; @endphp
@extends('layouts.app')

@section('title', $content['title'].' — About Us')
@section('meta_description', $content['lead'])

@section('content')
{{-- Hero: technology product stage --}}
<section class="relative overflow-hidden bg-xpert-ink">
    <div class="absolute inset-0 opacity-40" aria-hidden="true">
        <img src="{{ asset('images/graphics/hero-logistics-iso.png') }}" alt="" class="h-full w-full object-cover object-center">
    </div>
    <div class="absolute inset-0 bg-gradient-to-r from-xpert-ink via-xpert-ink/92 to-xpert-ink/55"></div>
    <div class="absolute inset-0 hero-mesh opacity-30 mix-blend-soft-light"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-end">
            <div class="lg:col-span-6 text-white">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-xpert-red">{{ $content['eyebrow'] }}</p>
                <h1 class="mt-3 text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                    {{ $content['title'] }} {{ $content['hero_suffix'] ?? 'that moves freight' }}
                </h1>
                <div class="mt-5 h-px w-16 bg-xpert-red" aria-hidden="true"></div>
                <p class="mt-5 text-base sm:text-lg text-white/70 leading-relaxed max-w-xl">
                    {{ $content['lead'] }}
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('tracking.page') }}" class="inline-flex items-center gap-2 bg-xpert-red px-5 py-3 text-sm font-bold text-white hover:bg-xpert-red-dark transition">
                        <i class="fa-solid fa-magnifying-glass-location"></i> Try Track & Trace
                    </a>
                    <a href="{{ route('portal.client') }}" class="inline-flex items-center gap-2 border border-white/25 px-5 py-3 text-sm font-bold text-white hover:border-xpert-red hover:text-xpert-red transition">
                        Client Portal
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="relative rounded-2xl overflow-hidden ring-1 ring-white/15 shadow-2xl shadow-black/40 bg-white">
                    <img
                        src="{{ asset('images/graphics/tech/portal-login.png') }}"
                        alt="Xpert Logistics portal and technology illustration"
                        class="w-full h-auto object-cover object-top max-h-[22rem]"
                    >
                    <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-xpert-ink/80 to-transparent p-4 sm:p-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-xpert-red">{{ $content['overlay_eyebrow'] ?? 'Live product' }}</p>
                        <p class="text-sm font-semibold text-white">{{ $content['overlay_text'] ?? 'Client portal · map visibility · secure login' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Platform strip --}}
<section class="bg-white border-b border-slate-100">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            @foreach ($content['platforms'] as $platform)
                <div class="flex items-center gap-3 rounded-xl bg-xpert-slate/80 px-4 py-3.5 ring-1 ring-slate-200/80">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-xpert-violet text-white">
                        <i class="fa-solid {{ $platform['icon'] }} text-sm"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-xpert-ink truncate">{{ $platform['label'] }}</p>
                        <p class="text-[11px] text-slate-500">{{ $platform['hint'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Product showcases --}}
@foreach ($content['products'] as $i => $product)
    <section @class([
        'py-14 lg:py-20',
        'bg-white' => $i % 2 === 0,
        'bg-xpert-slate/60' => $i % 2 === 1,
    ])>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div @class([
                    'lg:col-span-5',
                    'lg:order-2' => $i % 2 === 1,
                ])>
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-xpert-red">{{ $product['eyebrow'] }}</p>
                    <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold text-xpert-ink leading-tight">{{ $product['heading'] }}</h2>
                    <div class="mt-4 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
                    <p class="mt-5 text-slate-600 leading-relaxed">{{ $product['body'] }}</p>
                    <ul class="mt-6 space-y-2.5">
                        @foreach ($product['points'] as $point)
                            <li class="flex gap-2.5 text-sm text-slate-700">
                                <i class="fa-solid fa-check mt-0.5 text-xpert-red text-xs"></i>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div @class([
                    'lg:col-span-7',
                    'lg:order-1' => $i % 2 === 1,
                ])>
                    @if (($product['frame'] ?? 'browser') === 'browser')
                        <div class="rounded-2xl overflow-hidden bg-xpert-ink shadow-2xl shadow-xpert-violet/15 ring-1 ring-slate-900/10">
                            <div class="flex items-center gap-2 px-4 py-2.5 border-b border-white/10">
                                <span class="h-2.5 w-2.5 rounded-full bg-white/25"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-white/25"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-white/25"></span>
                                <span class="ml-3 flex-1 rounded-md bg-white/10 px-3 py-1 text-[10px] text-white/45 truncate font-medium">
                                    xpertlogistics.co · {{ $product['eyebrow'] }}
                                </span>
                            </div>
                            <img
                                src="{{ \App\Support\MediaUrl::url($product['image'] ?? null) }}"
                                alt="{{ $product['image_alt'] }}"
                                class="w-full h-auto bg-white"
                            >
                        </div>
                    @else
                        <div class="rounded-2xl overflow-hidden bg-white shadow-2xl shadow-xpert-violet/10 ring-1 ring-slate-200">
                            <img
                                src="{{ \App\Support\MediaUrl::url($product['image'] ?? null) }}"
                                alt="{{ $product['image_alt'] }}"
                                class="w-full h-auto"
                            >
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endforeach

{{-- Mobile software --}}
<section class="py-14 lg:py-20 bg-xpert-ink text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-20 hero-mesh" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-5">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-xpert-red">Mobile software</p>
                <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold leading-tight">{{ $content['mobile']['heading'] }}</h2>
                <p class="mt-4 text-white/65 leading-relaxed">{{ $content['mobile']['body'] }}</p>
            </div>
            <div class="lg:col-span-7">
                <div class="grid sm:grid-cols-2 gap-3">
                    @foreach ($content['mobile']['items'] as $item)
                        <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 p-5 hover:bg-white/8 transition">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-xpert-red text-white">
                                <i class="fa-solid {{ $item['icon'] }}"></i>
                            </span>
                            <h3 class="mt-4 text-base font-bold">{{ $item['title'] }}</h3>
                            <p class="mt-1.5 text-sm text-white/55 leading-relaxed">{{ $item['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Phone mock + track snippet --}}
        <div class="mt-12 grid lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-4 flex justify-center">
                <div class="relative w-[15.5rem]">
                    <div class="rounded-[2rem] bg-xpert-plum p-2.5 shadow-2xl shadow-black/40 ring-1 ring-white/15">
                        <div class="rounded-[1.5rem] overflow-hidden bg-white">
                            <div class="bg-xpert-red px-4 py-3 text-white">
                                <p class="text-[10px] font-bold uppercase tracking-wider opacity-80">Xpert Mobile</p>
                                <p class="text-sm font-extrabold">Shipment alert</p>
                            </div>
                            <div class="p-4 space-y-3 text-xpert-ink">
                                <div class="rounded-xl bg-xpert-slate p-3">
                                    <p class="text-[10px] font-bold uppercase text-slate-400">AWB</p>
                                    <p class="font-bold text-sm">118174</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="rounded-md bg-amber-500 px-2 py-1 text-[10px] font-bold text-white">BOOKED</span>
                                    <span class="text-xs text-slate-500">Jamshedpur branch</span>
                                </div>
                                <div class="space-y-2 text-xs">
                                    <div class="flex justify-between border-b border-slate-100 pb-2">
                                        <span class="text-slate-500">Origin</span>
                                        <span class="font-semibold">Pune</span>
                                    </div>
                                    <div class="flex justify-between border-b border-slate-100 pb-2">
                                        <span class="text-slate-500">Destination</span>
                                        <span class="font-semibold">Jamshedpur</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-500">POD</span>
                                        <span class="font-semibold text-xpert-red">Capture ready</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-8">
                <div class="rounded-2xl overflow-hidden ring-1 ring-white/10 bg-white shadow-xl">
                    <img
                        src="{{ asset('images/graphics/tech/track-trace.png') }}"
                        alt="Track & Trace desktop experience mirrored on mobile alerts"
                        class="w-full h-auto"
                    >
                </div>
                <p class="mt-3 text-xs text-white/45">Desktop Track & Trace feeds the same AWB milestones your mobile alerts deliver.</p>
            </div>
        </div>
    </div>
</section>

{{-- Capability grid --}}
<section class="py-14 lg:py-20 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading
            eyebrow="Stack"
            title="Built for visibility end to end"
            lead="From fleet signals to warehouse accuracy — technology that protects plant windows."
        />
        <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($content['capabilities'] as $cap)
                <article class="rounded-2xl border border-slate-200 bg-xpert-slate/40 p-6 hover:border-xpert-red/40 transition">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-xpert-violet ring-1 ring-slate-200">
                        <i class="fa-solid {{ $cap['icon'] }}"></i>
                    </span>
                    <h3 class="mt-4 text-base font-extrabold text-xpert-ink">{{ $cap['title'] }}</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $cap['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

@include('partials.page-cta', [
    'ctaTitle' => 'See technology on your lane',
    'ctaBody' => 'Track a shipment or talk to our desk about portal access.',
    'ctaHref' => route('tracking.page'),
    'ctaLabel' => 'Open Track & Trace',
])
@endsection
