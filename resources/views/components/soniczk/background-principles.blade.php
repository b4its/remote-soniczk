@props([
    'backgroundSections',
    'researchPillars',
    'designPrinciples',
])

<section id="latar-belakang" class="scroll-mt-20 border-b border-hairline bg-alabaster py-14 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-12">
            {{-- Left Column: Pendahuluan & Konteks --}}
            <div class="lg:col-span-7">
                <span class="sonic-label text-plum">BAGIAN 01 · PENDAHULUAN &amp; URGENSI</span>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                    Mengapa Terminal Layar Sentuh Publik Memerlukan Pemisahan Domain Privasi
                </h2>

                <div class="mt-8 space-y-6">
                    @foreach ($backgroundSections as $item)
                        <article id="{{ $item['id'] }}" class="border border-hairline bg-paper p-6">
                            <span class="sonic-label text-ink-muted">{{ $item['tag'] }}</span>
                            <h3 class="mt-2 text-lg font-semibold text-ink">{{ $item['title'] }}</h3>
                            <div class="mt-3 space-y-3 text-sm leading-relaxed text-ink-muted">
                                @foreach ($item['paragraphs'] as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            {{-- Right Column: 3 Landasan Penelitian & 4 Prinsip Desain --}}
            <div class="lg:col-span-5 space-y-8">
                <div>
                    <span class="sonic-label text-plum">LANDASAN TEKNOLOGI (3 RANAH TERPISAH)</span>
                    <h3 class="mt-2 text-xl font-semibold tracking-tight text-ink">
                        Fondasi Riset &amp; Batasan Bukti Awal
                    </h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-muted">
                        Literatur di bawah ini menjadi landasan konseptual perancangan SONIC-ZK—bukan bukti bahwa keseluruhan sistem telah matang atau terintegrasi di perbankan saat ini.
                    </p>

                    <div class="mt-5 space-y-4">
                        @foreach ($researchPillars as $pillar)
                            <div class="border border-hairline bg-paper p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-xs font-semibold text-plum">RANAH {{ $pillar['number'] }}</span>
                                    <span class="sonic-label text-ink-muted">LANDASAN KONSEPTUAL</span>
                                </div>
                                <h4 class="mt-1.5 text-base font-semibold text-ink">{{ $pillar['title'] }}</h4>
                                <p class="mt-2 text-xs font-medium leading-relaxed text-ink">{{ $pillar['summary'] }}</p>
                                <p class="mt-2 text-xs leading-relaxed text-ink-muted">{{ $pillar['evidence'] }}</p>
                                <p class="mt-3 border-t border-hairline pt-2.5 text-[11px] leading-relaxed text-plum">
                                    <strong class="font-semibold">Batasan riset:</strong> {{ $pillar['caveat'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <span class="sonic-label text-plum">EMPAT PRINSIP DESAIN SONIC-ZK</span>
                    <div class="mt-3 grid gap-px border border-hairline bg-hairline sm:grid-cols-2 lg:grid-cols-1">
                        @foreach ($designPrinciples as $principle)
                            <div class="bg-paper p-4">
                                <span class="sonic-label text-plum">{{ $principle['code'] }}</span>
                                <h4 class="mt-1 text-sm font-semibold text-ink">{{ $principle['title'] }}</h4>
                                <p class="mt-1 text-xs leading-relaxed text-ink-muted">{{ $principle['description'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
