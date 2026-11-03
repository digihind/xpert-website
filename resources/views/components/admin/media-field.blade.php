@props([
    'name',
    'value' => '',
    'label' => 'Image',
    'folder' => 'media',
    'help' => 'Click to choose from the media library or upload a new image.',
])

@php
    $initial = \App\Support\MediaUrl::normalize(old($name, $value));
    $previewUrl = $initial !== '' ? \App\Support\MediaUrl::url($initial) : '';
@endphp

<div
    class="w-full"
    x-data="{
        value: @js($initial),
        preview: @js($previewUrl),
        openPicker() {
            window.XpertMedia?.open({
                folder: @js($folder),
                current: this.value,
                onSelect: (item) => {
                    this.value = item.path;
                    this.preview = item.url;
                }
            });
        },
        clear() {
            this.value = '';
            this.preview = '';
        }
    }"
>
    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">{{ $label }}</label>
    <input type="hidden" name="{{ $name }}" :value="value">

    <div class="flex flex-col sm:flex-row gap-3">
        <button
            type="button"
            @click="openPicker()"
            class="group relative flex h-36 w-full sm:w-56 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-xpert-slate ring-1 ring-slate-200 transition hover:ring-xpert-red"
        >
            <template x-if="preview">
                <img :src="preview" alt="" class="absolute inset-0 h-full w-full object-cover">
            </template>
            <template x-if="!preview">
                <span class="flex flex-col items-center gap-2 px-4 text-center text-slate-500">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-xpert-violet ring-1 ring-slate-200">
                        <i class="fa-solid fa-image text-lg"></i>
                    </span>
                    <span class="text-xs font-bold">Select or upload image</span>
                </span>
            </template>
            <span class="absolute inset-x-0 bottom-0 bg-black/55 px-3 py-2 text-[11px] font-bold text-white opacity-0 transition group-hover:opacity-100">
                Open media library
            </span>
        </button>

        <div class="flex flex-1 flex-col justify-center gap-2">
            <p class="text-sm text-slate-600">{{ $help }}</p>
            <p class="text-xs text-slate-400 truncate" x-show="value" x-text="value" x-cloak></p>
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="openPicker()" class="rounded-lg bg-xpert-violet px-3 py-2 text-xs font-bold text-white hover:bg-xpert-plum transition">
                    Choose image
                </button>
                <button type="button" @click="clear()" x-show="value" x-cloak class="rounded-lg bg-white px-3 py-2 text-xs font-bold text-slate-600 ring-1 ring-slate-200 hover:text-red-600 transition">
                    Remove
                </button>
            </div>
        </div>
    </div>
</div>
