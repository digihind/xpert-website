{{-- WordPress-style media library modal (shared across admin) --}}
<div
    x-data="xpertMediaLibrary()"
    x-cloak
    x-show="open"
    class="fixed inset-0 z-[80]"
    @keydown.escape.window="close()"
>
    <div class="absolute inset-0 bg-xpert-ink/60 backdrop-blur-[2px]" @click="close()"></div>

    <div class="absolute inset-3 sm:inset-6 lg:inset-10 flex overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-slate-200">
        <div class="flex w-full flex-col">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-4 sm:px-5 py-3.5">
                <div>
                    <h2 class="text-base font-extrabold text-xpert-ink">Media library</h2>
                    <p class="text-xs text-slate-500">Select an existing image or upload a new one</p>
                </div>
                <div class="flex items-center gap-2">
                    <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-xpert-red px-3.5 py-2 text-xs font-bold text-white hover:bg-xpert-red-dark transition">
                        <i class="fa-solid fa-upload"></i>
                        Upload
                        <input type="file" class="hidden" accept="image/*" @change="upload($event)">
                    </label>
                    <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" @click="close()" aria-label="Close">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 px-4 sm:px-5 py-3">
                <div class="relative min-w-[12rem] flex-1">
                    <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input
                        type="search"
                        x-model.debounce.250ms="q"
                        @input="fetchItems()"
                        placeholder="Search media…"
                        class="w-full rounded-xl border-0 bg-xpert-slate py-2 pl-9 pr-3 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-xpert-red/30"
                    >
                </div>
                <select
                    x-model="folder"
                    @change="fetchItems()"
                    class="rounded-xl border-0 bg-xpert-slate py-2 px-3 text-sm ring-1 ring-slate-200"
                >
                    <option value="">All folders</option>
                    <template x-for="f in folders" :key="f">
                        <option :value="f" x-text="f"></option>
                    </template>
                </select>
            </div>

            <div class="flex-1 overflow-y-auto p-4 sm:p-5 bg-slate-50/80">
                <p x-show="loading" class="text-sm text-slate-500">Loading media…</p>
                <p x-show="!loading && items.length === 0" class="text-sm text-slate-500">No images found. Upload one to get started.</p>
                <p x-show="error" class="mb-3 text-sm font-semibold text-red-600" x-text="error"></p>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3">
                    <template x-for="item in items" :key="item.id">
                        <button
                            type="button"
                            @click="selected = item"
                            @dblclick="choose(item)"
                            class="group overflow-hidden rounded-xl bg-white text-left ring-1 transition"
                            :class="selected?.id === item.id ? 'ring-2 ring-xpert-red shadow-md' : 'ring-slate-200 hover:ring-xpert-violet/40'"
                        >
                            <div class="aspect-square bg-xpert-slate flex items-center justify-center overflow-hidden">
                                <img :src="item.url" :alt="item.filename" class="h-full w-full object-contain p-2" loading="lazy">
                            </div>
                            <div class="px-2.5 py-2 border-t border-slate-100">
                                <p class="truncate text-[11px] font-semibold text-xpert-ink" x-text="item.filename"></p>
                                <p class="truncate text-[10px] text-slate-400" x-text="item.folder"></p>
                            </div>
                        </button>
                    </template>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-4 sm:px-5 py-3 bg-white">
                <div class="min-w-0 flex items-center gap-3">
                    <template x-if="selected">
                        <div class="flex items-center gap-3 min-w-0">
                            <img :src="selected.url" alt="" class="h-12 w-12 rounded-lg object-cover ring-1 ring-slate-200">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-xpert-ink" x-text="selected.filename"></p>
                                <p class="truncate text-xs text-slate-500" x-text="selected.path"></p>
                            </div>
                        </div>
                    </template>
                    <p x-show="!selected" class="text-sm text-slate-500">Select an image, then click Use image</p>
                </div>
                <div class="flex gap-2">
                    <button type="button" @click="close()" class="rounded-lg px-4 py-2 text-sm font-bold text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50">Cancel</button>
                    <button
                        type="button"
                        @click="choose(selected)"
                        :disabled="!selected"
                        class="rounded-lg bg-xpert-red px-4 py-2 text-sm font-bold text-white disabled:opacity-40 hover:bg-xpert-red-dark"
                    >
                        Use image
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
