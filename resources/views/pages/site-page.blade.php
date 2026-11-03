@extends('layouts.app')

@section('title', $page->title)
@section('meta_description', $page->lead ?: $page->title.' — Xpert Logistics')

@section('content')
<x-inner-hero
    :title="$page->title"
    :eyebrow="$page->eyebrow"
    :subtitle="$page->lead"
    :image="$page->image_path ?: 'hero-bg-geometric.png'"
    compact
/>

<section class="py-14 lg:py-16 bg-white">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 space-y-10">
        @php
            $raw = trim((string) $page->body);
            $blocks = [];
            if ($raw !== '') {
                $parts = preg_split('/^##\s+/m', $raw) ?: [];
                foreach ($parts as $part) {
                    $part = trim($part);
                    if ($part === '') {
                        continue;
                    }
                    $lines = preg_split("/\r\n|\n|\r/", $part) ?: [];
                    $heading = trim(array_shift($lines) ?? '');
                    $text = trim(implode("\n", $lines));
                    $blocks[] = ['heading' => $heading, 'text' => $text];
                }
            }
        @endphp

        @forelse ($blocks as $block)
            <div>
                @if ($block['heading'] !== '')
                    <h2 class="text-xl font-extrabold text-xpert-ink">{{ $block['heading'] }}</h2>
                    <div class="mt-3 h-px w-12 bg-xpert-red" aria-hidden="true"></div>
                @endif
                @if ($block['text'] !== '')
                    <div class="mt-4 text-slate-600 leading-relaxed whitespace-pre-line">{{ $block['text'] }}</div>
                @endif
            </div>
        @empty
            <p class="text-slate-500">Content coming soon.</p>
        @endforelse
    </div>
</section>

@include('partials.page-cta')
@endsection
