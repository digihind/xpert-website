@extends('layouts.app')

@section('title', $page['title'] ?? 'Blog')
@section('meta_description', $page['lead'] ?? 'Desk notes from Xpert Logistics — operations, quality, technology and East India corridors.')

@section('content')
@php
    $coverByTag = [
        'Operations' => 'service-multimodal.png',
        'Quality' => 'about-operations.png',
        'Technology' => 'hero-logistics-iso.png',
        'Project Cargo' => 'service-odc.png',
        'Warehousing' => 'service-warehouse.png',
        'Network' => 'service-surface-rail.png',
    ];
    $featured = $posts[0] ?? null;
    if ($featured) {
        $featured['cover'] = $coverByTag[$featured['tag']] ?? 'about-operations.png';
    }
    $rest = array_slice($posts, 1);
    $postsMeta = collect($posts)->map(fn ($p) => [
        'slug' => $p['slug'],
        'title' => $p['title'],
        'excerpt' => $p['excerpt'],
        'tag' => $p['tag'],
    ])->values();
@endphp

<div
    x-data="{
        q: '',
        tag: 'All',
        tags: @js(array_merge(['All'], $tags ?? [])),
        posts: @js($postsMeta),
        match(post) {
            const tagOk = this.tag === 'All' || post.tag === this.tag;
            const needle = this.q.trim().toLowerCase();
            const textOk = !needle
                || post.title.toLowerCase().includes(needle)
                || post.excerpt.toLowerCase().includes(needle)
                || post.tag.toLowerCase().includes(needle);
            return tagOk && textOk;
        },
        visible(slug) {
            const post = this.posts.find((p) => p.slug === slug);
            return post ? this.match(post) : false;
        },
        get visibleCount() {
            return this.posts.filter((p) => this.match(p)).length;
        }
    }"
