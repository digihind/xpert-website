@extends('layouts.admin')

@section('title', $page->exists ? 'Edit page' : 'New page')
@section('eyebrow', 'Legal pages')
@section('heading', $page->exists ? ($page->title ?: 'Edit page') : 'New page')

@section('content')
<form
    method="POST"
    action="{{ $page->exists ? route('admin.cms.pages.update', $page) : route('admin.cms.pages.store') }}"
    class="w-full space-y-5"
>
    @csrf
    @if ($page->exists)
        @method('PUT')
    @endif

    <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200 grid sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Title</label>
            <input type="text" name="title" value="{{ old('title', $page->title) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $page->slug) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm" placeholder="privacy-policy">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Eyebrow</label>
            <input type="text" name="eyebrow" value="{{ old('eyebrow', $page->eyebrow) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Lead</label>
            <textarea name="lead" rows="2" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('lead', $page->lead) }}</textarea>
        </div>
        <div class="sm:col-span-2">
            <x-admin.media-field
                name="image_path"
                :value="old('image_path', $page->image_path)"
                label="Hero image"
                folder="graphics"
            />
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Body</label>
            <textarea name="body" rows="14" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-mono" placeholder="Use ## Heading for sections">{{ old('body', $page->body) }}</textarea>
            <p class="mt-1.5 text-xs text-slate-400">Use markdown-style <code>## Section title</code> then a paragraph underneath.</p>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Sort order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $page->sort_order ?? 0) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
        </div>
        <label class="flex items-center gap-2 text-sm self-end pb-2">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published)) class="rounded border-slate-300 text-xpert-red">
            Published
        </label>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded-lg bg-xpert-red px-6 py-3 text-sm font-bold text-white">Save page</button>
        <a href="{{ route('admin.cms.pages.index') }}" class="rounded-lg bg-white px-6 py-3 text-sm font-bold text-xpert-violet ring-1 ring-slate-200">Cancel</a>
        @if ($page->exists && $page->slug)
            <a href="{{ route('pages.show', $page->slug) }}" target="_blank" class="rounded-lg px-6 py-3 text-sm font-semibold text-xpert-violet hover:text-xpert-red">View →</a>
        @endif
    </div>
</form>
@endsection
