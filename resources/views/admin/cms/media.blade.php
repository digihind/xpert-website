@extends('layouts.admin')

@section('title', 'Media library')
@section('eyebrow', 'CMS')
@section('heading', 'Media library')

@section('content')
<div class="w-full space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">All site images — upload once, reuse anywhere in the admin.</p>
        <div class="flex flex-wrap gap-2">
            <form method="POST" action="{{ route('admin.cms.media.sync') }}">
                @csrf
                <button type="submit" class="rounded-lg bg-white px-4 py-2 text-xs font-bold text-xpert-violet ring-1 ring-slate-200 hover:ring-xpert-red">
                    Sync from disk
                </button>
            </form>
            <form method="POST" action="{{ route('admin.cms.media.store') }}" enctype="multipart/form-data" class="inline-flex items-center gap-2">
                @csrf
                <input type="hidden" name="folder" value="media">
                <input type="file" name="file" accept="image/*" required class="text-xs">
                <button type="submit" class="rounded-lg bg-xpert-red px-4 py-2 text-xs font-bold text-white">Upload</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
        @forelse ($items as $item)
            <article class="overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200">
                <div class="aspect-square bg-xpert-slate flex items-center justify-center p-2">
                    <img src="{{ $item->url() }}" alt="{{ $item->filename }}" class="max-h-full max-w-full object-contain" loading="lazy">
                </div>
                <div class="border-t border-slate-100 px-3 py-2">
                    <p class="truncate text-xs font-bold text-xpert-ink" title="{{ $item->path }}">{{ $item->filename }}</p>
                    <p class="truncate text-[10px] text-slate-400">{{ $item->folder }}</p>
                    <form method="POST" action="{{ route('admin.cms.media.destroy', $item) }}" class="mt-2" onsubmit="return confirm('Remove from library?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-[11px] font-semibold text-red-600 hover:underline">Remove</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl bg-white p-10 text-center text-sm text-slate-500 ring-1 ring-slate-200">
                No media yet. Upload an image or click Sync from disk.
            </div>
        @endforelse
    </div>

    <div>{{ $items->links() }}</div>
</div>
@endsection
