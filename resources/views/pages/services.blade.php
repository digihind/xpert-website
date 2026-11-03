@extends('layouts.app')

@section('title', 'Logistics Services')
@section('meta_description', 'Air, Rail, Surface, Warehousing, Packaging, ODC, International and QSS — multimodal logistics services.')

@section('content')
<x-inner-hero
    :title="$page['title']"
    :eyebrow="$page['eyebrow']"
    :subtitle="$page['subtitle']"
    :image="$page['image']"
    :priority="true"
/>

{{-- Jump nav --}}
<section class="bg-xpert-slate/80 border-b border-slate-200 sticky top-[4.5rem] lg:top-20 z-30 backdrop-blur-md">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex gap-2 overflow-x-auto py-3 scrollbar-none">
            @foreach ($services as $item)
                <a href="#svc-{{ $item->slug }}"
                   class="shrink-0 rounded-lg bg-white px-3.5 py-2 text-xs font-bold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red hover:text-xpert-red transition whitespace-nowrap">
                    {{ $item->title }}
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-14 lg:py-16 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-16 lg:space-y-20">
        <div class="max-w-3xl">
            <x-section-heading
                eyebrow="Mission"
                :title="$page['mission_title']"
                :lead="$page['mission_lead']"
            />
        </div>

        @foreach ($services as $item)
            @php
                $meta = $catalog[$item->slug] ?? [];
                $image = $meta['image'] ?? ($item->image ?? 'service-surface.png');
                $flip = $loop->index % 2 === 1;
            @endphp
            <article id="svc-{{ $item->slug }}" class="scroll-mt-36 grid lg:grid-cols-2 gap-8 lg:gap-14 items-center">
                <div @class(['lg:order-2' => $flip])>
                    <div class="overflow-hidden rounded-2xl ring-1 ring-slate-200 shadow-xl shadow-xpert-violet/8 bg-xpert-muted aspect-[16/10]">
                        <img
                            src="{{ \App\Support\MediaUrl::url($image) }}"
                            alt="{{ $item->title }}"
                            class="h-full w-full object-cover"
                        >
                    </div>
                </div>
                <div @class(['lg:order-1' => $flip])>
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-xpert-violet text-white">
                        <i class="fa-solid {{ $meta['icon'] ?? ($item->icon ?? 'fa-truck') }}"></i>
                    </span>
                    <h3 class="mt-4 text-2xl font-extrabold text-xpert-ink">{{ $item->title }}</h3>
                    <div class="mt-3 h-px w-12 bg-xpert-red" aria-hidden="true"></div>
                    <p class="mt-4 text-slate-600 leading-relaxed">{{ $meta['excerpt'] ?? $item->excerpt }}</p>
                    @if (! empty($meta['offerings']))
                        <ul class="mt-5 grid sm:grid-cols-2 gap-2">
                            @foreach (array_slice((array) $meta['offerings'], 0, 4) as $offering)
                                <li class="flex gap-2 text-sm text-slate-700">
                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-xpert-red"></span>
                                    <span>{{ $offering }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    <a href="{{ route('services.show', $item->slug) }}"
                       class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-xpert-red hover:text-xpert-red-dark transition">
                        Read more <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</section>

@include('partials.page-cta', [
    'ctaTitle' => 'Not sure which lane fits your cargo?',
    'ctaBody' => 'Our specialists will map air, rail, surface or specialty options to your TAT and budget.',
    'ctaLabel' => 'Request a free consultation',
])
@endsection
