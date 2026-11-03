@extends('layouts.admin')

@section('title', $config['label'])
@section('eyebrow', $groupLabel)
@section('heading', $config['label'])

@section('content')
@php
    $fields = $config['fields'];
    $hasLines = ! empty($config['has_lines']);
@endphp

<div class="w-full space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">Add, edit or reorder items. Changes appear wherever this list is used on the site.</p>
        <a href="{{ url()->previous() }}" class="text-sm font-semibold text-xpert-violet hover:text-xpert-red">← Back</a>
    </div>

    {{-- Add form --}}
    <form method="POST" action="{{ route('admin.cms.content.blocks.store', [$group, $section]) }}" class="rounded-2xl bg-white p-6 ring-1 ring-slate-200 grid sm:grid-cols-2 gap-4">
        @csrf
        <h2 class="sm:col-span-2 text-sm font-extrabold text-xpert-ink">Add item</h2>
        @foreach ($fields as $field)
            <div @class(['sm:col-span-2' => in_array($field, ['body', 'image_path'], true)])>
                @if ($field === 'image_path')
                    <x-admin.media-field name="image_path" value="" label="{{ $fieldLabels[$field] ?? 'Image' }}" folder="graphics" />
                @elseif ($field === 'body')
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">{{ $fieldLabels[$field] ?? $field }}</label>
                    <textarea name="{{ $field }}" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></textarea>
                @else
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">{{ $fieldLabels[$field] ?? $field }}</label>
                    <input type="{{ in_array($field, ['sort_order', 'year'], true) ? 'number' : 'text' }}" name="{{ $field }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                @endif
            </div>
        @endforeach
        @if ($hasLines)
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">{{ $config['lines_label'] ?? 'Lines' }}</label>
                <textarea name="lines_text" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-mono" placeholder="One item per line"></textarea>
            </div>
        @endif
        <label class="flex items-center gap-2 text-sm sm:col-span-2">
            <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-xpert-red">
            Active
        </label>
        <div class="sm:col-span-2">
            <button type="submit" class="rounded-lg bg-xpert-red px-5 py-2.5 text-sm font-bold text-white hover:bg-xpert-red-dark">Add item</button>
        </div>
    </form>

    {{-- Existing --}}
    <div class="space-y-4">
        @forelse ($blocks as $block)
            <form method="POST" action="{{ route('admin.cms.content.blocks.update', $block) }}" class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 grid sm:grid-cols-2 gap-4">
                @csrf
                @method('PUT')
                @foreach ($fields as $field)
                    <div @class(['sm:col-span-2' => in_array($field, ['body', 'image_path'], true)])>
                        @if ($field === 'image_path')
                            <x-admin.media-field name="image_path" :value="$block->image_path" label="{{ $fieldLabels[$field] ?? 'Image' }}" folder="graphics" />
                        @elseif ($field === 'body')
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">{{ $fieldLabels[$field] ?? $field }}</label>
                            <textarea name="{{ $field }}" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old($field, $block->{$field}) }}</textarea>
                        @else
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">{{ $fieldLabels[$field] ?? $field }}</label>
                            <input type="{{ in_array($field, ['sort_order', 'year'], true) ? 'number' : 'text' }}" name="{{ $field }}" value="{{ old($field, $block->{$field}) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                        @endif
                    </div>
                @endforeach
                @if ($hasLines)
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">{{ $config['lines_label'] ?? 'Lines' }}</label>
                        <textarea name="lines_text" rows="4" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-mono">{{ $block->lines->pluck('body')->implode("\n") }}</textarea>
                    </div>
                @endif
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" @checked($block->is_active) class="rounded border-slate-300 text-xpert-red">
                    Active
                </label>
                <div class="flex flex-wrap gap-2 sm:justify-end">
                    <button type="submit" class="rounded-lg bg-xpert-violet px-4 py-2 text-xs font-bold text-white">Save</button>
                    <button type="submit" form="delete-block-{{ $block->id }}" class="rounded-lg bg-red-50 px-4 py-2 text-xs font-bold text-red-700 ring-1 ring-red-200" onclick="return confirm('Delete this item?')">Delete</button>
                </div>
            </form>
            <form id="delete-block-{{ $block->id }}" method="POST" action="{{ route('admin.cms.content.blocks.destroy', $block) }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @empty
            <p class="rounded-2xl bg-white p-8 text-center text-sm text-slate-500 ring-1 ring-slate-200">No items yet — add the first one above.</p>
        @endforelse
    </div>
</div>
@endsection
