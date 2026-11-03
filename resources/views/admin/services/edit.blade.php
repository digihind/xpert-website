@extends('layouts.admin')

@section('title', $label)
@section('eyebrow', 'Services')
@section('heading', $label)

@section('content')
<form
    method="POST"
    action="{{ route('admin.services.update', $slug) }}"
    class="w-full space-y-5"
    x-data="{ tab: 'overview' }"
>
    @csrf
    @method('PUT')

    <div class="flex flex-wrap gap-1 rounded-2xl bg-white p-1.5 ring-1 ring-slate-200">
        @foreach ([
            ['overview', 'Overview', 'fa-circle-info'],
            ['content', 'Content', 'fa-align-left'],
            ['lists', 'Lists', 'fa-list'],
            ['settings', 'Settings', 'fa-sliders'],
        ] as [$id, $labelTab, $icon])
            <button
                type="button"
                @click="tab = @js($id)"
                class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2.5 text-sm font-bold transition"
                :class="tab === @js($id)
                    ? 'bg-xpert-red text-white shadow-sm'
                    : 'text-slate-600 hover:bg-xpert-slate hover:text-xpert-ink'"
            >
                <i class="fa-solid {{ $icon }} text-xs opacity-90"></i>
                {{ $labelTab }}
            </button>
        @endforeach
    </div>

    <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200">
        <div x-show="tab === 'overview'" x-cloak class="grid sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Title</label>
                <input type="text" name="title" value="{{ old('title', $service->title) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Subtitle</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $service->subtitle) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Icon (Font Awesome class)</label>
                <input type="text" name="icon" value="{{ old('icon', $service->icon) }}" placeholder="fa-plane" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div class="sm:col-span-2">
                <x-admin.media-field
                    name="image_path"
                    :value="old('image_path', $service->image_path)"
                    label="Service image"
                    folder="graphics"
                />
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Excerpt</label>
                <textarea name="excerpt" rows="2" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('excerpt', $service->excerpt) }}</textarea>
            </div>
        </div>

        <div x-show="tab === 'content'" x-cloak class="space-y-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Lead</label>
                <textarea name="lead" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('lead', $service->lead) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Body paragraphs (one per line)</label>
                <textarea name="body_text" rows="6" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-mono">{{ old('body_text', implode("\n", $service->body_paragraphs ?? [])) }}</textarea>
            </div>
        </div>

        <div x-show="tab === 'lists'" x-cloak class="space-y-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Features (one per line)</label>
                <textarea name="features_text" rows="5" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-mono">{{ old('features_text', implode("\n", $service->features ?? [])) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Offerings (one per line)</label>
                <textarea name="offerings_text" rows="5" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-mono">{{ old('offerings_text', implode("\n", $service->offerings ?? [])) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Highlights (one per line)</label>
                <textarea name="highlights_text" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-mono">{{ old('highlights_text', implode("\n", $service->highlights ?? [])) }}</textarea>
            </div>
        </div>

        <div x-show="tab === 'settings'" x-cloak class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Sort order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div class="flex items-end gap-5 pb-2">
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $service->is_featured)) class="rounded border-slate-300 text-xpert-red">
                    Featured
                </label>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $service->is_published)) class="rounded border-slate-300 text-xpert-red">
                    Published
                </label>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="rounded-lg bg-xpert-red px-6 py-3 text-sm font-bold text-white hover:bg-xpert-red-dark transition">Save service</button>
        <a href="{{ route('services.show', $slug) }}" target="_blank" class="text-sm font-semibold text-xpert-violet hover:text-xpert-red transition">View public page →</a>
    </div>
</form>
@endsection
