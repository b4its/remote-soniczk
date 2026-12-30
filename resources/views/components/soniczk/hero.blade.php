@props([
    'meta',
    'heroStats',
])

<section class="border-b border-hairline bg-alabaster">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8 lg:py-20">
        <div class="grid gap-10 lg:grid-cols-12 lg:items-start lg:gap-12">
            <div class="lg:col-span-7">
                <div class="mb-5 flex flex-wrap items-center gap-2">
                    <span class="sonic-label border border-hairline bg-paper px-2.5 py-1 text-plum font-medium">
                        {{ $meta['competition'] }}
                    </span>
                    <span class="sonic-label border border-hairline bg-sand-soft px-2.5 py-1 text-ink-muted">
                        Subtema: {{ $meta['subtheme'] }}
                    </span>
                    <span class="sonic-label border border-lavender-border bg-lavender px-2.5 py-1 text-plum">
                        {{ $meta['statusBadge'] }}
                    </span>
                </div>

                <p class="mb-3 font-mono text-xs tracking-[0.06em] text-ink-muted uppercase">
                    Tema: {{ $meta['theme'] }}
                </p>

                <h1 class="text-3xl font-semibold tracking-[-0.025em] text-ink sm:text-4xl lg:text-[2.625rem] lg:leading-[1.12]">
                    SONIC-ZK: Screenless Acoustic-AR &amp; Pembayaran Zero-Knowledge untuk Transaksi Privat bagi Pengguna Tunanetra
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-relaxed text-ink-muted sm:text-[1.0625rem]">
                    {{ $meta['subtitle'] }}
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a
                        href="#purwarupa"
                        class="inline-flex items-center gap-2.5 bg-plum px-5 py-3 text-sm font-medium text-paper transition-colors hover:bg-plum-hover"
                    >
                        <span>Eksplorasi Purwarupa Dual-Perangkat</span>
                        <svg class="h-3.5 w-3.5" viewBox="0 0 12 12" fill="currentColor" aria-hidden="true">
                            <path d="M3 2.25v7.5L9.5 6 3 2.25z" />
                        </svg>
                    </a>
                    <a
                        href="#mekanisme"
                        class="inline-flex items-center gap-2 border border-hairline bg-paper px-5 py-3 text-sm font-medium text-ink transition-colors hover:border-ink/40 hover:bg-sand-soft"
                    >
                        <span>Tinjau Mekanisme 5 Lapisan</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="border border-hairline bg-paper">
                    <div class="flex items-center justify-between border-b border-hairline bg-plum px-4 py-2.5 text-paper">
                        <span class="inline-flex items-center gap-2 font-mono text-[11px] tracking-[0.08em] uppercase">
                            <x-soniczk.brand-mark tone="light" />
                            <span>{{ $meta['terminalCode'] }} · ARSITEKTUR RINGKAS</span>
                        </span>
                        <span class="font-mono text-[10px] tracking-[0.08em] text-paper/80 uppercase">CONCEPT SPEC</span>
                    </div>

                    <div class="p-5">
                        <div class="grid grid-cols-2 gap-3 border-b border-hairline pb-4">
                            <div class="border border-hairline bg-alabaster p-3">
                                <span class="sonic-label text-ink-muted">DOMAIN PENGGUNA</span>
                                <p class="mt-1 text-sm font-semibold text-ink">Kacamata &amp; Ponsel Pribadi</p>
                                <p class="mt-1 text-xs leading-snug text-ink-muted">Audio konduksi tulang, pelacakan gestur lokal, PIN/biometrik &amp; ZKP.</p>
                            </div>
                            <div class="border border-obsidian-border bg-obsidian p-3 text-paper">
                                <span class="sonic-label text-plum-soft">TERMINAL PUBLIK</span>
                                <p class="mt-1 text-sm font-semibold text-paper">Layar Terkunci Privat</p>
                                <p class="mt-1 text-xs leading-snug text-paper/75">Hanya menerima nonce NFC &amp; bukti ZKP; nol input PIN di kaca publik.</p>
                            </div>
                        </div>

                        <div class="mt-4 space-y-2.5">
                            <div class="flex items-center justify-between border-b border-hairline pb-2 text-xs">
                                <span class="text-ink-muted">Saluran Audio Privat</span>
                                <span class="font-mono text-[11px] text-ink">Konduksi Tulang 3-Arah</span>
                            </div>
                            <div class="flex items-center justify-between border-b border-hairline pb-2 text-xs">
                                <span class="text-ink-muted">Opsi Input Nonvisual</span>
                                <span class="font-mono text-[11px] text-ink">Gestur 3-Zona / Pocket Clicker</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-ink-muted">Status Bukti Riset</span>
                                <span class="font-mono text-[11px] text-plum font-medium">Usulan Konseptual (Perlu Validasi)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-10 grid gap-px border border-hairline bg-hairline sm:grid-cols-3">
            @foreach ($heroStats as $stat)
                <div class="bg-paper p-5 sm:p-6">
                    <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
                        <span class="text-2xl font-semibold tracking-tight text-ink sm:text-3xl">{{ $stat['value'] }}</span>
                        <span class="sonic-label shrink-0 text-plum">{{ $stat['citation'] }}</span>
                    </div>
                    <p class="mt-1.5 text-sm font-medium text-ink">{{ $stat['label'] }}</p>
                    <p class="mt-1 text-xs leading-relaxed text-ink-muted">{{ $stat['detail'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
