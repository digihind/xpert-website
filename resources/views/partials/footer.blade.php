@php
    $footer = \App\Support\FooterCms::content();
    $contact = $footer['contact'];
    $visitorTotal = \App\Support\VisitorCounter::formatted();
@endphp
<footer class="bg-xpert-plum text-slate-300 relative overflow-hidden">
    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-xpert-red via-white/40 to-xpert-red"></div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-10">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white">{{ $footer['heading'] }}</h2>
                <p class="mt-2 text-slate-400 text-sm">{{ $footer['subheading'] }}</p>
            </div>
            @if (! empty($footer['socials']))
                <div class="flex gap-3">
                    @foreach ($footer['socials'] as $social)
                        <a
                            href="{{ $social['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 hover:bg-xpert-red transition"
                            aria-label="{{ ucfirst($social['network']) }}"
                        >
                            <i class="fa-brands fa-{{ $social['icon'] }}"></i>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            @php
                $quickToolsIndex = collect($footer['columns'])->search(
                    fn ($col) => strcasecmp((string) ($col['title'] ?? ''), 'Quick Tools') === 0
                );
                if ($quickToolsIndex === false) {
                    // Fallback: last non-contact column
                    $quickToolsIndex = collect($footer['columns'])->keys()->last(
                        fn ($i) => ($footer['columns'][$i]['type'] ?? '') !== 'contact'
                    );
                }
            @endphp
            @foreach ($footer['columns'] as $index => $column)
                <div>
                    <h3 class="text-white font-bold mb-4 tracking-wide">{{ $column['title'] }}</h3>

                    @if ($column['type'] === 'contact')
                        <div class="space-y-3 text-sm">
                            <p class="flex items-start gap-2">
                                <i class="fa-solid fa-location-dot text-xpert-red mt-1"></i>
                                <span>{{ $contact['hq_label'] }}<br>{{ $contact['address'] }}</span>
                            </p>
                            @if ($contact['phone'])
                                <a href="tel:{{ preg_replace('/\D+/', '', $contact['phone']) }}" class="flex items-center gap-2 hover:text-white transition">
                                    <i class="fa-solid fa-phone text-xpert-red"></i>
                                    {{ $contact['phone'] }}
                                </a>
                            @endif
                            @if ($contact['email_info'])
                                <a href="mailto:{{ $contact['email_info'] }}" class="flex items-center gap-2 hover:text-white transition">
                                    <i class="fa-solid fa-envelope text-xpert-red"></i>
                                    {{ $contact['email_info'] }}
                                </a>
                            @endif
                        </div>
                    @else
                        <ul class="space-y-2.5 text-sm">
                            @foreach ($column['links'] as $link)
                                <li>
                                    <a
                                        href="{{ $link['href'] }}"
                                        @if ($link['new_tab']) target="_blank" rel="noopener noreferrer" @endif
                                        class="hover:text-xpert-red transition"
                                    >{{ $link['label'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($index === $quickToolsIndex)
                        <div class="mt-5 max-w-[9.5rem]">
                            <div class="rounded-lg border border-white/10 bg-gradient-to-br from-white/[0.07] to-white/[0.02] px-3 py-2.5">
                                <div class="flex items-center gap-1.5">
                                    <span class="flex h-4 w-4 items-center justify-center rounded-full bg-xpert-red/20">
                                        <i class="fa-solid fa-eye text-[7px] text-xpert-red"></i>
                                    </span>
                                    <span class="text-[8px] font-bold uppercase tracking-[0.16em] text-slate-400">Total visitors</span>
                                </div>
                                <p class="mt-1.5 pl-0.5 text-base font-extrabold leading-none tracking-tight text-white tabular-nums">
                                    {{ $visitorTotal }}
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-500">
            <p>{{ str_replace('{year}', date('Y'), $footer['copyright']) }}</p>
            <p class="text-[11px] text-slate-500 sm:text-right">
                Design &amp; maintained by
                <a
                    href="https://evolvedge.co"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="font-semibold text-slate-300 hover:text-xpert-red transition"
                >Evolvedge Ventures PVT. LTD.</a>
            </p>
        </div>
    </div>
</footer>
