@extends('layouts.admin')

@section('title', 'Leadership & team')
@section('eyebrow', 'CMS')
@section('heading', 'Leadership & team')

@section('content')
<div class="w-full space-y-6">
    <p class="text-sm text-slate-600">
        <span class="font-bold text-xpert-ink">Leadership</span> shows as detailed profiles on the management page.
        <span class="font-bold text-xpert-ink">Team</span> shows as photo cards (name, designation, office, email/phone icons).
    </p>

    <form method="POST" action="{{ route('admin.cms.team.store') }}" class="rounded-2xl bg-white p-6 ring-1 ring-slate-200 grid sm:grid-cols-2 gap-4">
        @csrf
        <h2 class="sm:col-span-2 text-sm font-extrabold">Add person</h2>
        <div>
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Type</label>
            <select name="member_type" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                @foreach (\App\Models\TeamMember::memberTypes() as $value => $label)
                    <option value="{{ $value }}" @selected(old('member_type', 'leadership') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Name</label><input name="name" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
        <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Designation / role</label><input name="role" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
        <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Office location</label><input name="location" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
        <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Since / tenure line</label><input name="since" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm" placeholder="Leadership profiles only"></div>
        <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Initials</label><input name="initials" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
        <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Email</label><input name="email" type="email" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm" placeholder="Shown as icon on team cards"></div>
        <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Mobile</label><input name="phone" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm" placeholder="Shown as icon on team cards"></div>
        <div class="sm:col-span-2"><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">LinkedIn URL</label><input name="linkedin" type="url" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
        <div class="sm:col-span-2"><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Bio</label><textarea name="body" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm" placeholder="Leadership profiles only"></textarea></div>
        <div class="sm:col-span-2"><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Highlights (one per line)</label><textarea name="highlights_text" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-mono" placeholder="Leadership profiles only"></textarea></div>
        <div class="sm:col-span-2">
            <x-admin.media-field name="photo_path" value="" label="Photo" folder="team" />
        </div>
        <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Sort</label><input type="number" name="sort_order" value="0" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
        <label class="flex items-center gap-2 text-sm sm:col-span-2"><input type="checkbox" name="is_active" value="1" checked class="rounded text-xpert-red"> Active</label>
        <div class="sm:col-span-2"><button class="rounded-lg bg-xpert-red px-5 py-2.5 text-sm font-bold text-white">Add member</button></div>
    </form>

    @foreach ($members as $member)
        <form method="POST" action="{{ route('admin.cms.team.update', $member) }}" class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 grid sm:grid-cols-2 gap-4">
            @csrf
            @method('PUT')
            <div class="sm:col-span-2 flex items-center gap-2">
                <span @class([
                    'inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider',
                    'bg-xpert-violet/10 text-xpert-violet' => $member->isLeadership(),
                    'bg-slate-100 text-slate-600' => ! $member->isLeadership(),
                ])>{{ $member->isLeadership() ? 'Leadership' : 'Team' }}</span>
                <span class="text-sm font-extrabold text-xpert-ink">{{ $member->name }}</span>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Type</label>
                <select name="member_type" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                    @foreach (\App\Models\TeamMember::memberTypes() as $value => $label)
                        <option value="{{ $value }}" @selected(($member->member_type ?: 'leadership') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Name</label><input name="name" value="{{ $member->name }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Designation / role</label><input name="role" value="{{ $member->role }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Office location</label><input name="location" value="{{ $member->location }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Since</label><input name="since" value="{{ $member->since }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Initials</label><input name="initials" value="{{ $member->initials }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Email</label><input name="email" type="email" value="{{ $member->email }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Mobile</label><input name="phone" value="{{ $member->phone }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">LinkedIn</label><input name="linkedin" type="url" value="{{ $member->linkedin }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Bio</label><textarea name="body" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ $member->body }}</textarea></div>
            <div class="sm:col-span-2"><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Highlights</label><textarea name="highlights_text" rows="3" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-mono">{{ collect($member->highlights ?? [])->implode("\n") }}</textarea></div>
            <div class="sm:col-span-2">
                <x-admin.media-field name="photo_path" :value="$member->photo_path" label="Photo" folder="team" />
            </div>
            <div><label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Sort</label><input type="number" name="sort_order" value="{{ $member->sort_order }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm"></div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($member->is_active) class="rounded text-xpert-red"> Active</label>
            <div class="flex gap-2 sm:justify-end">
                <button class="rounded-lg bg-xpert-violet px-4 py-2 text-xs font-bold text-white">Save</button>
                <button form="del-team-{{ $member->id }}" class="rounded-lg bg-red-50 px-4 py-2 text-xs font-bold text-red-700 ring-1 ring-red-200" onclick="return confirm('Delete?')">Delete</button>
            </div>
        </form>
        <form id="del-team-{{ $member->id }}" method="POST" action="{{ route('admin.cms.team.destroy', $member) }}" class="hidden">@csrf @method('DELETE')</form>
    @endforeach
</div>
@endsection
