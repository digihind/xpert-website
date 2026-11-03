@extends('layouts.app')

@section('title', $content['title'].' — About Us')
@section('meta_description', $content['lead'])

@section('content')
<x-inner-hero
    :title="$content['title']"
    :eyebrow="$content['eyebrow']"
    :subtitle="$content['lead']"
    :image="$content['image'] ?? 'about-operations.png'"
/>

@if ($section === 'technology')
    {{-- Standalone tech page: alternating image / copy splits --}}
    @foreach ($content['blocks'] as $i => $block)
        <section @class([
            'py-14 lg:py-16',
            'bg-white' => $i % 2 === 0,
            'bg-xpert-slate/70' => $i % 2 === 1,
        ])>
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-center">
                    <div @class(['lg:order-2' => $i % 2 === 1])>
                        <div class="overflow-hidden rounded-2xl ring-1 ring-slate-200 shadow-xl shadow-xpert-violet/8 bg-xpert-muted aspect-[16/10]">
                            <img
                                src="{{ asset('images/graphics/'.($block['image'] ?? 'service-qss.png')) }}"
                                alt="{{ $block['heading'] }}"
                                class="h-full w-full object-cover"
                            >
                        </div>
                    </div>
                    <div @class(['lg:order-1' => $i % 2 === 1])>
                        <p class="section-label mb-3">Technology</p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-xpert-ink leading-tight">{{ $block['heading'] }}</h2>
                        <div class="mt-4 h-px w-14 bg-xpert-red" aria-hidden="true"></div>
                        @isset($block['body'])
                            <p class="mt-5 text-slate-600 leading-relaxed">{{ $block['body'] }}</p>
                        @endisset
                        @isset($block['items'])
                            <ul class="mt-6 space-y-2.5">
                                @foreach ($block['items'] as $item)
                                    <li class="flex gap-2.5 text-sm text-slate-700 leading-snug">
                                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-xpert-red"></span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endisset
                    </div>
                </div>
            </div>
        </section>
    @endforeach

@elseif ($section === 'management')
    {{-- Standalone leadership page: profile cards --}}
    <section class="py-14 lg:py-16 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading
                eyebrow="Leadership"
                title="Board of Directors"
                lead="Promoters and directors guiding strategy, operations and governance."
            />

            <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($content['blocks'] as $person)
                    <article class="rounded-2xl bg-xpert-slate/50 ring-1 ring-slate-200 overflow-hidden flex flex-col">
                        <div class="h-1.5 bg-xpert-red" aria-hidden="true"></div>
                        <div class="p-6 sm:p-7 flex-1 flex flex-col">
                            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-xpert-violet text-white text-sm font-extrabold">
                                {{ strtoupper(collect(preg_split('/\s+/', $person['name']))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('')) }}
                            </div>
                            <h2 class="mt-4 text-lg font-extrabold text-xpert-ink">{{ $person['name'] }}</h2>
                            <p class="mt-1 text-[10px] font-bold uppercase tracking-wider text-xpert-red">{{ $person['role'] }}</p>
                            <div class="mt-3 h-px w-10 bg-xpert-red/60" aria-hidden="true"></div>
                            <p class="mt-4 text-sm text-slate-600 leading-relaxed flex-1">{{ $person['body'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

@else
    @include('partials.clientele-grid')
@endif

@include('partials.page-cta')
@endsection
