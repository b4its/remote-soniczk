@props([
    'validationRoadmap',
    'sdgImpacts',
    'conclusion',
    'references',
])

@php
    $refCategories = collect($references)->pluck('category')->unique()->values();
@endphp

<section id="validasi-referensi" class="scroll-mt-20 border-b border-hairline bg-alabaster py-14 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Validation Roadmap --}}
        <div>
            <span class="sonic-label text-plum">BAGIAN 05 · RENCANA VALIDASI &amp; PERAN PEMUDA</span>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                Peta Jalan Uji Bertahap, Kontribusi Pemuda, dan Dampak Potensial SDGs
            </h2>

            <div class="mt-8 grid gap-6 lg:grid-cols-3">
                @foreach ($validationRoadmap as $stage)
                    <div class="flex flex-col justify-between border border-hairline bg-paper p-6">
                        <div>
                            <span class="sonic-label text-plum">{{ $stage['phase'] }}</span>
                            <h3 class="mt-2 text-lg font-semibold text-ink">{{ $stage['title'] }}</h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-ink-muted">{{ $stage['description'] }}</p>
                        </div>

                        <div class="mt-5 border-t border-hairline pt-4">
                            <span class="sonic-label text-ink-muted">METRIK EVALUASI KUNCI</span>
                            <ul class="mt-2 space-y-1.5 text-xs text-ink">
                                @foreach ($stage['metrics'] as $metric)
                                    <li class="flex items-start gap-2">
                                        <span class="font-mono text-plum" aria-hidden="true">·</span>
                                        <span>{{ $metric }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- SDGs & Conclusion --}}
        <div class="mt-12 grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <span class="sonic-label text-plum">POTENSI KONTRIBUSI SDGs</span>
                <div class="mt-3 space-y-3">
                    @foreach ($sdgImpacts as $sdg)
                        <div class="border border-hairline bg-paper p-4">
                            <span class="font-mono text-[11px] font-semibold text-plum uppercase">{{ $sdg['goal'] }}</span>
                            <h3 class="mt-1 text-sm font-semibold text-ink">{{ $sdg['title'] }}</h3>
                            <p class="mt-1 text-xs leading-relaxed text-ink-muted">{{ $sdg['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="flex h-full flex-col justify-between border border-obsidian-border bg-obsidian p-7 text-paper sm:p-9">
                    <div>
                        <span class="sonic-label text-plum-soft">KESIMPULAN &amp; PERAN GENERASI MUDA</span>
                        <h3 class="mt-3 text-2xl font-semibold tracking-tight text-paper">{{ $conclusion['headline'] }}</h3>
                        <p class="mt-4 text-sm leading-relaxed text-paper/80">{{ $conclusion['body'] }}</p>
                    </div>

                    <div class="mt-6 border-t border-obsidian-border pt-5">
                        <span class="sonic-label text-plum-soft">PERAN GENERASI MUDA</span>
                        <p class="mt-1.5 text-xs leading-relaxed text-paper/85">{{ $conclusion['youthRole'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Searchable Academic References --}}
        <div id="referensi" class="scroll-mt-20 mt-16 border-t border-hairline pt-12">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                <div>
                    <span class="sonic-label text-plum">DAFTAR REFERENSI ({{ count($references) }} SUMBER)</span>
                    <h3 class="mt-1 text-xl font-semibold text-ink">Pustaka Ilmiah, Standar Industri &amp; Kebijakan</h3>
                </div>

                <div class="flex flex-col items-stretch gap-2.5 lg:items-end">
                    <label for="ref-search-input" class="sr-only">Cari referensi</label>
                    <input
                        id="ref-search-input"
                        type="search"
                        placeholder="Cari penulis, tahun, atau topik..."
                        class="w-full border border-hairline bg-paper px-3.5 py-2 text-xs text-ink placeholder:text-ink-muted sm:w-80"
                    >
                    <div class="flex flex-wrap gap-1" role="group" aria-label="Filter kategori referensi">
                        <button
                            type="button"
                            data-ref-filter="all"
                            class="ref-filter-btn border border-plum bg-plum px-2.5 py-1.5 font-mono text-[10px] uppercase text-paper"
                        >
                            Semua
                        </button>
                        @foreach ($refCategories as $category)
                            <button
                                type="button"
                                data-ref-filter="{{ $category }}"
                                class="ref-filter-btn border border-hairline bg-paper px-2.5 py-1.5 font-mono text-[10px] uppercase text-ink-muted hover:text-ink"
                            >
                                {{ $category }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <ol id="ref-list" class="mt-6 grid gap-3 md:grid-cols-2">
                @foreach ($references as $index => $ref)
                    <li
                        data-ref-item
                        data-ref-category="{{ $ref['category'] }}"
                        data-ref-text="{{ strtolower($ref['citation'] . ' ' . $ref['category']) }}"
                        class="flex flex-col justify-between border border-hairline bg-paper p-4 text-xs"
                    >
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[10px] text-plum uppercase">[{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}] {{ $ref['category'] }}</span>
                            </div>
                            <p class="mt-1.5 leading-relaxed text-ink">{{ $ref['citation'] }}</p>
                        </div>

                        @if ($ref['url'] !== '')
                            <a
                                href="{{ $ref['url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-2.5 inline-flex items-center gap-1 font-mono text-[10px] text-plum underline underline-offset-4 hover:text-plum-hover break-all"
                            >
                                <span>{{ $ref['url'] }}</span>
                                <span aria-hidden="true">↗</span>
                            </a>
                        @endif
                    </li>
                @endforeach
            </ol>

            <p id="ref-empty-state" class="hidden mt-6 border border-hairline bg-paper p-6 text-center text-xs text-ink-muted">
                Tidak ada referensi yang cocok dengan kata kunci pencarian Anda.
            </p>
        </div>
    </div>
</section>
