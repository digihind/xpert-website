@extends('layouts.admin')

@section('title', 'Footer menus')
@section('eyebrow', 'Footer')
@section('heading', 'Footer menus')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-slate-500">Manage footer columns and the links under each column. Contact columns use the Contact settings from Footer settings.</p>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.cms.page', 'footer') }}" class="rounded-lg bg-white px-4 py-2 text-xs font-bold text-xpert-violet ring-1 ring-slate-200">Footer settings</a>
        <a href="{{ route('admin.cms.pages.index') }}" class="rounded-lg bg-white px-4 py-2 text-xs font-bold text-xpert-violet ring-1 ring-slate-200">Footer pages</a>
    </div>
</div>

<form method="POST" action="{{ route('admin.cms.footer.columns.store') }}" class="mb-8 rounded-2xl bg-white p-6 ring-1 ring-slate-200 grid sm:grid-cols-4 gap-4">
    @csrf
    <h2 class="sm:col-span-4 text-sm font-extrabold text-xpert-ink">Add column</h2>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Title</label>
        <input name="title" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Type</label>
        <select name="type" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
            <option value="links">Links</option>
            <option value="contact">Contact info</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Sort</label>
        <input type="number" name="sort_order" value="0" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
    </div>
    <div class="flex items-end">
        <button class="w-full rounded-lg bg-xpert-red py-2.5 text-sm font-bold text-white">Add column</button>
    </div>
</form>

<div class="space-y-6">
    @foreach ($columns as $column)
        <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 space-y-4">
            <form method="POST" action="{{ route('admin.cms.footer.columns.update', $column) }}" class="grid sm:grid-cols-5 gap-3 items-end">
                @csrf
                @method('PUT')
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Column title</label>
                    <input name="title" value="{{ $column->title }}" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Type</label>
                    <select name="type" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                        <option value="links" @selected($column->type === 'links')>Links</option>
                        <option value="contact" @selected($column->type === 'contact')>Contact info</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1.5">Sort</label>
                    <input type="number" name="sort_order" value="{{ $column->sort_order }}" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($column->is_active) class="rounded text-xpert-red"> Active</label>
                    <button class="rounded-lg bg-xpert-violet px-3 py-2 text-xs font-bold text-white">Save</button>
                </div>
            </form>
            <form method="POST" action="{{ route('admin.cms.footer.columns.destroy', $column) }}" onsubmit="return confirm('Delete this column and its links?')">
                @csrf
                @method('DELETE')
                <button class="text-xs font-semibold text-red-600 hover:underline">Delete column</button>
            </form>

            @if ($column->type === 'links')
                <div class="border-t border-slate-100 pt-4 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Links</h3>
                    @foreach ($column->links as $link)
                        <form method="POST" action="{{ route('admin.cms.footer.links.update', $link) }}" class="grid sm:grid-cols-6 gap-2 items-end rounded-xl bg-xpert-slate/60 p-3">
                            @csrf
                            @method('PUT')
                            <div class="sm:col-span-2">
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Label</label>
                                <input name="label" value="{{ $link->label }}" class="w-full rounded-lg border border-slate-200 px-2.5 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Type</label>
                                <select name="link_type" class="w-full rounded-lg border border-slate-200 px-2.5 py-2 text-sm">
                                    <option value="route" @selected($link->link_type === 'route')>Site route</option>
                                    <option value="page" @selected($link->link_type === 'page')>CMS page</option>
                                    <option value="url" @selected($link->link_type === 'url')>Custom URL</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Value</label>
                                @if ($link->link_type === 'route')
                                    <select name="link_value" class="w-full rounded-lg border border-slate-200 px-2.5 py-2 text-sm">
                                        @foreach ($routeOptions as $name => $label)
                                            <option value="{{ $name }}" @selected($link->link_value === $name)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                @elseif ($link->link_type === 'page')
                                    <select name="link_value" class="w-full rounded-lg border border-slate-200 px-2.5 py-2 text-sm">
                                        @foreach ($pageOptions as $opt)
                                            <option value="{{ $opt['slug'] }}" @selected($link->link_value === $opt['slug'])>{{ $opt['title'] }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input name="link_value" value="{{ $link->link_value }}" class="w-full rounded-lg border border-slate-200 px-2.5 py-2 text-sm">
                                @endif
                            </div>
                            <div class="flex flex-wrap gap-2 items-center">
                                <input type="number" name="sort_order" value="{{ $link->sort_order }}" class="w-16 rounded-lg border border-slate-200 px-2 py-2 text-sm" title="Sort">
                                <label class="text-xs"><input type="checkbox" name="is_active" value="1" @checked($link->is_active) class="rounded text-xpert-red"> On</label>
                                <label class="text-xs"><input type="checkbox" name="open_in_new_tab" value="1" @checked($link->open_in_new_tab) class="rounded text-xpert-red"> New tab</label>
                                <button class="rounded-lg bg-xpert-violet px-2.5 py-1.5 text-[11px] font-bold text-white">Save</button>
                            </div>
                        </form>
                        <form method="POST" action="{{ route('admin.cms.footer.links.destroy', $link) }}" class="-mt-2 text-right" onsubmit="return confirm('Delete link?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-[11px] font-semibold text-red-600">Delete link</button>
                        </form>
                    @endforeach

                    <form method="POST" action="{{ route('admin.cms.footer.links.store', $column) }}" class="grid sm:grid-cols-6 gap-2 items-end rounded-xl border border-dashed border-slate-300 p-3">
                        @csrf
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Label</label>
                            <input name="label" required class="w-full rounded-lg border border-slate-200 px-2.5 py-2 text-sm" placeholder="Link label">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Type</label>
                            <select name="link_type" class="w-full rounded-lg border border-slate-200 px-2.5 py-2 text-sm">
                                <option value="route">Site route</option>
                                <option value="page">CMS page</option>
                                <option value="url">Custom URL</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Value</label>
                            <input name="link_value" required class="w-full rounded-lg border border-slate-200 px-2.5 py-2 text-sm" placeholder="route name, page slug, or https://…">
                        </div>
                        <div>
                            <button class="w-full rounded-lg bg-xpert-red px-3 py-2 text-xs font-bold text-white">Add link</button>
                        </div>
                    </form>
                    <p class="text-[11px] text-slate-400">Tip: for Site route use names like <code>contact</code>, <code>quote</code>. For CMS page use the page slug (e.g. <code>privacy-policy</code>).</p>
                </div>
            @else
                <p class="text-sm text-slate-500 border-t border-slate-100 pt-4">This column shows contact details from <a href="{{ route('admin.cms.page', 'footer') }}" class="font-semibold text-xpert-violet hover:underline">Footer settings → Contact column</a>.</p>
            @endif
        </div>
    @endforeach
</div>
@endsection
