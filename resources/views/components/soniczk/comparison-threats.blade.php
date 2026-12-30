@props([
    'comparisonRows',
    'threatMatrix',
])

@php
    $threatCategories = collect($threatMatrix)->pluck('category')->unique()->values();
@endphp

<section id="perbandingan-ancaman" class="scroll-mt-20 border-b border-hairline bg-paper py-14 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Comparison Matrix (Table 2) --}}
        <div>
            <div class="max-w-3xl">
                <span class="sonic-label text-plum">BAGIAN 04 · POSISI DESAIN &amp; ANALISIS RISIKO</span>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                    Perbandingan dengan Pendekatan yang Ada &amp; Model Ancaman
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                    SONIC-ZK tidak diposisikan unggul pada seluruh aspek; rancangan ini menukar kebutuhan perangkat keras tambahan dan integrasi bank demi satu capaian inti: memastikan PIN tidak pernah menyentuh terminal publik.
                </p>
            </div>

            <div class="mt-8">
                <div class="mb-3 flex flex-wrap items-baseline justify-between gap-2">
                    <div>
                        <span class="sonic-label text-plum">TABEL 2</span>
                        <h3 class="mt-1 text-lg font-semibold text-ink">Perbandingan SONIC-ZK dengan Metode Pembayaran Aksesibel yang Ada</h3>
                    </div>
                </div>

                <div class="overflow-x-auto border border-hairline bg-alabaster">
                    <table class="w-full min-w-[780px] border-collapse text-left text-xs sm:text-sm">
                        <thead>
                            <tr class="border-b border-hairline bg-sand font-mono text-[11px] tracking-[0.08em] text-ink-muted uppercase">
                                <th scope="col" class="px-4 py-3.5 font-medium">Pendekatan</th>
                                <th scope="col" class="px-4 py-3.5 font-medium">Keluaran Privat</th>
                                <th scope="col" class="px-4 py-3.5 font-medium">Masukan Privat</th>
                                <th scope="col" class="px-4 py-3.5 font-medium">PIN ke Terminal</th>
                                <th scope="col" class="px-4 py-3.5 font-medium">Keterbatasan Utama</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @foreach ($comparisonRows as $row)
                                <tr class="{{ $row['highlight'] ? 'bg-lavender/70 font-medium' : 'bg-paper hover:bg-alabaster' }}">
                                    <td class="px-4 py-4 font-semibold text-ink">
                                        @if ($row['highlight'])
                                            <span class="mr-1.5 inline-block h-2 w-2 bg-plum" aria-hidden="true"></span>
                                        @endif
                                        {{ $row['approach'] }}
                                    </td>
                                    <td class="px-4 py-4 text-ink-muted">{{ $row['privateOutput'] }}</td>
                                    <td class="px-4 py-4 text-ink-muted">{{ $row['privateInput'] }}</td>
                                    <td class="px-4 py-4">
                                        @if ($row['pinToTerminal'] === 'Tidak')
                                            <span class="inline-flex whitespace-nowrap border border-plum/30 bg-lavender px-2 py-0.5 font-mono text-[11px] text-plum">Tidak</span>
                                        @else
                                            <span class="inline-flex whitespace-nowrap border border-terracotta/30 bg-terracotta/10 px-2 py-0.5 font-mono text-[11px] text-terracotta">{{ $row['pinToTerminal'] }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-ink-muted">{{ $row['limitation'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Threat Matrix (Table 3) --}}
        <div class="mt-14">
            <div class="flex flex-col justify-between gap-4 border-b border-hairline pb-5 lg:flex-row lg:items-end">
                <div>
                    <span class="sonic-label text-plum">TABEL 3 · MODEL ANCAMAN &amp; RISIKO RESIDUAL</span>
                    <h3 class="mt-1 text-lg font-semibold text-ink">Daftar Ancaman, Mitigasi Desain, dan Risiko yang Masih Harus Diuji</h3>
                    <p class="mt-1 text-xs text-ink-muted">
                        Rujukan pada tabel ini merupakan dasar identifikasi risiko—bukan bukti bahwa mitigasi SONIC-ZK telah teruji berhasil.
                    </p>
                </div>

                <div class="flex flex-wrap gap-1.5" role="group" aria-label="Filter kategori ancaman">
                    <button
                        type="button"
                        data-threat-filter="all"
                        class="threat-filter-btn border border-plum bg-plum px-3 py-1.5 font-mono text-[10px] uppercase text-paper transition-colors"
                    >
                        Semua (7)
                    </button>
                    @foreach ($threatCategories as $category)
                        <button
                            type="button"
                            data-threat-filter="{{ $category }}"
                            class="threat-filter-btn border border-hairline bg-alabaster px-3 py-1.5 font-mono text-[10px] uppercase text-ink-muted transition-colors hover:text-ink"
                        >
                            {{ $category }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @foreach ($threatMatrix as $item)
                    <article
                        data-threat-card
                        data-threat-category="{{ $item['category'] }}"
                        class="border border-hairline bg-alabaster p-5 transition-colors hover:border-plum/40"
                    >
                        <div class="flex items-center justify-between gap-2 border-b border-hairline pb-2.5">
                            <span class="font-mono text-[11px] font-semibold text-plum">{{ $item['code'] }} · {{ strtoupper($item['category']) }}</span>
                            <span class="font-mono text-[10px] text-ink-muted uppercase">RISIKO RESIDUAL</span>
                        </div>
                        <h4 class="mt-3 text-base font-semibold text-ink">{{ $item['threat'] }}</h4>

                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            <div class="border border-hairline bg-paper p-3">
                                <span class="sonic-label text-ink-muted">MITIGASI PADA DESAIN</span>
                                <p class="mt-1 text-xs leading-relaxed text-ink">{{ $item['mitigation'] }}</p>
                            </div>
                            <div class="border border-lavender-border bg-lavender/45 p-3">
                                <span class="sonic-label text-terracotta">RISIKO RESIDUAL</span>
                                <p class="mt-1 text-xs leading-relaxed text-ink">{{ $item['residualRisk'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
