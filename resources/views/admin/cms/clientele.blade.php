@extends('layouts.admin')

@section('title', 'Clientele')
@section('eyebrow', 'CMS')
@section('heading', 'Clientele logos')

@section('content')
<div
    class="w-full space-y-5"
    x-data="{
        showAdd: {{ $errors->any() && ! $editing ? 'true' : 'false' }},
        selected: [],
        allIds: @js($logos->pluck('id')->values()),
        get allChecked() { return this.allIds.length > 0 && this.selected.length === this.allIds.length },
        get someChecked() { return this.selected.length > 0 },
        toggleAll() {
            this.selected = this.allChecked ? [] : [...this.allIds];
        },
        submitBulk(action) {
            if (! this.someChecked) return;
            const messages = {
                activate: 'Activate selected clients?',
                deactivate: 'Set selected clients inactive?',
                feature: 'Mark selected as featured?',
                unfeature: 'Remove featured from selected?',
                delete: 'Permanently delete selected clients?',
            };
            if (! confirm(messages[action] || 'Continue?')) return;
            this.$refs.bulkAction.value = action;
            this.$refs.bulkForm.submit();
        }
    }"
>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">{{ $logos->total() }} clients · select rows for bulk actions</p>
        <button type="button" @click="showAdd = !showAdd" class="rounded-lg bg-xpert-red px-4 py-2.5 text-sm font-bold text-white hover:bg-xpert-red-dark">
            <span x-text="showAdd ? 'Close form' : '+ Add client'"></span>
        </button>
    </div>

    <div x-show="showAdd" x-cloak class="rounded-2xl bg-white p-6 ring-1 ring-slate-200">
        <form method="POST" action="{{ route('admin.cms.clientele.store') }}" class="grid sm:grid-cols-2 gap-4">
            @csrf
            <h2 class="sm:col-span-2 text-base font-extrabold text-xpert-ink">Add client</h2>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Sector</label>
                <input type="text" name="sector" value="{{ old('sector') }}" placeholder="e.g. Automotive OEM" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div class="sm:col-span-2">
                <x-admin.media-field name="logo_path" :value="old('logo_path')" label="Logo" folder="clients" />
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Domain</label>
                <input type="text" name="domain" value="{{ old('domain') }}" placeholder="example.com" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Website URL</label>
                <input type="text" name="website_url" value="{{ old('website_url') }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Sort order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <div class="flex flex-wrap items-center gap-4 self-end pb-1">
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-xpert-red">
                    Active
                </label>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_featured" value="1" class="rounded border-slate-300 text-xpert-red">
                    Featured
                </label>
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="rounded-lg bg-xpert-red px-5 py-2.5 text-sm font-bold text-white">Add client</button>
            </div>
        </form>
    </div>

    <form method="GET" action="{{ route('admin.cms.clientele') }}" class="flex flex-wrap gap-2">
        <input
            type="search"
            name="q"
            value="{{ $q }}"
            placeholder="Search name, sector, domain…"
            class="min-w-[16rem] flex-1 rounded-xl border-0 bg-white px-4 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-xpert-red/30"
        >
        <select name="status" class="rounded-xl border-0 bg-white px-3 py-2.5 text-sm ring-1 ring-slate-200">
            <option value="all" @selected($status === 'all')>All</option>
            <option value="active" @selected($status === 'active')>Active</option>
            <option value="inactive" @selected($status === 'inactive')>Inactive</option>
            <option value="featured" @selected($status === 'featured')>Featured</option>
        </select>
        <button type="submit" class="rounded-lg bg-xpert-violet px-4 py-2.5 text-sm font-bold text-white">Filter</button>
    </form>

    <div
        x-show="someChecked"
        x-cloak
        class="sticky top-16 z-10 flex flex-wrap items-center gap-2 rounded-xl bg-xpert-ink px-4 py-3 text-white shadow-lg"
    >
        <span class="text-sm font-semibold" x-text="`${selected.length} selected`"></span>
        <div class="flex flex-wrap gap-2 ml-auto">
            <button type="button" @click="submitBulk('activate')" class="rounded-lg bg-emerald-500/20 px-3 py-1.5 text-xs font-bold text-emerald-200 ring-1 ring-emerald-400/40 hover:bg-emerald-500/30">Activate</button>
            <button type="button" @click="submitBulk('deactivate')" class="rounded-lg bg-amber-500/20 px-3 py-1.5 text-xs font-bold text-amber-200 ring-1 ring-amber-400/40 hover:bg-amber-500/30">Set inactive</button>
            <button type="button" @click="submitBulk('feature')" class="rounded-lg bg-sky-500/20 px-3 py-1.5 text-xs font-bold text-sky-200 ring-1 ring-sky-400/40 hover:bg-sky-500/30">Feature</button>
            <button type="button" @click="submitBulk('unfeature')" class="rounded-lg bg-white/10 px-3 py-1.5 text-xs font-bold text-white/80 ring-1 ring-white/20 hover:bg-white/15">Unfeature</button>
            <button type="button" @click="submitBulk('delete')" class="rounded-lg bg-red-500/20 px-3 py-1.5 text-xs font-bold text-red-200 ring-1 ring-red-400/40 hover:bg-red-500/30">Delete</button>
        </div>
    </div>

    <form x-ref="bulkForm" method="POST" action="{{ route('admin.cms.clientele.bulk') }}" class="hidden">
        @csrf
        <input type="hidden" name="action" x-ref="bulkAction" value="">
        <template x-for="id in selected" :key="id">
            <input type="hidden" name="ids[]" :value="id">
        </template>
    </form>

    <div class="overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-xpert-slate text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3 w-10">
                            <input
                                type="checkbox"
                                class="rounded border-slate-300 text-xpert-red"
                                :checked="allChecked"
                                @change="toggleAll()"
                            >
                        </th>
                        <th class="px-4 py-3">Logo</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Sector</th>
                        <th class="px-4 py-3">Website</th>
                        <th class="px-4 py-3">Sort</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($logos as $logo)
                        <tr class="hover:bg-xpert-slate/40 transition" :class="selected.includes({{ $logo->id }}) && 'bg-xpert-red/[0.04]'">
                            <td class="px-4 py-3">
                                <input
                                    type="checkbox"
                                    class="rounded border-slate-300 text-xpert-red"
                                    value="{{ $logo->id }}"
                                    x-model.number="selected"
                                >
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-xpert-slate ring-1 ring-slate-100 overflow-hidden">
                                    <img src="{{ asset($logo->logo_path) }}" alt="" class="max-h-full max-w-full object-contain p-1">
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-xpert-ink">{{ $logo->name }}</p>
                                @if ($logo->domain)
                                    <p class="text-xs text-slate-400">{{ $logo->domain }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $logo->sector ?: '—' }}</td>
                            <td class="px-4 py-3">
                                @if ($logo->website_url)
                                    <a href="{{ $logo->website_url }}" target="_blank" class="text-xpert-violet hover:text-xpert-red truncate max-w-[10rem] inline-block">{{ \Illuminate\Support\Str::limit($logo->website_url, 28) }}</a>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $logo->sort_order }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @if ($logo->is_active)
                                        <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700">Active</span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-600">Inactive</span>
                                    @endif
                                    @if ($logo->is_featured)
                                        <span class="rounded-full bg-sky-50 px-2 py-0.5 text-[10px] font-bold text-sky-700">Featured</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                <a
                                    href="{{ route('admin.cms.clientele', array_filter(['q' => $q ?: null, 'status' => $status !== 'all' ? $status : null, 'page' => request('page'), 'edit' => $logo->id])) }}"
                                    class="font-semibold text-xpert-violet hover:text-xpert-red"
                                >Edit</a>
                                <form method="POST" action="{{ route('admin.cms.clientele.destroy', $logo) }}" class="inline" onsubmit="return confirm('Delete {{ addslashes($logo->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-slate-500">No clients found. Add one or adjust filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logos->hasPages())
            <div class="border-t border-slate-100 px-4 py-3">{{ $logos->links() }}</div>
        @endif
    </div>

    @if ($editing)
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4" x-data x-init="$el.querySelector('[data-edit-panel]')?.scrollIntoView({behavior:'smooth', block:'nearest'})">
            <a href="{{ route('admin.cms.clientele', array_filter(['q' => $q ?: null, 'status' => $status !== 'all' ? $status : null, 'page' => request('page')])) }}" class="absolute inset-0 bg-xpert-ink/50" aria-label="Close"></a>
            <div data-edit-panel class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl ring-1 ring-slate-200">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h2 class="text-base font-extrabold text-xpert-ink">Edit — {{ $editing->name }}</h2>
                    <a href="{{ route('admin.cms.clientele', array_filter(['q' => $q ?: null, 'status' => $status !== 'all' ? $status : null, 'page' => request('page')])) }}" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                </div>
                <form method="POST" action="{{ route('admin.cms.clientele.update', $editing) }}" class="grid sm:grid-cols-2 gap-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="edit_id" value="{{ $editing->id }}">
                    @if ($q)<input type="hidden" name="q" value="{{ $q }}">@endif
                    @if ($status !== 'all')<input type="hidden" name="status" value="{{ $status }}">@endif
                    @if (request('page'))<input type="hidden" name="page" value="{{ request('page') }}">@endif
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Name</label>
                        <input type="text" name="name" value="{{ old('name', $editing->name) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Sector</label>
                        <input type="text" name="sector" value="{{ old('sector', $editing->sector) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <x-admin.media-field name="logo_path" :value="old('logo_path', $editing->logo_path)" label="Logo" folder="clients" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Domain</label>
                        <input type="text" name="domain" value="{{ old('domain', $editing->domain) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Website URL</label>
                        <input type="text" name="website_url" value="{{ old('website_url', $editing->website_url) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Sort order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $editing->sort_order) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                    </div>
                    <div class="flex flex-wrap items-center gap-4 self-end pb-1">
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $editing->is_active)) class="rounded border-slate-300 text-xpert-red">
                            Active
                        </label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $editing->is_featured)) class="rounded border-slate-300 text-xpert-red">
                            Featured
                        </label>
                    </div>
                    <div class="sm:col-span-2 flex gap-2">
                        <button type="submit" class="rounded-lg bg-xpert-red px-5 py-2.5 text-sm font-bold text-white">Save changes</button>
                        <a href="{{ route('admin.cms.clientele', array_filter(['q' => $q ?: null, 'status' => $status !== 'all' ? $status : null, 'page' => request('page')])) }}" class="rounded-lg bg-white px-5 py-2.5 text-sm font-bold text-xpert-violet ring-1 ring-slate-200">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