>

    <x-inner-hero
        :title="$page['title'] ?? 'Insights from the Xpert network'"
        :eyebrow="$page['eyebrow'] ?? 'Knowledge'"
        :subtitle="$page['lead'] ?? 'Practical notes from operations, quality and network teams.'"
        :image="$page['image'] ?? 'about-operations.png'"
        :priority="true"
    />

    <section class="bg-white border-b border-slate-200">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
            <div class="grid lg:grid-cols-12 gap-10 lg:gap-16">

                {{-- Sticky filters --}}
                <aside class="lg:col-span-3 reveal">
                    <div class="lg:sticky lg:top-28 space-y-8">
                        <div>
                            <p class="section-label mb-3">Browse</p>
                            <h2 class="text-xl font-extrabold text-xpert-ink leading-snug">Desk notes</h2>
                            <p class="mt-2 text-sm text-slate-500 leading-relaxed">
                                Filter by the same language our control tower uses.
                            </p>
                        </div>

                        <label class="block">
                            <span class="sr-only">Search</span>
                            <span class="relative block">
                                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                <input
                                    type="search"
                                    x-model.debounce.150ms="q"
                                    placeholder="Search…"
                                    class="w-full rounded-lg border-0 bg-xpert-slate py-2.5 pl-9 pr-3 text-sm ring-1 ring-slate-200 placeholder:text-slate-400 focus:ring-2 focus:ring-xpert-red/35"
                                >
                            </span>
                        </label>

                        <nav class="space-y-1" aria-label="Topics">
                            <template x-for="t in tags" :key="t">
                                <button
                                    type="button"
                                    @click="tag = t"
                                    class="group flex w-full items-center justify-between gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-semibold transition"
                                    :class="tag === t
                                        ? 'bg-xpert-violet text-white'
                                        : 'text-slate-600 hover:bg-xpert-slate hover:text-xpert-violet'"
                                >
                                    <span x-text="t"></span>
                                    <span
                                        class="text-[10px] font-bold tabular-nums"
                                        :class="tag === t ? 'text-white/60' : 'text-slate-400'"
                                        x-text="t === 'All' ? posts.length : posts.filter(p => p.tag === t).length"
                                    ></span>
                                </button>
                            </template>
                        </nav>

                        <p class="text-xs text-slate-400">
                            Showing
                            <span class="font-bold text-xpert-violet" x-text="visibleCount">{{ count($posts) }}</span>
                            of {{ count($posts) }}
                        </p>
                    </div>
                </aside>

                {{-- Stream --}}
                <div class="lg:col-span-9 min-w-0">
                    <div x-show="visibleCount === 0" x-cloak class="rounded-xl bg-xpert-slate/70 px-6 py-14 text-center ring-1 ring-slate-200">
                        <p class="font-extrabold text-xpert-violet">Nothing matches</p>
                        <button type="button" class="mt-3 text-sm font-bold text-xpert-red" @click="tag = 'All'; q = ''">Clear filters</button>
                    </div>

                    @if ($featured)
                        <a
                            href="{{ route('blog.show', $featured['slug']) }}"
                            x-show="visible(@js($featured['slug']))"
                            class="blog-spotlight group reveal mb-10 block overflow-hidden rounded-2xl"
                        >
                            <div class="relative aspect-[16/9] sm:aspect-[21/9] bg-xpert-plum">
                                <img
                                    src="{{ asset('images/graphics/'.$featured['cover']) }}"
                                    alt=""
                                    class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]"
                                >
                                <div class="absolute inset-0 bg-gradient-to-r from-xpert-plum/95 via-xpert-plum/70 to-xpert-plum/25"></div>
                                <div class="absolute inset-0 bg-gradient-to-t from-xpert-plum/80 via-transparent to-transparent"></div>
                                <div class="relative flex h-full items-end p-6 sm:p-8 lg:p-10">
                                    <div class="max-w-xl text-white">
                                        <div class="flex flex-wrap items-center gap-3 text-[11px] font-bold uppercase tracking-[0.16em]">
                                            <span class="text-xpert-red">{{ $featured['tag'] }}</span>
                                            @if (! empty($featured['date']))
                                                <span class="text-white/50">{{ $featured['date'] }}</span>
                                            @endif
                                        </div>
                                        <h3 class="mt-3 text-2xl sm:text-3xl font-extrabold leading-tight tracking-tight">
                                            {{ $featured['title'] }}
                                        </h3>
                                        <p class="mt-3 text-sm sm:text-base text-white/70 leading-relaxed line-clamp-2">
                                            {{ $featured['excerpt'] }}
                                        </p>
                                        <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-xpert-red">
                                            Read note
                                            <i class="fa-solid fa-arrow-right text-xs transition group-hover:translate-x-1"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endif

                    <div class="blog-stream">
                        @foreach ($rest as $i => $post)
                            <a
                                href="{{ route('blog.show', $post['slug']) }}"
                                x-show="visible(@js($post['slug']))"
                                class="blog-stream__item group reveal"
                                style="--d: {{ ($i + 1) * 60 }}ms"
                            >
                                <div class="blog-stream__meta">
                                    <span class="blog-stream__tag">{{ $post['tag'] }}</span>
                                    @if (! empty($post['date']))
                                        <time class="blog-stream__date">{{ $post['date'] }}</time>
                                    @endif
                                </div>
                                <div class="blog-stream__main">
                                    <h3 class="blog-stream__title">{{ $post['title'] }}</h3>
                                    <p class="blog-stream__excerpt">{{ $post['excerpt'] }}</p>
                                </div>
                                <span class="blog-stream__arrow" aria-hidden="true">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@include('partials.page-cta', [
    'ctaTitle' => 'Need a lane plan, not another article?',
    'ctaBody' => 'Talk to the Jamshedpur desk — air, rail, surface or QSS mapped to your plant window.',
    'ctaLabel' => 'Request a free consultation',
])
@endsection
