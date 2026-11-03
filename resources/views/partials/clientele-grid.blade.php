{{-- Clientele: searchable logo wall --}}
<section
    class="relative overflow-hidden py-14 lg:py-16"
    style="background:
        radial-gradient(ellipse 80% 50% at 10% -10%, rgba(229,46,61,0.08), transparent 55%),
        radial-gradient(ellipse 60% 40% at 90% 0%, rgba(58,16,59,0.07), transparent 50%),
        linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);"
    x-data="{
        q: '',
        sector: 'All',
        sectors: @js(array_merge(['All'], $content['sectors'] ?? [])),
        clients: @js($content['clients'] ?? []),
        get filtered() {
            const q = this.q.trim().toLowerCase();
            return this.clients.filter((c) => {
                const sectorOk = this.sector === 'All' || c.sector === this.sector;
                const textOk = !q || c.name.toLowerCase().includes(q);
                return sectorOk && textOk;
            });
        }
    }"
>
    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-xpert-red/40 to-transparent" aria-hidden="true"></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading
            :eyebrow="$content['grid_eyebrow'] ?? 'Partners'"
            :title="$content['grid_title'] ?? 'Trusted by OEMs, tier-1s & logistics partners'"
            :lead="$content['lead']"
        />

        @if (! empty($content['featured']))
            <div class="mt-10 overflow-hidden rounded-2xl bg-xpert-violet/[0.04] ring-1 ring-xpert-violet/10">
                <div class="flex items-center justify-between gap-4 border-b border-xpert-violet/10 px-5 py-3">
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-xpert-violet/70">{{ $content['featured_label'] ?? 'Featured partners' }}</p>
                </div>
                <div class="relative">
                    <div class="flex marquee-track w-max gap-6 px-5 py-5">
                        @php $loopFeatured = array_merge($content['featured'], $content['featured']); @endphp
                        @foreach ($loopFeatured as $brand)
                            <div class="flex h-16 w-44 shrink-0 items-center gap-3 rounded-xl bg-white/90 px-3 ring-1 ring-slate-200/80">
                                <img
                                    src="{{ asset($brand['logo']) }}"
                                    alt="{{ $brand['name'] }}"
                                    class="h-10 w-10 object-contain"
                                    loading="lazy"
                                >
                                <span class="truncate text-xs font-bold text-xpert-violet">{{ $brand['name'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <div class="mt-10 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter by sector">
                <template x-for="s in sectors" :key="s">
                    <button
                        type="button"
                        @click="sector = s"
                        class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition"
                        :class="sector === s
                            ? 'bg-xpert-violet text-white shadow-sm shadow-xpert-violet/20'
                            : 'bg-white text-xpert-violet/80 ring-1 ring-slate-200 hover:ring-xpert-red/40'"
                        x-text="s"
                    ></button>
                </template>
            </div>

            <label class="relative block w-full lg:max-w-xs">
                <span class="sr-only">Search clients</span>
                <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input
                    type="search"
                    x-model.debounce.150ms="q"
                    placeholder="Search by company name…"
                    class="w-full rounded-xl border-0 bg-white py-2.5 pl-9 pr-3 text-sm text-xpert-ink ring-1 ring-slate-200 placeholder:text-slate-400 focus:ring-2 focus:ring-xpert-red/40"
                >
            </label>
        </div>

        <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 sm:gap-4">
            <template x-for="client in filtered" :key="client.name">
                <article class="group flex flex-col items-center gap-3 rounded-2xl bg-white/80 px-3 py-5 text-center ring-1 ring-slate-200/70 transition duration-300 hover:-translate-y-0.5 hover:bg-white hover:ring-xpert-red/30 hover:shadow-[0_12px_30px_-18px_rgba(58,16,59,0.45)]">
                    <div class="flex h-16 w-16 items-center justify-center rounded-xl bg-xpert-slate/80 p-2 ring-1 ring-slate-100 transition group-hover:bg-white">
                        <img
                            :src="`{{ url('/') }}/${client.logo}`"
                            :alt="client.name"
                            class="max-h-full max-w-full object-contain"
                            loading="lazy"
                        >
                    </div>
                    <h3 class="text-[11px] sm:text-xs font-bold leading-snug text-xpert-violet line-clamp-2" x-text="client.name"></h3>
                    <p class="text-[10px] font-medium uppercase tracking-wide text-slate-400 line-clamp-1" x-text="client.sector"></p>
                </article>
            </template>
        </div>

        <p class="mt-8 text-center text-sm text-slate-500" x-show="filtered.length === 0" x-cloak>
            No partners match your search. Try another name or sector.
        </p>
    </div>
</section>
