@extends('layouts.admin')

@section('title', 'Our Locations')
@section('eyebrow', 'CMS')
@section('heading', 'Our Locations')

@section('content')
<div class="grid lg:grid-cols-5 gap-6">
    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('admin.cms.locations.store') }}" class="rounded-2xl bg-white p-6 ring-1 ring-slate-200 space-y-3">
            @csrf
            <h2 class="text-base font-extrabold text-xpert-ink">Add location</h2>
            <input type="text" name="name" placeholder="Hub name" required value="{{ old('name') }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            <input type="text" name="code" placeholder="Code (optional)" value="{{ old('code') }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            <div class="grid grid-cols-2 gap-3">
                <input type="text" name="city" placeholder="City" required value="{{ old('city') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                <input type="text" name="state" placeholder="State" required value="{{ old('state') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <input type="text" name="pincode" placeholder="Pincode" required value="{{ old('pincode') }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            <textarea name="address" rows="2" placeholder="Address" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('address') }}</textarea>
            <input type="text" name="phone" placeholder="Phone" value="{{ old('phone') }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            <x-admin.media-field name="image_path" :value="old('image_path')" label="Office image" folder="locations" />
            <select name="type" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                @foreach (['hq' => 'Head Office', 'regional' => 'Regional', 'branch' => 'Branch', 'franchise' => 'Franchise'] as $val => $label)
                    <option value="{{ $val }}" @selected(old('type') === $val)>{{ $label }}</option>
                @endforeach
            </select>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-xpert-red">
                Active
            </label>
            <button type="submit" class="w-full rounded-lg bg-xpert-red py-2.5 text-sm font-bold text-white">Add location</button>
        </form>
    </div>

    <div class="lg:col-span-3 space-y-4">
        @forelse ($hubs as $hub)
            <form method="POST" action="{{ route('admin.cms.locations.update', $hub) }}" class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 space-y-3">
                @csrf
                @method('PUT')
                <div class="grid sm:grid-cols-2 gap-3">
                    <input type="text" name="name" value="{{ $hub->name }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    <input type="text" name="code" value="{{ $hub->code }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    <input type="text" name="city" value="{{ $hub->city }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    <input type="text" name="state" value="{{ $hub->state }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    <input type="text" name="pincode" value="{{ $hub->pincode }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    <select name="type" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        @foreach (['hq', 'regional', 'branch', 'franchise'] as $type)
                            <option value="{{ $type }}" @selected($hub->type === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                    <textarea name="address" rows="2" class="sm:col-span-2 rounded-lg border border-slate-200 px-3 py-2 text-sm">{{ $hub->address }}</textarea>
                    <input type="text" name="phone" value="{{ $hub->phone }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    <input type="email" name="email" value="{{ $hub->email }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                    <div class="sm:col-span-2">
                        <x-admin.media-field name="image_path" :value="$hub->image_path" label="Office image" folder="locations" />
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_active" value="1" @checked($hub->is_active) class="rounded border-slate-300 text-xpert-red">
                        Active
                    </label>
                    <button type="submit" class="rounded-lg bg-xpert-violet px-4 py-2 text-xs font-bold text-white">Save</button>
                </div>
            </form>
            <form method="POST" action="{{ route('admin.cms.locations.destroy', $hub) }}" class="-mt-2 text-right" onsubmit="return confirm('Delete this location?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Delete</button>
            </form>
        @empty
            <div class="rounded-2xl bg-white p-8 text-center text-sm text-slate-500 ring-1 ring-slate-200">No locations yet.</div>
        @endforelse
    </div>
</div>
@endsection
