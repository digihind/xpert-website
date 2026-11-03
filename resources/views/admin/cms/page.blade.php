@extends('layouts.admin')

@section('title', $config['label'])
@section('eyebrow', 'CMS')
@section('heading', $config['label'])

@section('content')
@php
    $sections = $config['sections'] ?? [];
    $errorTab = null;
    foreach ($sections as $section) {
        foreach ($section['fields'] ?? [] as $field) {
            if ($errors->has($field['key'])) {
                $errorTab = $section['id'];
                break 2;
            }
        }
    }
    $initialTab = $errorTab ?? ($sections[0]['id'] ?? 'hero');
@endphp

<form
    method="POST"
    action="{{ route('admin.cms.page.update', $page) }}"
    class="w-full space-y-5"
    x-data="{ tab: @js($initialTab) }"
>
    @csrf
    @method('PUT')

    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Section tabs --}}
    <div class="flex flex-wrap gap-1 rounded-2xl bg-white p-1.5 ring-1 ring-slate-200">
        @foreach ($sections as $section)
            <button
                type="button"
                @click="tab = @js($section['id'])"
                class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2.5 text-sm font-bold transition"
                :class="tab === @js($section['id'])
                    ? 'bg-xpert-red text-white shadow-sm'
                    : 'text-slate-600 hover:bg-xpert-slate hover:text-xpert-ink'"
            >
                @isset($section['icon'])
                    <i class="fa-solid {{ $section['icon'] }} text-xs opacity-90"></i>
                @endisset
                {{ $section['label'] }}
            </button>
        @endforeach
    </div>

    {{-- Tab panels — all fields stay in the DOM so one Save submits everything --}}
    <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200">
        @foreach ($sections as $section)
            <div x-show="tab === @js($section['id'])" x-cloak class="grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2 flex items-center gap-2 border-b border-slate-100 pb-3 mb-1">
                    @isset($section['icon'])
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-xpert-red/10 text-xpert-red">
                            <i class="fa-solid {{ $section['icon'] }} text-sm"></i>
                        </span>
                    @endisset
                    <div>
                        <h2 class="text-sm font-extrabold text-xpert-ink">{{ $section['label'] }}</h2>
                        <p class="text-[11px] text-slate-400">{{ $section['hint'] ?? 'Edit this section, then save — all tabs are saved together.' }}</p>
                    </div>
                </div>

                @foreach ($section['manage'] ?? [] as $link)
                    <div class="sm:col-span-2">
                        <a
                            href="{{ route($link['route'], $link['params'] ?? []) }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-xpert-slate px-4 py-3 text-sm font-bold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red hover:text-xpert-red transition"
                        >
                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                            {{ $link['label'] }}
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px] opacity-60"></i>
                        </a>
                    </div>
                @endforeach

                @forelse ($section['fields'] ?? [] as $field)
                    <div @class([
                        'sm:col-span-1' => ! in_array($field['type'] ?? 'text', ['textarea', 'image'], true),
                        'sm:col-span-2' => in_array($field['type'] ?? 'text', ['textarea', 'image'], true),
                    ])>
                        @if (($field['type'] ?? 'text') === 'image')
                            <x-admin.media-field
                                :name="$field['key']"
                                :value="old($field['key'], $values[$field['key']] ?? '')"
                                :label="$field['label']"
                                folder="graphics"
                            />
                        @else
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5" for="{{ $field['key'] }}">
                                {{ $field['label'] }}
                            </label>
                            @if (($field['type'] ?? 'text') === 'textarea')
                                <textarea
                                    id="{{ $field['key'] }}"
                                    name="{{ $field['key'] }}"
                                    rows="{{ $field['rows'] ?? 4 }}"
                                    class="w-full rounded-xl border px-4 py-3 text-sm focus:border-xpert-red focus:ring-xpert-red/20 {{ $errors->has($field['key']) ? 'border-red-300 ring-2 ring-red-100' : 'border-slate-200' }}"
                                >{{ old($field['key'], $values[$field['key']] ?? '') }}</textarea>
                            @else
                                <input
                                    id="{{ $field['key'] }}"
                                    type="text"
                                    name="{{ $field['key'] }}"
                                    value="{{ old($field['key'], $values[$field['key']] ?? '') }}"
                                    @if (! empty($field['placeholder'])) placeholder="{{ $field['placeholder'] }}" @endif
                                    class="w-full rounded-xl border px-4 py-3 text-sm focus:border-xpert-red focus:ring-xpert-red/20 {{ $errors->has($field['key']) ? 'border-red-300 ring-2 ring-red-100' : 'border-slate-200' }}"
                                >
                            @endif
                        @endif
                        @error($field['key'])
                            <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @empty
                    @if (empty($section['manage']))
                        <p class="sm:col-span-2 text-sm text-slate-500">No text fields in this section.</p>
                    @endif
                @endforelse
            </div>
        @endforeach
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <button type="submit" class="rounded-lg bg-xpert-red px-6 py-3 text-sm font-bold text-white hover:bg-xpert-red-dark transition">
            Save {{ $config['label'] }}
        </button>
        <p class="text-xs text-slate-400">Saving updates every section on this page.</p>
    </div>
</form>
@endsection
