@extends('layouts.admin')

@section('title', 'Legal pages')
@section('eyebrow', 'CMS')
@section('heading', 'Legal pages')

@section('content')
@php
    $coreSlugs = ['privacy-policy', 'terms-of-service', 'banned-items'];
@endphp

<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-slate-500">Edit Privacy Policy, Terms &amp; Conditions, Banned Goods, and any other footer/legal pages.</p>
    <div class="flex gap-2">
        <a href="{{ route('admin.cms.footer.menus') }}" class="rounded-lg bg-white px-4 py-2 text-xs font-bold text-xpert-violet ring-1 ring-slate-200">Footer menus</a>
        <a href="{{ route('admin.cms.pages.create') }}" class="rounded-lg bg-xpert-red px-4 py-2.5 text-sm font-bold text-white">+ New page</a>
    </div>
</div>

<div class="grid md:grid-cols-3 gap-4 mb-6">
    @foreach ([
        ['privacy-policy', 'Privacy Policy', 'fa-user-shield', 'How you collect & use data'],
        ['terms-of-service', 'Terms & Conditions', 'fa-scale-balanced', 'Service booking terms'],
        ['banned-items', 'Banned / Dangerous Goods', 'fa-ban', 'Restricted cargo list'],
    ] as [$slug, $label, $icon, $hint])
        @php $p = $pages->firstWhere('slug', $slug); @endphp
        <a
            href="{{ $p ? route('admin.cms.pages.edit', $p) : route('admin.cms.pages.create', ['slug' => $slug, 'title' => $label]) }}"
            class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 hover:ring-xpert-red/40 transition"
        >
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-xpert-red/10 text-xpert-red">
                    <i class="fa-solid {{ $icon }}"></i>
                </span>
                <div class="min-w-0">
                    <p class="font-extrabold text-xpert-ink">{{ $label }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
                    @if ($p)
                        <p class="mt-2 text-[11px] font-bold uppercase tracking-wider {{ $p->is_published ? 'text-emerald-600' : 'text-slate-400' }}">
                            {{ $p->is_published ? 'Published' : 'Draft' }} · Edit →
                        </p>
                    @else
                        <p class="mt-2 text-[11px] font-bold uppercase tracking-wider text-amber-600">Missing · Create →</p>
                    @endif
                </div>
            </div>
        </a>
    @endforeach
</div>

<div class="overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200">
    <table class="min-w-full text-sm">
        <thead class="bg-xpert-slate text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Slug / URL</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($pages as $page)
                <tr>
                    <td class="px-4 py-3 font-semibold text-xpert-ink">
                        {{ $page->title }}
                        @if (in_array($page->slug, $coreSlugs, true))
                            <span class="ml-2 rounded-full bg-xpert-red/10 px-2 py-0.5 text-[10px] font-bold text-xpert-red">Core</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-slate-500">
                        <a href="{{ route('pages.show', $page->slug) }}" target="_blank" class="hover:text-xpert-red">/pages/{{ $page->slug }}</a>
                    </td>
                    <td class="px-4 py-3">
                        @if ($page->is_published)
                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">Published</span>
                        @else
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">Draft</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.cms.pages.edit', $page) }}" class="font-semibold text-xpert-violet hover:text-xpert-red">Edit</a>
                        @unless (in_array($page->slug, $coreSlugs, true))
                            <form method="POST" action="{{ route('admin.cms.pages.destroy', $page) }}" class="inline" onsubmit="return confirm('Delete this page?')">
                                @csrf
                                @method('DELETE')
                                <button class="font-semibold text-red-600">Delete</button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-10 text-center text-slate-500">No pages yet. Use the cards above to create Privacy / Terms / Banned Goods.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
