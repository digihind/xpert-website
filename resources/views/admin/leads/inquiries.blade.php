@extends('layouts.admin')

@php
    $isQuote = $channel === 'quote';
    $pageTitle = $isQuote ? 'Get Quote' : 'Contact';
    $pageRoute = $isQuote ? 'admin.leads.quotes' : 'admin.leads.contact';
    $bulkRoute = 'admin.leads.inquiries.bulk';
@endphp

@section('title', $pageTitle.' leads')
@section('eyebrow', 'Leads')
@section('heading', $pageTitle)

@section('content')
<div
    class="w-full space-y-5"
    x-data="{
        selected: [],
        allIds: @js($leads->pluck('id')->values()),
        get allChecked() { return this.allIds.length > 0 && this.selected.length === this.allIds.length },
        get someChecked() { return this.selected.length > 0 },
        toggleAll() { this.selected = this.allChecked ? [] : [...this.allIds] },
        submitBulk(action) {
            if (! this.someChecked) return;
            const messages = {
                mark_new: 'Mark selected as new?',
                mark_in_progress: 'Mark selected in progress?',
                mark_closed: 'Close selected leads?',
                delete: 'Permanently delete selected leads?',
            };
            if (! confirm(messages[action] || 'Continue?')) return;
            this.$refs.bulkAction.value = action;
            this.$refs.bulkForm.submit();
        }
    }"
