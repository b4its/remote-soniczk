@props([
    'conceptualFigures',
])

<section id="arsitektur" class="scroll-mt-20 border-b border-hairline bg-paper py-14 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="sonic-label text-plum">BAGIAN 02 · ARSITEKTUR PERANGKAT &amp; BATAS PRIVASI</span>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                Antarmuka Akustik Privat, Domain Kriptografi, dan Jalur Cadangan Taktil
            </h2>
            <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                Ketiga ilustrasi skematik berikut memvisualisasikan Gambar 1 hingga Gambar 3 dari rancangan konseptual SONIC-ZK.
            </p>
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            {{-- Gambar 1 --}}
            <figure class="flex flex-col justify-between border border-hairline bg-alabaster p-6">
                <div>
                    <div class="flex items-center justify-between gap-3 border-b border-hairline pb-3">
                        <span class="sonic-label shrink-0 text-plum">{{ $conceptualFigures[0]['code'] }}</span>
                        <span class="font-mono text-[10px] text-right text-ink-muted uppercase">PERANGKAT &amp; NFC</span>
                    </div>

                    {{-- Schematic SVG: Eyewear + 3-Zone Hand Gesture + NFC Phone --}}
                    <div class="my-5 border border-hairline bg-paper p-4">
                        <svg viewBox="0 0 320 190" class="w-full h-auto" role="img" aria-label="Diagram konsep kacamata konduksi tulang berkamera pelacak tangan, tiga zona gestur, dan NFC terminal">
                            {{-- Eyewear Frame --}}
                            <rect x="30" y="18" width="94" height="22" rx="4" fill="#161213" />
                            <rect x="40" y="23" width="28" height="12" rx="2" fill="#20191B" stroke="#9B7E90" stroke-width="1" />
                            <rect x="78" y="23" width="28" height="12" rx="2" fill="#20191B" stroke="#9B7E90" stroke-width="1" />
                            <circle cx="121" cy="29" r="3" fill="#AC4229" />
                            <text x="30" y="12" font-family="monospace" font-size="8" fill="#513347">KACAMATA KONDUKSI TULANG + KAMERA</text>

                            {{-- Audio wave to temporal bone --}}
                            <path d="M22 25c-4 3-4 7 0 10M17 22c-6 5-6 11 0 16" fill="none" stroke="#513347" stroke-width="1.3" />

                            {{-- Camera FOV Cone pointing down to 3-zone hand space --}}
                            <polygon points="121,34 45,112 185,112" fill="#EFE6EE" fill-opacity="0.7" stroke="#9B7E90" stroke-dasharray="3 3" stroke-width="1" />

                            {{-- 3 Spatial Menu Zones --}}
                            <rect x="35" y="116" width="44" height="28" fill="#EDE6DE" stroke="#E2DAD2" />
                            <text x="57" y="129" text-anchor="middle" font-family="monospace" font-size="8" fill="#1B1718">KIRI</text>
                            <text x="57" y="139" text-anchor="middle" font-family="monospace" font-size="7" fill="#6C6360">Rp100rb</text>

                            <rect x="88" y="116" width="44" height="28" fill="#EDE6DE" stroke="#E2DAD2" />
                            <text x="110" y="129" text-anchor="middle" font-family="monospace" font-size="8" fill="#1B1718">TENGAH</text>
                            <text x="110" y="139" text-anchor="middle" font-family="monospace" font-size="7" fill="#6C6360">Rp300rb</text>

                            <rect x="141" y="116" width="44" height="28" fill="#513347" />
                            <text x="163" y="129" text-anchor="middle" font-family="monospace" font-size="8" fill="#FFFFFF">KANAN</text>
                            <text x="163" y="139" text-anchor="middle" font-family="monospace" font-size="7" fill="#EFE6EE">Rp500rb</text>

                            {{-- Hand Gesture Pointer --}}
                            <circle cx="163" cy="95" r="7" fill="#513347" fill-opacity="0.18" stroke="#513347" stroke-width="1.2" />
                            <path d="M163 102v12" stroke="#513347" stroke-width="1.5" />

                            {{-- Phone & Terminal NFC Pad --}}
                            <rect x="215" y="42" width="84" height="122" fill="#FAF8F5" stroke="#1B1718" stroke-width="1.2" />
                            <rect x="215" y="42" width="84" height="16" fill="#513347" />
                            <text x="257" y="53" text-anchor="middle" font-family="monospace" font-size="7" fill="#FFFFFF">TERMINAL NFC</text>
                            <rect x="234" y="80" width="24" height="44" rx="2" fill="#FFFFFF" stroke="#513347" stroke-width="1.4" />
                            <path d="M266 94c3 4 3 12 0 16M272 90c5 6 5 18 0 24" fill="none" stroke="#513347" stroke-width="1.4" />
                            <text x="257" y="148" text-anchor="middle" font-family="monospace" font-size="7" fill="#6C6360">TAP NONCE EMV</text>
                        </svg>
                    </div>

                    <h3 class="text-base font-semibold text-ink">{{ $conceptualFigures[0]['title'] }}</h3>
                </div>
                <figcaption class="mt-2 text-xs leading-relaxed text-ink-muted">
                    {{ $conceptualFigures[0]['caption'] }}
                </figcaption>
            </figure>

            {{-- Gambar 2 --}}
            <figure class="flex flex-col justify-between border border-hairline bg-alabaster p-6">
                <div>
                    <div class="flex items-center justify-between gap-3 border-b border-hairline pb-3">
                        <span class="sonic-label shrink-0 text-plum">{{ $conceptualFigures[1]['code'] }}</span>
                        <span class="font-mono text-[10px] text-right text-ink-muted uppercase">BATAS PRIVASI ZKP</span>
                    </div>

                    {{-- Schematic SVG: Domain Separation Block Diagram --}}
                    <div class="my-5 border border-hairline bg-paper p-4">
                        <svg viewBox="0 0 320 190" class="w-full h-auto" role="img" aria-label="Diagram blok SONIC-ZK yang memisahkan domain rahasia pengguna dan domain terminal publik">
                            {{-- User Private Domain --}}
                            <rect x="10" y="14" width="142" height="162" fill="#FAF8F5" stroke="#513347" stroke-width="1.4" />
                            <rect x="10" y="14" width="142" height="18" fill="#513347" />
                            <text x="81" y="26" text-anchor="middle" font-family="monospace" font-size="7.5" fill="#FFFFFF">DOMAIN PENGGUNA (PRIVAT)</text>

                            <rect x="20" y="42" width="122" height="28" fill="#FFFFFF" stroke="#E2DAD2" />
                            <text x="81" y="54" text-anchor="middle" font-family="monospace" font-size="7.5" fill="#1B1718">ACOUSTIC-AR + EDGE-AI</text>
                            <text x="81" y="64" text-anchor="middle" font-family="sans-serif" font-size="7" fill="#6C6360">Video tetap lokal, tidak dikirim</text>

                            <rect x="20" y="78" width="122" height="32" fill="#FFFFFF" stroke="#E2DAD2" />
                            <text x="81" y="91" text-anchor="middle" font-family="monospace" font-size="7.5" fill="#1B1718">SECURE ELEMENT &amp; PIN</text>
                            <text x="81" y="102" text-anchor="middle" font-family="sans-serif" font-size="7" fill="#513347">Sidik jari / pola rahasia lokal</text>

                            <rect x="16" y="118" width="130" height="44" fill="#EFE6EE" stroke="#DFD2DE" />
                            <text x="81" y="133" text-anchor="middle" font-family="monospace" font-size="7.2" fill="#513347">PROVER ZERO-KNOWLEDGE</text>
                            <text x="81" y="145" text-anchor="middle" font-family="sans-serif" font-size="6.4" fill="#1B1718">Ikat: Nominal, Pedagang &amp; Nonce</text>
                            <text x="81" y="155" text-anchor="middle" font-family="monospace" font-size="6.5" fill="#6C6360">Nol PIN &amp; Saldo Terbuka</text>

                            {{-- Boundary Line & Transfer Arrows --}}
                            <line x1="164" y1="14" x2="164" y2="176" stroke="#AC4229" stroke-dasharray="4 3" stroke-width="1.2" />
                            <path d="M148 56h32M148 140h32" stroke="#513347" stroke-width="1.5" />
                            <polygon points="180,140 174,137 174,143" fill="#513347" />
                            <polygon points="148,56 154,53 154,59" fill="#513347" />

                            {{-- Terminal Public Domain --}}
                            <rect x="176" y="14" width="134" height="162" fill="#161213" stroke="#342B2F" stroke-width="1.4" />
                            <rect x="176" y="14" width="134" height="18" fill="#20191B" />
                            <text x="243" y="26" text-anchor="middle" font-family="monospace" font-size="7.5" fill="#EFE6EE">TERMINAL PUBLIK</text>

                            <rect x="186" y="42" width="114" height="32" fill="#20191B" stroke="#342B2F" />
                            <text x="243" y="55" text-anchor="middle" font-family="monospace" font-size="7.5" fill="#FFFFFF">SESI NFC + NONCE</text>
                            <text x="243" y="66" text-anchor="middle" font-family="sans-serif" font-size="7" fill="#9B7E90">Kirim nominal &amp; tantangan</text>

                            <rect x="186" y="84" width="114" height="38" fill="#20191B" stroke="#342B2F" />
                            <text x="243" y="98" text-anchor="middle" font-family="monospace" font-size="7.5" fill="#FFFFFF">VERIFIKATOR ZKP</text>
                            <text x="243" y="110" text-anchor="middle" font-family="sans-serif" font-size="7" fill="#9B7E90">Terima bukti &amp; nullifier saja</text>

                            <rect x="186" y="130" width="114" height="32" fill="#513347" />
                            <text x="243" y="144" text-anchor="middle" font-family="monospace" font-size="7.5" fill="#FFFFFF">JARINGAN BANK</text>
                            <text x="243" y="155" text-anchor="middle" font-family="sans-serif" font-size="7" fill="#EFE6EE">Penyelesaian &amp; cek nullifier</text>
                        </svg>
                    </div>

                    <h3 class="text-base font-semibold text-ink">{{ $conceptualFigures[1]['title'] }}</h3>
                </div>
                <figcaption class="mt-2 text-xs leading-relaxed text-ink-muted">
                    {{ $conceptualFigures[1]['caption'] }}
                </figcaption>
            </figure>

            {{-- Gambar 3 --}}
            <figure class="flex flex-col justify-between border border-hairline bg-alabaster p-6">
                <div>
                    <div class="flex items-center justify-between gap-3 border-b border-hairline pb-3">
                        <span class="sonic-label shrink-0 text-plum">{{ $conceptualFigures[2]['code'] }}</span>
                        <span class="font-mono text-[10px] text-right text-ink-muted uppercase">JALUR TAKTIL BLE</span>
                    </div>

                    {{-- Schematic SVG: Pocket Clicker Bluetooth Backup --}}
                    <div class="my-5 border border-hairline bg-paper p-4">
                        <svg viewBox="0 0 320 190" class="w-full h-auto" role="img" aria-label="Konsep mode cadangan tombol saku pocket clicker Bluetooth dengan tiga titik taktil">
                            {{-- Pocket Outline --}}
                            <path d="M26 30h128v95c0 22-22 38-64 38s-64-16-64-38V30z" fill="#EDE6DE" stroke="#6C6360" stroke-dasharray="4 3" stroke-width="1.3" />
                            <text x="90" y="22" text-anchor="middle" font-family="monospace" font-size="7.5" fill="#6C6360">SAKU JAKET / CELANA PENGGUNA</text>

                            {{-- Pocket Clicker Device --}}
                            <rect x="58" y="48" width="64" height="96" rx="10" fill="#161213" stroke="#513347" stroke-width="1.5" />
                            <text x="90" y="64" text-anchor="middle" font-family="monospace" font-size="6.8" fill="#9B7E90">CLICKER</text>

                            {{-- 3 Tactile Dots --}}
                            <circle cx="90" cy="80" r="8" fill="#20191B" stroke="#EFE6EE" stroke-width="1.2" />
                            <circle cx="90" cy="80" r="2" fill="#EFE6EE" />
                            <text x="134" y="83" font-family="monospace" font-size="7" fill="#1B1718">• KIRI</text>

                            <circle cx="90" cy="104" r="8" fill="#20191B" stroke="#EFE6EE" stroke-width="1.2" />
                            <circle cx="87" cy="104" r="1.5" fill="#EFE6EE" />
                            <circle cx="93" cy="104" r="1.5" fill="#EFE6EE" />
                            <text x="134" y="107" font-family="monospace" font-size="7" fill="#1B1718">•• TENGAH</text>

                            <circle cx="90" cy="128" r="8" fill="#513347" stroke="#EFE6EE" stroke-width="1.2" />
                            <circle cx="85.5" cy="128" r="1.3" fill="#FFFFFF" />
                            <circle cx="90" cy="128" r="1.3" fill="#FFFFFF" />
                            <circle cx="94.5" cy="128" r="1.3" fill="#FFFFFF" />
                            <text x="134" y="131" font-family="monospace" font-size="7" fill="#513347">••• KANAN</text>

                            {{-- BLE link to phone --}}
                            <path d="M168 96h44" stroke="#513347" stroke-dasharray="3 2" stroke-width="1.4" />
                            <text x="190" y="89" text-anchor="middle" font-family="monospace" font-size="7" fill="#513347">BLE</text>

                            {{-- Smartphone receiving signal --}}
                            <rect x="218" y="42" width="76" height="114" rx="4" fill="#FAF8F5" stroke="#1B1718" stroke-width="1.3" />
                            <rect x="226" y="54" width="60" height="22" fill="#EFE6EE" />
                            <text x="256" y="67" text-anchor="middle" font-family="monospace" font-size="7" fill="#513347">INPUT SAKU OK</text>
                            <text x="256" y="96" text-anchor="middle" font-family="sans-serif" font-size="7.5" fill="#1B1718">Kamera terhalang,</text>
                            <text x="256" y="107" text-anchor="middle" font-family="sans-serif" font-size="7.5" fill="#1B1718">gelap, atau pakai</text>
                            <text x="256" y="118" text-anchor="middle" font-family="sans-serif" font-size="7.5" fill="#1B1718">sarung tangan</text>
                            <rect x="225" y="130" width="62" height="16" fill="#513347" />
                            <text x="256" y="140.5" text-anchor="middle" font-family="monospace" font-size="6.2" fill="#FFFFFF">BUAT ZKP</text>
                        </svg>
                    </div>

                    <h3 class="text-base font-semibold text-ink">{{ $conceptualFigures[2]['title'] }}</h3>
                </div>
                <figcaption class="mt-2 text-xs leading-relaxed text-ink-muted">
                    {{ $conceptualFigures[2]['caption'] }}
                </figcaption>
            </figure>
        </div>
    </div>
</section>
