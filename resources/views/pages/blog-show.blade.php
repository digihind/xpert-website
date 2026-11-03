@extends('layouts.app')

@php
    $coverByTag = [
        'Operations' => 'service-multimodal.png',
        'Quality' => 'about-operations.png',
        'Technology' => 'hero-logistics-iso.png',
        'Project Cargo' => 'service-odc.png',
        'Warehousing' => 'service-warehouse.png',
        'Network' => 'service-surface-rail.png',
    ];
    $coverFile = $post['cover'] ?? ($coverByTag[$post['tag']] ?? ($page['image'] ?? 'about-operations.png'));
    $coverUrl = \App\Support\MediaUrl::url($coverFile);
@endphp

@section('title', $post['title'])
@section('meta_description', $post['excerpt'])
@section('og_type', 'article')
@section('document_title', $post['title'].' — Xpert Logistics')
@section('og_image', $coverUrl)

@push('json_ld')
<script type="application/ld+json">{!! json_encode(\App\Support\Seo::articleSchema([
    'title' => $post['title'],
    'excerpt' => $post['excerpt'],
    'slug' => $post['slug'],
    'date' => $post['date'] ?? null,
    'cover' => $coverUrl,
    'body' => $post['body'] ?? null,
]), JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP) !!}</script>
<script type="application/ld+json">{!! json_encode(\App\Support\Seo::breadcrumbSchema([
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Blog', 'url' => route('blog')],
    ['name' => $post['title']],
]), JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP) !!}</script>
@endpush

@section('content')
<article itemscope itemtype="https://schema.org/Article">
    <meta itemprop="headline" content="{{ $post['title'] }}">
    <meta itemprop="description" content="{{ $post['excerpt'] }}">
    <x-inner-hero
        :title="$post['title']"
        :eyebrow="$post['tag']"
        :subtitle="$post['excerpt']"
        :image="$coverFile"
        :priority="true"
    >
        <div class="flex flex-wrap items-center gap-4 text-sm text-white/70">
            @if (! empty($post['date']))
                <span itemprop="datePublished">{{ $post['date'] }}</span>
            @endif
            <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 font-semibold text-white hover:text-xpert-red transition">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                All insights
            </a>
        </div>
    </x-inner-hero>

    <section class="py-14 lg:py-16 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10 lg:gap-16">
                <div class="lg:col-span-8 reveal" itemprop="articleBody">
                    <div class="prose-xpert">
                        @foreach (preg_split("/\n\s*\n/", trim((string) $post['body'])) as $para)
                            @if (trim($para) !== '')
                                <p>{{ trim($para) }}</p>
                            @endif
                        @endforeach
                    </div>
                    <div class="mt-12 flex flex-wrap gap-3 border-t border-slate-200 pt-8">
                        <a href="{{ route('quote') }}"
                           class="inline-flex items-center justify-center rounded-lg bg-xpert-red px-5 py-2.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition shadow-lg shadow-xpert-red/20">
                            Get a quote
                        </a>
                        <a href="{{ route('contact') }}"
                           class="inline-flex items-center gap-2 text-sm font-bold text-xpert-violet hover:text-xpert-red transition">
                            Contact the desk <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>

                <aside class="lg:col-span-4 space-y-8">
                    <div class="reveal rounded-xl bg-xpert-slate/80 p-5 ring-1 ring-slate-200" style="--d: 80ms">
                        <p class="section-label mb-3">Xpert desk</p>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Written the way our Jamshedpur control tower talks — plant windows, SFPM and multimodal options.
                        </p>
                        <a href="{{ route('services.index') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-xpert-red">
                            Browse services <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>

                    @if (! empty($related))
                        <div class="reveal" style="--d: 120ms">
                            <p class="section-label mb-4">More notes</p>
                            <ul class="divide-y divide-slate-200 border-y border-slate-200">
                                @foreach ($related as $item)
                                    <li>
                                        <a href="{{ route('blog.show', $item['slug']) }}" class="group flex gap-3 py-4">
                                            <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-xpert-red"></span>
                                            <span>
                                                <span class="block text-[10px] font-bold uppercase tracking-wider text-xpert-red">{{ $item['tag'] }}</span>
                                                <span class="mt-1 block text-sm font-bold text-xpert-ink leading-snug group-hover:text-xpert-red transition">
                                                    {{ $item['title'] }}
                                                </span>
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>
</article>

@include('partials.page-cta', [
    'ctaTitle' => 'Ready to protect your next plant window?',
    'ctaBody' => 'Share origin, destination and TAT — we will propose a lane that can actually run.',
    'ctaLabel' => 'Request a free consultation',
])
@endsection