>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">{{ $leads->total() }} {{ $isQuote ? 'quote' : 'contact' }} lead(s)</p>
    </div>

    <form method="GET" action="{{ route($pageRoute) }}" class="flex flex-wrap gap-2">
        <input
            type="search"
            name="q"
            value="{{ $q }}"
            placeholder="Search name, email, phone, reference…"
            class="min-w-[16rem] flex-1 rounded-xl border-0 bg-white px-4 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-xpert-red/30"
        >
        <select name="status" class="rounded-xl border-0 bg-white px-3 py-2.5 text-sm ring-1 ring-slate-200">
            <option value="all" @selected($status === 'all')>All statuses</option>
            @foreach ($statuses as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ str_replace('_', ' ', ucfirst($s)) }}</option>
            @endforeach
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
            <button type="button" @click="submitBulk('mark_new')" class="rounded-lg bg-sky-500/20 px-3 py-1.5 text-xs font-bold text-sky-200 ring-1 ring-sky-400/40">New</button>
            <button type="button" @click="submitBulk('mark_in_progress')" class="rounded-lg bg-amber-500/20 px-3 py-1.5 text-xs font-bold text-amber-200 ring-1 ring-amber-400/40">In progress</button>
            <button type="button" @click="submitBulk('mark_closed')" class="rounded-lg bg-slate-500/20 px-3 py-1.5 text-xs font-bold text-slate-200 ring-1 ring-slate-400/40">Close</button>
            <button type="button" @click="submitBulk('delete')" class="rounded-lg bg-red-500/20 px-3 py-1.5 text-xs font-bold text-red-200 ring-1 ring-red-400/40">Delete</button>
        </div>
    </div>

    <form x-ref="bulkForm" method="POST" action="{{ route($bulkRoute) }}" class="hidden">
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
                            <input type="checkbox" class="rounded border-slate-300 text-xpert-red" :checked="allChecked" @change="toggleAll()">
                        </th>
                        <th class="px-4 py-3">Reference</th>
                        <th class="px-4 py-3">Contact</th>
                        @if ($isQuote)
                            <th class="px-4 py-3">Lane</th>
                            <th class="px-4 py-3">Service</th>
                        @else
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Message</th>
                        @endif
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Received</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($leads as $lead)
                        <tr class="hover:bg-xpert-slate/40 transition" :class="selected.includes({{ $lead->id }}) && 'bg-xpert-red/[0.04]'">
                            <td class="px-4 py-3">
                                <input type="checkbox" class="rounded border-slate-300 text-xpert-red" value="{{ $lead->id }}" x-model.number="selected">
                            </td>
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-xpert-ink">{{ $lead->reference_no }}</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-xpert-ink">{{ $lead->contact_name }}</p>
                                <p class="text-xs text-slate-500">{{ $lead->email }}</p>
                                @if ($lead->phone)
                                    <p class="text-xs text-slate-400">{{ $lead->phone }}</p>
                                @endif
                                @if ($lead->company_name)
                                    <p class="text-xs text-slate-400">{{ $lead->company_name }}</p>
                                @endif
                            </td>
                            @if ($isQuote)
                                <td class="px-4 py-3 text-slate-600">
                                    <span class="font-medium">{{ $lead->origin_pincode ?: '—' }}</span>
                                    <span class="text-slate-300">→</span>
                                    <span class="font-medium">{{ $lead->destination_pincode ?: '—' }}</span>
                                </td>
                                <td class="px-4 py-3 text-slate-600 capitalize">{{ $lead->service_interest ?: '—' }}</td>
                            @else
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold uppercase text-slate-600">{{ $lead->type }}</span>
                                </td>
                                <td class="px-4 py-3 text-slate-600 max-w-xs">
                                    <p class="line-clamp-2 text-xs">{{ $lead->message }}</p>
                                </td>
                            @endif
                            <td class="px-4 py-3">
                                @php
                                    $badge = match ($lead->status) {
                                        'new' => 'bg-sky-50 text-sky-700',
                                        'in_progress' => 'bg-amber-50 text-amber-700',
                                        'quoted' => 'bg-violet-50 text-violet-700',
                                        'won' => 'bg-emerald-50 text-emerald-700',
                                        'lost', 'closed' => 'bg-slate-100 text-slate-600',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $badge }}">{{ str_replace('_', ' ', $lead->status) }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $lead->created_at?->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                <a
                                    href="{{ route($pageRoute, array_filter(['q' => $q ?: null, 'status' => $status !== 'all' ? $status : null, 'page' => request('page'), 'view' => $lead->id])) }}"
                                    class="font-semibold text-xpert-violet hover:text-xpert-red"
                                >View</a>
                                <form method="POST" action="{{ route('admin.leads.inquiries.destroy', $lead) }}" class="inline" onsubmit="return confirm('Delete {{ addslashes($lead->reference_no) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-slate-500">No {{ $isQuote ? 'quote' : 'contact' }} leads yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($leads->hasPages())
            <div class="border-t border-slate-100 px-4 py-3">{{ $leads->links() }}</div>
        @endif
    </div>

    @if ($viewing)
        <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4">
            <a href="{{ route($pageRoute, array_filter(['q' => $q ?: null, 'status' => $status !== 'all' ? $status : null, 'page' => request('page')])) }}" class="absolute inset-0 bg-xpert-ink/50" aria-label="Close"></a>
            <div class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl ring-1 ring-slate-200">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ $viewing->reference_no }}</p>
                        <h2 class="text-base font-extrabold text-xpert-ink">{{ $viewing->contact_name }}</h2>
                    </div>
                    <a href="{{ route($pageRoute, array_filter(['q' => $q ?: null, 'status' => $status !== 'all' ? $status : null, 'page' => request('page')])) }}" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                </div>

                <dl class="grid sm:grid-cols-2 gap-3 text-sm mb-6">
                    <div><dt class="text-xs font-bold uppercase text-slate-400">Email</dt><dd><a href="mailto:{{ $viewing->email }}" class="text-xpert-violet font-semibold">{{ $viewing->email }}</a></dd></div>
                    <div><dt class="text-xs font-bold uppercase text-slate-400">Phone</dt><dd>{{ $viewing->phone ?: '—' }}</dd></div>
                    <div><dt class="text-xs font-bold uppercase text-slate-400">Company</dt><dd>{{ $viewing->company_name ?: '—' }}</dd></div>
                    <div><dt class="text-xs font-bold uppercase text-slate-400">Type</dt><dd class="capitalize">{{ $viewing->type }}</dd></div>
                    @if ($isQuote)
                        <div><dt class="text-xs font-bold uppercase text-slate-400">Origin pin</dt><dd>{{ $viewing->origin_pincode ?: '—' }}</dd></div>
                        <div><dt class="text-xs font-bold uppercase text-slate-400">Destination pin</dt><dd>{{ $viewing->destination_pincode ?: '—' }}</dd></div>
                        <div><dt class="text-xs font-bold uppercase text-slate-400">Service</dt><dd class="capitalize">{{ $viewing->service_interest ?: '—' }}</dd></div>
                        <div><dt class="text-xs font-bold uppercase text-slate-400">Weight (kg)</dt><dd>{{ $viewing->approx_weight_kg ?: '—' }}</dd></div>
                    @endif
                    <div class="sm:col-span-2"><dt class="text-xs font-bold uppercase text-slate-400 mb-1">Message / details</dt><dd class="whitespace-pre-wrap rounded-xl bg-xpert-slate px-4 py-3 text-slate-700">{{ $viewing->message ?: '—' }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs font-bold uppercase text-slate-400">Received</dt><dd>{{ $viewing->created_at?->format('d M Y, H:i') }}</dd></div>
                </dl>

                <form method="POST" action="{{ route('admin.leads.inquiries.update', $viewing) }}" class="space-y-4 border-t border-slate-100 pt-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status</label>
                        <select name="status" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                            @foreach ($statuses as $s)
                                <option value="{{ $s }}" @selected(old('status', $viewing->status) === $s)>{{ str_replace('_', ' ', ucfirst($s)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Admin notes</label>
                        <textarea name="admin_notes" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('admin_notes', $viewing->admin_notes) }}</textarea>
                    </div>
                    <button type="submit" class="rounded-lg bg-xpert-red px-5 py-2.5 text-sm font-bold text-white">Save lead</button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
