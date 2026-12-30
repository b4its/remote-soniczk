@props([
    'mechanismLayers',
    'interactionFlow',
])

<section id="mekanisme" class="scroll-mt-20 border-b border-hairline bg-alabaster py-14 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="sonic-label text-plum">BAGIAN 03 · MEKANISME KERJA 5 LAPISAN</span>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                Alur Protokol End-to-End &amp; Cakupan Pengamatan di Ruang Publik
            </h2>
            <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                Setiap lapisan arsitektur memisahkan proses sensitif ke perangkat pribadi dan menandai secara transparan komponen mana yang masih berupa spesifikasi desain atau asumsi interoperabilitas.
            </p>
        </div>

        {{-- 5 Architectural Layers --}}
        <div class="mt-10 grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-5 space-y-2" role="tablist" aria-label="Pilih lapisan arsitektur SONIC-ZK">
                @foreach ($mechanismLayers as $index => $layer)
                    <button
                        type="button"
                        role="tab"
                        data-layer-tab="{{ $layer['step'] }}"
                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                        class="layer-tab-btn flex w-full items-start justify-between gap-4 border p-4 text-left transition-colors {{ $index === 0 ? 'border-plum bg-paper ring-1 ring-plum' : 'border-hairline bg-paper hover:border-plum/40' }}"
                    >
                        <div>
                            <span class="font-mono text-[10px] tracking-[0.08em] text-plum uppercase">LAPISAN {{ $layer['step'] }}</span>
                            <h3 class="mt-1 text-sm font-semibold text-ink">{{ $layer['name'] }}</h3>
                            <p class="mt-0.5 text-xs text-ink-muted">{{ $layer['subtitle'] }}</p>
                        </div>
                        <span class="font-mono text-xs text-ink-muted" aria-hidden="true">→</span>
                    </button>
                @endforeach
            </div>

            <div class="lg:col-span-7">
                @foreach ($mechanismLayers as $index => $layer)
                    <article
                        data-layer-panel="{{ $layer['step'] }}"
                        class="layer-panel {{ $index === 0 ? 'block' : 'hidden' }} h-full border border-hairline bg-paper p-6 sm:p-8"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline pb-4">
                            <span class="sonic-label text-plum">LAPISAN {{ $layer['step'] }} · {{ strtoupper($layer['name']) }}</span>
                            <span class="font-mono text-[10px] text-ink-muted uppercase">SPESIFIKASI ARSITEKTUR</span>
                        </div>
                        <h3 class="mt-5 text-xl font-semibold text-ink">{{ $layer['subtitle'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-ink-muted">{{ $layer['detail'] }}</p>

                        <div class="mt-6 border border-lavender-border bg-lavender/65 p-4">
                            <span class="sonic-label text-plum">CATATAN VALIDASI &amp; STATUS RISET</span>
                            <p class="mt-1 text-xs leading-relaxed text-ink">{{ $layer['status'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        {{-- Tabel 1: Alur Interaksi --}}
        <div class="mt-12">
            <div class="mb-4 flex flex-wrap items-baseline justify-between gap-2">
                <div>
                    <span class="sonic-label text-plum">TABEL 1</span>
                    <h3 class="mt-1 text-lg font-semibold text-ink">Alur Interaksi dan Cakupan Pengamatan Orang di Sekitar</h3>
                </div>
                <span class="font-mono text-[11px] text-ink-muted">5 Langkah Transaksi Privat</span>
            </div>

            <div class="overflow-x-auto border border-hairline bg-paper">
                <table class="w-full min-w-[680px] border-collapse text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-hairline bg-sand-soft font-mono text-[11px] tracking-[0.08em] text-ink-muted uppercase">
                            <th scope="col" class="px-5 py-3.5 font-medium">Langkah</th>
                            <th scope="col" class="px-5 py-3.5 font-medium">Tindakan Pengguna</th>
                            <th scope="col" class="px-5 py-3.5 font-medium">Proses Sistem</th>
                            <th scope="col" class="px-5 py-3.5 font-medium">Yang Terlihat Pengamat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline">
                        @foreach ($interactionFlow as $row)
                            <tr class="transition-colors hover:bg-alabaster">
                                <td class="px-5 py-4 font-mono text-xs font-semibold text-plum whitespace-nowrap">{{ $row['step'] }}</td>
                                <td class="px-5 py-4 text-ink">{{ $row['userAction'] }}</td>
                                <td class="px-5 py-4 text-ink-muted">{{ $row['systemProcess'] }}</td>
                                <td class="px-5 py-4 font-medium text-ink">{{ $row['observerView'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
