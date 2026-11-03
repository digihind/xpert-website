@extends('layouts.admin')

@section('title', 'Blog')
@section('eyebrow', 'Blog')
@section('heading', 'Blog posts')

@section('content')
<div class="mb-5 flex justify-end">
    <a href="{{ route('admin.blog.create') }}" class="rounded-lg bg-xpert-red px-4 py-2.5 text-sm font-bold text-white hover:bg-xpert-red-dark transition">
        + New post
    </a>
</div>

<div class="overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200">
    <table class="min-w-full text-sm">
        <thead class="bg-xpert-slate text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Updated</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($posts as $post)
                <tr>
                    <td class="px-4 py-3 font-semibold text-xpert-ink">{{ $post->title }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $post->category }}</td>
                    <td class="px-4 py-3">
                        @if ($post->is_published)
                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">Published</span>
                        @else
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">Draft</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ $post->updated_at?->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.blog.edit', $post) }}" class="font-semibold text-xpert-violet hover:text-xpert-red">Edit</a>
                        <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" class="inline" onsubmit="return confirm('Delete this post?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-semibold text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-10 text-center text-slate-500">No blog posts yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $posts->links() }}</div>
@endsection
