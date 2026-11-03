@extends('layouts.admin')

@section('title', 'Job requests')
@section('eyebrow', 'Leads')
@section('heading', 'Job requests')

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
                mark_reviewing: 'Mark selected as reviewing?',
                mark_shortlisted: 'Mark selected as shortlisted?',
                mark_rejected: 'Mark selected as rejected?',
                delete: 'Permanently delete selected applications?',
            };
            if (! confirm(messages[action] || 'Continue?')) return;
            this.$refs.bulkAction.value = action;
            this.$refs.bulkForm.submit();
        }
    }"
>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">{{ $leads->total() }} job application(s)</p>
    </div>

    <form method="GET" action="{{ route('admin.leads.jobs') }}" class="flex flex-wrap gap-2">
        <input
            type="search"
            name="q"
            value="{{ $q }}"
            placeholder="Search name, email, phone, position, reference…"
            class="min-w-[16rem] flex-1 rounded-xl border-0 bg-white px-4 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-xpert-red/30"
        >
        <select name="status" class="rounded-xl border-0 bg-white px-3 py-2.5 text-sm ring-1 ring-slate-200">
            <option value="all" @selected($status === 'all')>All statuses</option>
            @foreach ($statuses as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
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
            <button type="button" @click="submitBulk('mark_reviewing')" class="rounded-lg bg-amber-500/20 px-3 py-1.5 text-xs font-bold text-amber-200 ring-1 ring-amber-400/40">Reviewing</button>
            <button type="button" @click="submitBulk('mark_shortlisted')" class="rounded-lg bg-emerald-500/20 px-3 py-1.5 text-xs font-bold text-emerald-200 ring-1 ring-emerald-400/40">Shortlisted</button>
            <button type="button" @click="submitBulk('mark_rejected')" class="rounded-lg bg-rose-500/20 px-3 py-1.5 text-xs font-bold text-rose-200 ring-1 ring-rose-400/40">Rejected</button>
            <button type="button" @click="submitBulk('delete')" class="rounded-lg bg-red-500/20 px-3 py-1.5 text-xs font-bold text-red-200 ring-1 ring-red-400/40">Delete</button>
        </div>
    </div>

    <form x-ref="bulkForm" method="POST" action="{{ route('admin.leads.jobs.bulk') }}" class="hidden">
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
                        <th class="px-4 py-3">Applicant</th>
                        <th class="px-4 py-3">Position</th>
                        <th class="px-4 py-3">Resume</th>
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
                                    <p class="text-xs text-slate-500">{{ $lead->phone }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-semibold text-xpert-ink">{{ $lead->position_title }}</td>
                            <td class="px-4 py-3">
                                @if ($lead->resumeExists())
                                    <a href="{{ route('admin.leads.jobs.resume', $lead) }}" class="text-xs font-bold text-xpert-violet hover:text-xpert-red">
                                        <i class="fa-solid fa-file-arrow-down mr-1"></i>
                                        {{ \Illuminate\Support\Str::limit($lead->resume_original_name ?: 'Download', 28) }}
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span @class([
                                    'inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider',
                                    'bg-sky-50 text-sky-700' => $lead->status === 'new',
                                    'bg-amber-50 text-amber-700' => $lead->status === 'reviewing',
                                    'bg-emerald-50 text-emerald-700' => $lead->status === 'shortlisted',
                                    'bg-rose-50 text-rose-700' => $lead->status === 'rejected',
                                    'bg-violet-50 text-violet-700' => $lead->status === 'hired',
                                ])>{{ $lead->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $lead->created_at?->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a
                                    href="{{ route('admin.leads.jobs', array_filter(['q' => $q ?: null, 'status' => $status !== 'all' ? $status : null, 'page' => request('page'), 'view' => $lead->id])) }}"
                                    class="inline-flex rounded-lg px-2.5 py-1.5 text-xs font-bold text-xpert-violet hover:bg-xpert-slate"
                                >View</a>
                                <form method="POST" action="{{ route('admin.leads.jobs.destroy', $lead) }}" class="inline" onsubmit="return confirm('Delete {{ addslashes($lead->reference_no) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex rounded-lg px-2.5 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-50">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-slate-500">No job applications yet.</td>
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
            <a href="{{ route('admin.leads.jobs', array_filter(['q' => $q ?: null, 'status' => $status !== 'all' ? $status : null, 'page' => request('page')])) }}" class="absolute inset-0 bg-xpert-ink/50" aria-label="Close"></a>
            <div class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl ring-1 ring-slate-200">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ $viewing->reference_no }}</p>
                        <h2 class="text-base font-extrabold text-xpert-ink">{{ $viewing->contact_name }}</h2>
                    </div>
                    <a href="{{ route('admin.leads.jobs', array_filter(['q' => $q ?: null, 'status' => $status !== 'all' ? $status : null, 'page' => request('page')])) }}" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                </div>

                <dl class="grid sm:grid-cols-2 gap-3 text-sm mb-6">
                    <div><dt class="text-xs font-bold uppercase text-slate-400">Email</dt><dd><a href="mailto:{{ $viewing->email }}" class="text-xpert-violet font-semibold">{{ $viewing->email }}</a></dd></div>
                    <div><dt class="text-xs font-bold uppercase text-slate-400">Phone</dt><dd>{{ $viewing->phone ?: '—' }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs font-bold uppercase text-slate-400">Position</dt><dd class="font-bold text-xpert-ink">{{ $viewing->position_title }}</dd></div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-bold uppercase text-slate-400 mb-1">Resume</dt>
                        <dd>
                            @if ($viewing->resumeExists())
                                <a href="{{ route('admin.leads.jobs.resume', $viewing) }}" class="inline-flex items-center gap-2 rounded-lg bg-xpert-slate px-3 py-2 text-sm font-bold text-xpert-violet hover:text-xpert-red">
                                    <i class="fa-solid fa-file-arrow-down"></i>
                                    {{ $viewing->resume_original_name ?: 'Download resume' }}
                                </a>
                            @else
                                —
                            @endif
                        </dd>
                    </div>
                    <div class="sm:col-span-2"><dt class="text-xs font-bold uppercase text-slate-400 mb-1">Cover note</dt><dd class="whitespace-pre-wrap rounded-xl bg-xpert-slate px-4 py-3 text-slate-700">{{ $viewing->message ?: '—' }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs font-bold uppercase text-slate-400">Received</dt><dd>{{ $viewing->created_at?->format('d M Y, H:i') }}</dd></div>
                </dl>

                <form method="POST" action="{{ route('admin.leads.jobs.update', $viewing) }}" class="space-y-4 border-t border-slate-100 pt-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status</label>
                        <select name="status" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                            @foreach ($statuses as $s)
                                <option value="{{ $s }}" @selected(old('status', $viewing->status) === $s)>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Admin notes</label>
                        <textarea name="admin_notes" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('admin_notes', $viewing->admin_notes) }}</textarea>
                    </div>
                    <button type="submit" class="rounded-lg bg-xpert-red px-5 py-2.5 text-sm font-bold text-white">Save application</button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
