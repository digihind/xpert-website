@extends('layouts.admin')

@section('title', $post->exists ? 'Edit post' : 'New post')
@section('eyebrow', 'Blog')
@section('heading', $post->exists ? 'Edit post' : 'New post')

@section('content')
<form method="POST"
      action="{{ $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}"
      class="w-full space-y-5">
    @csrf
    @if ($post->exists)
        @method('PUT')
    @endif

    <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200 space-y-4">
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Title</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Excerpt</label>
            <textarea name="excerpt" rows="2" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Body</label>
            <textarea name="body" rows="10" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('body', $post->body) }}</textarea>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <x-admin.media-field
                    name="cover_image"
                    :value="old('cover_image', $post->cover_image)"
                    label="Cover image"
                    folder="media"
                />
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Category</label>
                <select name="category" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                    @foreach (['news', 'media', 'investor', 'compliance'] as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $post->category) === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Published at</label>
                <input type="datetime-local" name="published_at"
                       value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
            </div>
            <label class="flex items-center gap-2 text-sm pb-2">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published)) class="rounded border-slate-300 text-xpert-red">
                Published
            </label>
        </div>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded-lg bg-xpert-red px-6 py-3 text-sm font-bold text-white">Save post</button>
        <a href="{{ route('admin.blog.index') }}" class="rounded-lg bg-white px-6 py-3 text-sm font-bold text-xpert-violet ring-1 ring-slate-200">Cancel</a>
    </div>
</form>
@endsection
