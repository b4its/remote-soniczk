@props([
    'meta',
    'interactionFlow',
])

<section id="purwarupa" class="scroll-mt-20 border-b border-hairline bg-sand-soft/55 py-14 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="flex flex-col justify-between gap-6 border-b border-hairline pb-8 xl:flex-row xl:items-end">
            <div class="max-w-xl">
                <span class="sonic-label text-plum">SIMULASI ANTARMUKA KONSEPTUAL · DUAL-PERANGKAT</span>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                    Purwarupa Interaktif: Dompet Ponsel &amp; Terminal Publik
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                    Uji alur interaksi lima langkah dari <strong class="font-medium text-ink">Ready to Tap</strong> hingga <strong class="font-medium text-ink">Audio Receipt</strong> yang tersinkronisasi langsung dengan tiga status layar terminal <span class="font-mono text-xs text-ink">{{ $meta['terminalCode'] }}</span>.
                </p>
            </div>

            {{-- Controls Bar --}}
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <div class="inline-flex border border-hairline bg-paper p-0.5" role="group" aria-label="Bahasa layar perangkat">
                    <button
                        type="button"
                        data-sim-lang="en"
                        class="sim-lang-btn px-2.5 py-1.5 font-mono text-[11px] uppercase transition-colors bg-plum text-paper"
                        aria-pressed="true"
                    >
                        EN (UI Ref)
                    </button>
                    <button
                        type="button"
                        data-sim-lang="id"
                        class="sim-lang-btn px-2.5 py-1.5 font-mono text-[11px] uppercase transition-colors text-ink-muted hover:text-ink"
                        aria-pressed="false"
                    >
                        ID
                    </button>
                </div>

                <button
                    type="button"
                    id="sim-audio-toggle"
                    aria-pressed="true"
                    class="inline-flex items-center gap-2 border border-hairline bg-paper px-3 py-2 font-mono text-[11px] uppercase text-ink transition-colors hover:bg-sand"
                >
                    <span class="h-2 w-2 rounded-full bg-plum" id="sim-audio-dot"></span>
                    <span>Audio Spasial: <strong id="sim-audio-label">Aktif</strong></span>
                </button>

                <button
                    type="button"
                    id="sim-observer-toggle"
                    aria-pressed="false"
                    class="inline-flex items-center gap-2 border border-hairline bg-paper px-3 py-2 font-mono text-[11px] uppercase text-ink transition-colors hover:bg-sand"
                >
                    <span>Mode Pengamat</span>
                </button>

                <button
                    type="button"
                    id="sim-autorun-btn"
                    class="inline-flex items-center gap-2 bg-plum px-3.5 py-2 font-mono text-[11px] uppercase text-paper transition-colors hover:bg-plum-hover"
                >
                    <span>Putar Alur 5 Langkah</span>
                </button>
            </div>
        </div>

        {{-- 5-Step Navigation Strip (Matching Image 1 Progression) --}}
        <div class="mt-6 grid grid-cols-2 gap-2 sm:grid-cols-5" role="tablist" aria-label="Tahap layar ponsel SONIC-ZK">
            @foreach ([
                ['step' => 1, 'code' => '01', 'title' => 'Ready to Tap', 'atm' => 'Screen A · Idle'],
                ['step' => 2, 'code' => '02', 'title' => 'Accessibility & Security', 'atm' => 'Screen A · Idle'],
                ['step' => 3, 'code' => '03', 'title' => 'Active Private Session', 'atm' => 'Screen B · Privacy'],
                ['step' => 4, 'code' => '04', 'title' => 'Zero-Knowledge Auth', 'atm' => 'Screen B · Privacy'],
                ['step' => 5, 'code' => '05', 'title' => 'Audio Receipt', 'atm' => 'Screen C · Dispense'],
            ] as $tab)
                <button
                    type="button"
                    role="tab"
                    data-sim-step="{{ $tab['step'] }}"
                    aria-selected="{{ $tab['step'] === 1 ? 'true' : 'false' }}"
                    class="sim-step-tab flex flex-col items-start border border-hairline bg-paper p-3 text-left transition-colors hover:border-plum/50 {{ $tab['step'] === 1 ? 'border-plum ring-1 ring-plum' : '' }}"
                >
                    <span class="font-mono text-[10px] tracking-[0.08em] text-ink-muted uppercase">{{ $tab['code'] }} · {{ $tab['atm'] }}</span>
                    <span class="mt-1 text-xs font-semibold text-ink">{{ $tab['title'] }}</span>
                </button>
            @endforeach
        </div>

        {{-- Dual-Device Live Interactive Stage --}}
        <div class="mt-8 grid gap-8 lg:grid-cols-12 lg:items-start">
            {{-- LEFT: Smartphone Companion Mockup (5 Screens) --}}
            <div class="lg:col-span-5 flex flex-col items-center">
                <div class="mb-3 flex w-full max-w-[340px] items-center justify-between">
                    <span class="sonic-label text-ink-muted">PERANGKAT PENGGUNA · PONSEL</span>
                    <span id="sim-phone-step-badge" class="font-mono text-[11px] text-plum font-medium">01 / 05</span>
                </div>

                <div
                    id="sim-phone-frame"
                    class="relative w-full max-w-[340px] overflow-hidden border border-hairline bg-alabaster shadow-[0_12px_32px_-16px_rgba(27,23,24,0.16)] transition-colors duration-200"
                >
                    {{-- Observer Privacy Shield Overlay (shown when Observer Mode is ON during steps 3-4) --}}
                    <div
                        id="sim-phone-observer-shield"
                        class="hidden absolute inset-0 z-20 flex flex-col items-center justify-center bg-obsidian/95 p-6 text-center text-paper"
                    >
                        <div class="mb-4 flex h-12 w-12 items-center justify-center border border-obsidian-border">
                            <svg class="h-5 w-5 text-plum-soft" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <rect x="4" y="9" width="12" height="8" rx="1" />
                                <path d="M7 9V6.5a3 3 0 016 0V9" />
                            </svg>
                        </div>
                        <span class="sonic-label text-plum-soft">SUDUT PANDANG PENGAMAT</span>
                        <p class="mt-2 text-base font-semibold">Layar Ponsel Gelap / Terlindung</p>
                        <p class="mt-2 text-xs leading-relaxed text-paper/75">
                            Pengamat sekitar tidak melihat menu angka atau PIN. Hanya gerakan jari kecil di dekat dada atau tangan di dalam saku yang terlihat.
                        </p>
                        <button
                            type="button"
                            id="sim-observer-peek-close"
                            class="mt-5 border border-obsidian-border px-3 py-1.5 font-mono text-[10px] uppercase text-paper hover:bg-obsidian-panel"
                        >
                            Kembali ke Mode Pengguna
                        </button>
                    </div>

                    {{-- Phone Screen 01: Ready to Tap --}}
                    <div data-phone-screen="1" class="flex min-h-[560px] flex-col justify-between bg-alabaster p-5">
                        <div>
                            <div class="flex items-center justify-between border-b border-hairline pb-3">
                                <span class="inline-flex items-center gap-2">
                                    <x-soniczk.brand-mark />
                                    <span class="font-mono text-[11px] font-semibold tracking-[0.12em] uppercase">SONIC-ZK</span>
                                </span>
                                <span class="font-mono text-[10px] tracking-[0.08em] text-ink-muted uppercase" data-i18n="phone.s1.status">NFC READY</span>
                            </div>

                            <div class="mt-6">
                                <p class="sonic-label text-ink-muted" data-i18n="phone.s1.eyebrow">CONTACTLESS WITHDRAWAL</p>
                                <h3 class="mt-1.5 text-[1.75rem] leading-tight font-semibold tracking-tight text-ink" data-i18n="phone.s1.title">Ready to tap.</h3>
                            </div>

                            <div class="mt-5 divide-y divide-hairline border border-hairline bg-paper">
                                <div class="flex items-center justify-between px-3.5 py-2.5 text-xs">
                                    <span class="inline-flex items-center gap-2.5 text-ink">
                                        <svg class="h-4 w-4 text-plum" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                                            <path d="M3 9.5a5 5 0 0110 0v2a1.5 1.5 0 01-3 0V9.5M3 9.5v2a1.5 1.5 0 003 0V9.5" />
                                        </svg>
                                        <span data-i18n="phone.s1.eyewear">Bone-Conduction Eyewear</span>
                                    </span>
                                    <span class="font-mono text-[11px] text-ink-muted">• 85%</span>
                                </div>
                                <div class="flex items-center justify-between px-3.5 py-2.5 text-xs">
                                    <span class="inline-flex items-center gap-2.5 text-ink">
                                        <svg class="h-4 w-4 text-plum" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                                            <rect x="5" y="2" width="6" height="12" rx="1" />
                                            <circle cx="8" cy="5.5" r="0.75" fill="currentColor" />
                                            <circle cx="8" cy="8" r="0.75" fill="currentColor" />
                                            <circle cx="8" cy="10.5" r="0.75" fill="currentColor" />
                                        </svg>
                                        <span data-i18n="phone.s1.clicker">Pocket Clicker</span>
                                    </span>
                                    <span class="font-mono text-[11px] text-plum" data-i18n="phone.s1.active">• Active</span>
                                </div>
                            </div>

                            {{-- NFC Pad Visual --}}
                            <button
                                type="button"
                                id="sim-tap-nfc-btn"
                                class="group mt-5 flex w-full flex-col items-center justify-center bg-sand px-4 py-8 text-center transition-colors hover:bg-sand/80"
                                title="Klik untuk mensimulasikan penempelan NFC ke terminal"
                            >
                                <div class="relative flex h-24 w-32 items-center justify-center">
                                    <span class="absolute top-0 left-0 h-3.5 w-3.5 border-t border-l border-plum"></span>
                                    <span class="absolute top-0 right-0 h-3.5 w-3.5 border-t border-r border-plum"></span>
                                    <span class="absolute bottom-0 left-0 h-3.5 w-3.5 border-b border-l border-plum"></span>
                                    <span class="absolute bottom-0 right-0 h-3.5 w-3.5 border-b border-r border-plum"></span>
                                    <svg class="h-10 w-14 text-plum transition-transform group-hover:scale-105" viewBox="0 0 56 40" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <rect x="12" y="6" width="16" height="28" rx="2" />
                                        <path d="M33 15c2.2 2.8 2.2 7.2 0 10M37 12c3.5 4.4 3.5 11.6 0 16M41 9c4.8 6 4.8 16 0 22" stroke-linecap="round" />
                                    </svg>
                                </div>
                                <span class="mt-2 font-mono text-[10px] tracking-[0.12em] text-ink-muted uppercase">NFC PAD · TAP DEMO</span>
                            </button>

                            <div class="mt-4">
                                <p class="text-sm font-medium text-ink" data-i18n="phone.s1.holdTitle">Hold phone near ATM NFC pad</p>
                                <p class="mt-0.5 text-xs text-ink-muted" data-i18n="phone.s1.holdSub">Keep it there until you hear a tone.</p>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col gap-2">
                            <button
                                type="button"
                                id="sim-test-spatial-btn"
                                class="flex w-full items-center justify-between bg-plum px-4 py-3 text-xs font-medium text-paper transition-colors hover:bg-plum-hover"
                            >
                                <span data-i18n="phone.s1.cta">Test 3D Spatial Audio</span>
                                <svg class="h-3.5 w-3.5" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path d="M3.5 2.5L9 6 3.5 9.5V2.5z" />
                                </svg>
                            </button>
                            <button
                                type="button"
                                data-goto-step="3"
                                class="w-full border border-hairline bg-paper px-4 py-2 font-mono text-[10px] tracking-[0.08em] text-ink-muted uppercase transition-colors hover:border-plum hover:text-ink"
                            >
                                Simulasikan Tempel NFC →
                            </button>
                        </div>
                    </div>

                    {{-- Phone Screen 02: Accessibility & Security --}}
                    <div data-phone-screen="2" class="hidden min-h-[560px] flex-col justify-between bg-alabaster p-5">
                        <div>
                            <div class="flex items-center justify-between border-b border-hairline pb-3">
                                <span class="inline-flex items-center gap-2">
                                    <x-soniczk.brand-mark />
                                    <span class="font-mono text-[11px] font-semibold tracking-[0.12em] uppercase">SONIC-ZK</span>
                                </span>
                                <span class="font-mono text-[10px] tracking-[0.08em] text-ink-muted uppercase" data-i18n="phone.s2.status">PREFERENCES</span>
                            </div>

                            <div class="mt-6">
                                <h3 class="text-2xl leading-tight font-semibold tracking-tight text-ink" data-i18n="phone.s2.title">Accessibility<br>&amp; Security</h3>
                                <p class="mt-2 text-xs text-ink-muted" data-i18n="phone.s2.sub">Set up how you confirm and hear transactions.</p>
                            </div>

                            <div class="mt-5">
                                <p class="sonic-label mb-2 text-ink-muted" data-i18n="phone.s2.authLabel">AUTHENTICATION</p>
                                <div class="divide-y divide-hairline border-t border-b border-hairline" id="sim-auth-methods">
                                    @foreach ([
                                        ['id' => 'fingerprint', 'en' => 'Phone Fingerprint', 'idText' => 'Sidik Jari Ponsel'],
                                        ['id' => 'gesture', 'en' => 'Secret Gesture Pattern', 'idText' => 'Pola Gestur Rahasia'],
                                        ['id' => 'clicker', 'en' => 'Pocket Clicker Sequence', 'idText' => 'Urutan Tombol Saku'],
                                    ] as $auth)
                                        <button
                                            type="button"
                                            data-auth-method="{{ $auth['id'] }}"
                                            class="sim-auth-option flex w-full items-center justify-between py-3 text-left text-xs transition-colors hover:bg-sand-soft/70"
                                        >
                                            <span class="inline-flex items-center gap-2.5">
                                                <span class="sim-auth-box flex h-4 w-4 items-center justify-center border {{ $auth['id'] === 'fingerprint' ? 'border-plum bg-paper' : 'border-hairline bg-paper' }}">
                                                    <span class="sim-auth-dot h-2 w-2 bg-plum {{ $auth['id'] === 'fingerprint' ? '' : 'hidden' }}"></span>
                                                </span>
                                                <span class="font-medium text-ink" data-auth-en="{{ $auth['en'] }}" data-auth-id="{{ $auth['idText'] }}">{{ $auth['en'] }}</span>
                                            </span>
                                            <span class="sim-auth-check text-plum {{ $auth['id'] === 'fingerprint' ? '' : 'hidden' }}" aria-hidden="true">✓</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-5">
                                <p class="sonic-label mb-2 text-ink-muted" data-i18n="phone.s2.spatialLabel">SPATIAL AUDIO DIRECTION</p>
                                <div class="grid grid-cols-3 border border-hairline bg-sand" role="group" aria-label="Arah audio spasial">
                                    @foreach ([
                                        ['dir' => 'left', 'en' => 'Left', 'idText' => 'Kiri'],
                                        ['dir' => 'center', 'en' => 'Center', 'idText' => 'Tengah'],
                                        ['dir' => 'right', 'en' => 'Right', 'idText' => 'Kanan'],
                                    ] as $seg)
                                        <button
                                            type="button"
                                            data-spatial-dir="{{ $seg['dir'] }}"
                                            class="sim-spatial-btn py-2.5 text-xs font-medium transition-colors {{ $seg['dir'] === 'center' ? 'bg-plum text-paper' : 'text-ink-muted hover:text-ink' }}"
                                        >
                                            <span data-dir-en="{{ $seg['en'] }}" data-dir-id="{{ $seg['idText'] }}">{{ $seg['en'] }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-5 flex items-center justify-between border-t border-b border-hairline py-3.5">
                                <div>
                                    <p class="text-xs font-semibold text-ink" data-i18n="phone.s2.bleTitle">BLE fallback</p>
                                    <p class="mt-0.5 text-[11px] text-ink-muted" data-i18n="phone.s2.bleSub">Use Bluetooth if NFC is unavailable.</p>
                                </div>
                                <button
                                    type="button"
                                    id="sim-ble-toggle"
                                    aria-pressed="true"
                                    class="inline-flex items-center gap-1.5 bg-plum px-2 py-1 font-mono text-[10px] text-paper transition-colors"
                                >
                                    <span id="sim-ble-label">ON</span>
                                    <span class="h-3 w-3 bg-paper"></span>
                                </button>
                            </div>
                        </div>

                        <button
                            type="button"
                            data-goto-step="3"
                            class="mt-6 flex w-full items-center justify-between bg-plum px-4 py-3 text-xs font-medium text-paper transition-colors hover:bg-plum-hover"
                        >
                            <span data-i18n="phone.s2.cta">Save Preferences</span>
                            <span aria-hidden="true">✓</span>
                        </button>
                    </div>

                    {{-- Phone Screen 03: Active Private Session (Dark Obsidian) --}}
                    <div data-phone-screen="3" class="hidden min-h-[560px] flex-col justify-between bg-obsidian p-5 text-paper">
                        <div>
                            <div class="flex items-center justify-between border-b border-obsidian-border pb-3">
                                <span class="inline-flex items-center gap-2">
                                    <x-soniczk.brand-mark tone="light" />
                                    <span class="font-mono text-[11px] font-semibold tracking-[0.12em] uppercase">SONIC-ZK</span>
                                </span>
                                <span class="font-mono text-[10px] tracking-[0.08em] text-paper/70 uppercase" data-i18n="phone.s3.status">PRIVATE SESSION</span>
                            </div>

                            <div class="mt-6 flex items-center gap-2 font-mono text-[11px] tracking-[0.08em] text-plum-soft uppercase">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                                    <rect x="3.5" y="7" width="9" height="6.5" rx="1" />
                                    <path d="M5.5 7V5a2.5 2.5 0 015 0v2" />
                                </svg>
                                <span id="sim-session-timer">00:42 • ENCRYPTED</span>
                            </div>

                            <h3 class="mt-3 text-2xl leading-tight font-semibold tracking-tight text-paper" data-i18n="phone.s3.title">
                                Private Audio Active • Screen Hidden
                            </h3>
                            <p class="mt-2.5 text-xs leading-relaxed text-paper/70" data-i18n="phone.s3.sub">
                                Follow the instructions in your eyewear or use your Pocket Clicker.
                            </p>

                            {{-- Live Acoustic Waveform --}}
                            <div class="mt-8 border-t border-b border-obsidian-border py-6">
                                <div id="sim-waveform" class="flex h-20 items-center justify-between gap-[3px]" aria-hidden="true">
                                    @foreach ([18, 28, 14, 38, 22, 48, 30, 56, 40, 68, 34, 72, 44, 62, 78, 52, 74, 46, 66, 36, 54, 42, 60, 32, 46, 24, 34, 18, 26, 14] as $height)
                                        <span class="sonic-wave-bar w-[2px] rounded-full bg-plum-soft/85" style="height: {{ $height }}%"></span>
                                    @endforeach
                                </div>
                                <div class="mt-4 flex items-center justify-between font-mono text-[10px] tracking-[0.1em] text-paper/60 uppercase">
                                    <span data-i18n="phone.s3.signalLabel">AUDIO SIGNAL</span>
                                    <span id="sim-active-choice-echo" class="text-plum-soft">RIGHT · RP 500.000</span>
                                    <span>LIVE</span>
                                </div>
                            </div>

                            {{-- Quick Zone Selection Preview inside Private Session --}}
                            <div class="mt-4">
                                <p class="font-mono text-[10px] tracking-[0.08em] text-paper/60 uppercase">ZONA MENU SPASIAL TERPILIH</p>
                                <div class="mt-2 grid grid-cols-3 gap-1.5">
                                    <button type="button" data-menu-zone="left" class="sim-zone-pill border border-obsidian-border bg-obsidian-panel px-2 py-2 text-left transition-colors hover:border-plum-soft">
                                        <span class="block font-mono text-[9px] text-paper/60 uppercase">Kiri</span>
                                        <span class="block text-[11px] font-medium text-paper">Rp 100rb</span>
                                    </button>
                                    <button type="button" data-menu-zone="center" class="sim-zone-pill border border-obsidian-border bg-obsidian-panel px-2 py-2 text-left transition-colors hover:border-plum-soft">
                                        <span class="block font-mono text-[9px] text-paper/60 uppercase">Tengah</span>
                                        <span class="block text-[11px] font-medium text-paper">Rp 300rb</span>
                                    </button>
                                    <button type="button" data-menu-zone="right" class="sim-zone-pill border border-plum-soft bg-plum px-2 py-2 text-left transition-colors">
                                        <span class="block font-mono text-[9px] text-paper/80 uppercase">Kanan</span>
                                        <span class="block text-[11px] font-medium text-paper">Rp 500rb</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-col gap-2">
                            <button
                                type="button"
                                data-goto-step="4"
                                class="flex w-full items-center justify-between border border-plum-soft/60 bg-plum px-4 py-2.5 text-xs font-medium text-paper transition-colors hover:bg-plum-hover"
                            >
                                <span>Pinch / Konfirmasi &amp; Buat Bukti ZKP</span>
                                <span aria-hidden="true">→</span>
                            </button>
                            <button
                                type="button"
                                data-goto-step="1"
                                class="flex w-full items-center justify-between bg-terracotta px-4 py-3 text-xs font-medium text-paper transition-colors hover:bg-terracotta-hover"
                            >
                                <span data-i18n="phone.s3.cancel">Cancel Transaction</span>
                                <span aria-hidden="true">✕</span>
                            </button>
                        </div>
                    </div>

                    {{-- Phone Screen 04: Zero-Knowledge Authorization --}}
                    <div data-phone-screen="4" class="hidden min-h-[560px] flex-col justify-between bg-alabaster p-5">
                        <div>
                            <div class="flex items-center justify-between border-b border-hairline pb-3">
                                <span class="inline-flex items-center gap-2">
                                    <x-soniczk.brand-mark />
                                    <span class="font-mono text-[11px] font-semibold tracking-[0.12em] uppercase">SONIC-ZK</span>
                                </span>
                                <span class="font-mono text-[10px] tracking-[0.08em] text-ink-muted uppercase" data-i18n="phone.s4.status">AUTHORIZATION</span>
                            </div>

                            <div class="mt-6">
                                <p class="sonic-label text-ink-muted" data-i18n="phone.s4.eyebrow">STEP 02 / 03 — ZKP HANDSHAKE</p>
                                <h3 class="mt-1.5 text-2xl leading-tight font-semibold tracking-tight text-ink" data-i18n="phone.s4.title">
                                    Confirming ownership privately
                                </h3>
                                <p class="mt-2 text-xs leading-relaxed text-ink-muted" data-i18n="phone.s4.sub">
                                    Your device proves it can authorize the withdrawal without sharing your PIN.
                                </p>
                            </div>

                            <div class="mt-6">
                                <p class="sonic-label mb-2 text-ink-muted" data-i18n="phone.s4.checklistTitle">VERIFICATION CHECKLIST</p>
                                <div class="divide-y divide-hairline border-t border-b border-hairline">
                                    <div class="flex items-start gap-3 py-3">
                                        <span class="mt-0.5 text-xs text-plum font-bold" aria-hidden="true">✓</span>
                                        <div>
                                            <p class="text-xs font-semibold text-ink" data-i18n="phone.s4.c1Title">Local match</p>
                                            <p class="text-[11px] text-ink-muted" data-i18n="phone.s4.c1Sub">Authentication confirmed on this device</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3 py-3">
                                        <span class="mt-0.5 text-xs text-plum font-bold" aria-hidden="true">✓</span>
                                        <div>
                                            <p class="text-xs font-semibold text-ink" data-i18n="phone.s4.c2Title">ZKP generated</p>
                                            <p class="text-[11px] text-ink-muted" data-i18n="phone.s4.c2Sub">Proof sent for verification</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3 py-3">
                                        <span class="mt-0.5 text-xs text-plum font-bold" aria-hidden="true">✓</span>
                                        <div>
                                            <p class="text-xs font-semibold text-ink" data-i18n="phone.s4.c3Title">Zero PINs transmitted</p>
                                            <p class="text-[11px] text-ink-muted" data-i18n="phone.s4.c3Sub">Your PIN stays on your device</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <div class="flex items-center justify-between font-mono text-[10px] tracking-[0.08em] text-ink-muted uppercase">
                                <span data-i18n="phone.s4.progressLabel">VERIFYING PROOF</span>
                                <span id="sim-zkp-step-count">02 / 03</span>
                            </div>
                            <div class="mt-2 h-1 w-full bg-sand">
                                <div id="sim-zkp-bar" class="h-1 w-2/3 bg-plum transition-all duration-300"></div>
                            </div>
                            <p class="mt-2 text-xs text-ink-muted" data-i18n="phone.s4.keepNear">Keep your phone near the ATM.</p>

                            <button
                                type="button"
                                data-goto-step="5"
                                class="mt-4 flex w-full items-center justify-between bg-plum px-4 py-3 text-xs font-medium text-paper transition-colors hover:bg-plum-hover"
                            >
                                <span>Selesaikan Verifikasi Bukti → Resi</span>
                                <span aria-hidden="true">✓</span>
                            </button>
                        </div>
                    </div>

                    {{-- Phone Screen 05: Audio Receipt --}}
                    <div data-phone-screen="5" class="hidden min-h-[560px] flex-col justify-between bg-alabaster">
                        <div class="bg-lavender px-5 pt-5 pb-4 border-b border-lavender-border">
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center gap-2">
                                    <x-soniczk.brand-mark />
                                    <span class="font-mono text-[11px] font-semibold tracking-[0.12em] uppercase">SONIC-ZK</span>
                                </span>
                                <span class="font-mono text-[10px] tracking-[0.08em] text-ink-muted uppercase" data-i18n="phone.s5.status">AUDIO RECEIPT</span>
                            </div>
                            <p class="mt-3 font-mono text-[11px] font-medium tracking-[0.08em] text-plum uppercase" data-i18n="phone.s5.authorized">✓ AUTHORIZED</p>
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <p id="sim-receipt-amount" class="mt-2 text-3xl font-semibold tracking-tight text-ink">Rp 500.000</p>
                                <p class="mt-1.5 text-sm font-semibold text-ink" data-i18n="phone.s5.headline">Cash Withdrawal Authorized</p>
                                <p class="mt-1 text-xs text-ink-muted" data-i18n="phone.s5.sub">Collect your cash from the ATM slot.</p>

                                <div class="mt-6">
                                    <p class="sonic-label mb-2 text-ink-muted" data-i18n="phone.s5.recordLabel">TRANSACTION RECORD</p>
                                    <div class="divide-y divide-hairline border-t border-b border-hairline text-xs">
                                        <div class="flex items-center justify-between py-3">
                                            <span class="text-ink-muted" data-i18n="phone.s5.r1">ZKP Verified</span>
                                            <span class="font-medium text-ink" data-i18n="phone.s5.yes">Yes</span>
                                        </div>
                                        <div class="flex items-center justify-between py-3">
                                            <span class="text-ink-muted">Nullifier</span>
                                            <span id="sim-nullifier-hash" class="font-mono text-[11px] text-ink">7B4C…92E1</span>
                                        </div>
                                        <div class="flex items-center justify-between py-3">
                                            <span class="text-ink-muted" data-i18n="phone.s5.r3">Voice Readout Complete</span>
                                            <span class="font-medium text-ink" data-i18n="phone.s5.yes">Yes</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex flex-col gap-2">
                                <button
                                    type="button"
                                    id="sim-replay-receipt-btn"
                                    class="w-full border border-hairline bg-paper px-4 py-2 font-mono text-[10px] tracking-[0.08em] text-plum uppercase transition-colors hover:bg-lavender"
                                >
                                    Putar Ulang Konfirmasi Suara
                                </button>
                                <button
                                    type="button"
                                    data-goto-step="1"
                                    class="flex w-full items-center justify-between bg-plum px-4 py-3 text-xs font-medium text-paper transition-colors hover:bg-plum-hover"
                                >
                                    <span data-i18n="phone.s5.done">Done</span>
                                    <span aria-hidden="true">✓</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Public ATM Terminal Mirror (3 Screens) + Hardware Input Controls --}}
            <div class="lg:col-span-7 flex flex-col gap-6">
                <div>
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <span class="sonic-label text-ink-muted">TERMINAL PEMBAYARAN PUBLIK · {{ $meta['terminalCode'] }}</span>
                        <div class="flex items-center gap-1.5">
                            <button type="button" data-atm-preview="A" class="atm-pill border border-plum bg-plum px-2.5 py-1 font-mono text-[10px] uppercase text-paper">Screen A · Idle</button>
                            <button type="button" data-atm-preview="B" class="atm-pill border border-hairline bg-paper px-2.5 py-1 font-mono text-[10px] uppercase text-ink-muted hover:text-ink">Screen B · Privacy</button>
                            <button type="button" data-atm-preview="C" class="atm-pill border border-hairline bg-paper px-2.5 py-1 font-mono text-[10px] uppercase text-ink-muted hover:text-ink">Screen C · Dispense</button>
                        </div>
                    </div>

                    {{-- ATM Terminal Bezel Container --}}
                    <div class="border border-hairline bg-paper shadow-[0_12px_32px_-16px_rgba(27,23,24,0.14)] overflow-hidden">
                        {{-- Screen A: Idle --}}
                        <div data-atm-screen="A" class="flex min-h-[340px] flex-col justify-between bg-alabaster">
                            <div class="flex items-center justify-between bg-plum px-5 py-3 text-paper">
                                <span class="inline-flex items-center gap-2.5 font-mono text-[11px] tracking-[0.08em] uppercase">
                                    <x-soniczk.brand-mark tone="light" />
                                    <span>{{ $meta['terminalCode'] }} • SONIC-ZK ENABLED</span>
                                </span>
                                <span class="font-mono text-[10px] tracking-[0.08em] text-paper/80 uppercase" data-i18n="atm.a.badge">CONTACTLESS ACCESS</span>
                            </div>

                            <div class="grid gap-6 p-6 sm:grid-cols-12 sm:items-center">
                                <div class="sm:col-span-7">
                                    <p class="sonic-label text-plum" data-i18n="atm.a.eyebrow">SCREEN A / READY</p>
                                    <h3 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl" data-i18n="atm.a.title">
                                        Tap Smartphone to Begin
                                    </h3>
                                    <p class="mt-3 text-xs leading-relaxed text-ink-muted" data-i18n="atm.a.sub">
                                        Hold your phone near the NFC pad. Continue using the private audio instructions on your device.
                                    </p>
                                    <div class="mt-6 border-t border-hairline pt-3 font-mono text-[11px] tracking-[0.08em] text-ink uppercase">
                                        <span data-i18n="atm.a.tapCue">→ TAP AT THE NFC PAD</span>
                                    </div>
                                </div>

                                <div class="sm:col-span-5">
                                    <div class="bg-sand p-4">
                                        <div class="flex items-center justify-between font-mono text-[10px] text-ink-muted uppercase">
                                            <span>NFC PAD</span>
                                            <span>01</span>
                                        </div>
                                        <div class="my-5 flex items-center justify-center">
                                            <div class="relative flex h-24 w-28 items-center justify-center">
                                                <span class="absolute top-0 left-0 h-3 w-3 border-t border-l border-plum"></span>
                                                <span class="absolute top-0 right-0 h-3 w-3 border-t border-r border-plum"></span>
                                                <span class="absolute bottom-0 left-0 h-3 w-3 border-b border-l border-plum"></span>
                                                <span class="absolute bottom-0 right-0 h-3 w-3 border-b border-r border-plum"></span>
                                                <svg class="h-10 w-14 text-plum" viewBox="0 0 56 40" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                                    <rect x="12" y="6" width="16" height="28" rx="2" />
                                                    <path d="M33 15c2.2 2.8 2.2 7.2 0 10M37 12c3.5 4.4 3.5 11.6 0 16" stroke-linecap="round" />
                                                </svg>
                                            </div>
                                        </div>
                                        <p class="font-mono text-[10px] tracking-[0.08em] text-ink-muted uppercase" data-i18n="atm.a.detect">READY TO DETECT</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 border-t border-hairline bg-paper px-5 py-3 text-[11px]">
                                <div><span class="font-mono text-[10px] text-ink-muted uppercase">NFC READER</span> <strong class="ml-1 font-medium text-ink">Ready</strong></div>
                                <div><span class="font-mono text-[10px] text-ink-muted uppercase">AUDIO HANDOFF</span> <strong class="ml-1 font-medium text-ink">Available</strong></div>
                                <div class="text-right"><span class="font-mono text-[10px] text-ink-muted uppercase">CASH DISPENSER</span> <strong class="ml-1 font-medium text-ink">Ready</strong></div>
                            </div>
                        </div>

                        {{-- Screen B: Privacy Mode --}}
                        <div data-atm-screen="B" class="hidden min-h-[340px] flex-col justify-between bg-obsidian text-paper">
                            <div class="flex items-center justify-between border-b border-obsidian-border px-5 py-3">
                                <span class="inline-flex items-center gap-2.5 font-mono text-[11px] tracking-[0.08em] uppercase">
                                    <x-soniczk.brand-mark tone="light" />
                                    <span>{{ $meta['terminalCode'] }} • SONIC-ZK</span>
                                </span>
                                <span class="font-mono text-[10px] tracking-[0.08em] text-paper/70 uppercase" data-i18n="atm.b.badge">PRIVACY MODE</span>
                            </div>

                            <div class="grid gap-6 p-6 sm:grid-cols-12 sm:items-center">
                                <div class="sm:col-span-5">
                                    <div class="border border-obsidian-border bg-obsidian-panel p-4">
                                        <p class="font-mono text-[10px] tracking-[0.08em] text-paper/60 uppercase">PRIVATE SESSION</p>
                                        <div class="my-6 flex items-center justify-center">
                                            <div class="relative flex h-24 w-28 items-center justify-center">
                                                <span class="absolute top-0 left-0 h-3 w-3 border-t border-l border-plum-soft"></span>
                                                <span class="absolute top-0 right-0 h-3 w-3 border-t border-r border-plum-soft"></span>
                                                <span class="absolute bottom-0 left-0 h-3 w-3 border-b border-l border-plum-soft"></span>
                                                <span class="absolute bottom-0 right-0 h-3 w-3 border-b border-r border-plum-soft"></span>
                                                <svg class="h-9 w-9 text-plum-soft" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                                    <rect x="5" y="11" width="14" height="10" rx="1.5" />
                                                    <path d="M8 11V7a4 4 0 018 0v4" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="h-px bg-obsidian-border"></div>
                                    </div>
                                </div>

                                <div class="sm:col-span-7">
                                    <p class="font-mono text-[10px] tracking-[0.08em] text-plum-soft uppercase" data-i18n="atm.b.eyebrow">SCREEN B / PRIVACY</p>
                                    <h3 class="mt-2 text-2xl font-semibold tracking-tight text-paper sm:text-3xl" data-i18n="atm.b.title">
                                        Continue on your device.
                                    </h3>
                                    <div class="mt-4 border-t border-obsidian-border pt-3">
                                        <p class="font-mono text-[10px] tracking-[0.08em] text-paper/80 uppercase" data-i18n="atm.b.locked">
                                            SESSION LOCKED — INPUT ROUTED TO USER DEVICE
                                        </p>
                                        <p class="mt-2 text-xs leading-relaxed text-paper/65" data-i18n="atm.b.sub">
                                            This terminal won't show your inputs or transaction details.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between border-t border-obsidian-border px-5 py-3 font-mono text-[10px] tracking-[0.08em] text-paper/65 uppercase">
                                <span data-i18n="atm.b.footLeft">TERMINAL INPUT DISABLED</span>
                                <span data-i18n="atm.b.footRight">PRIVATE AUDIO ACTIVE</span>
                            </div>
                        </div>

                        {{-- Screen C: Cash Dispense --}}
                        <div data-atm-screen="C" class="hidden min-h-[340px] flex-col justify-between bg-lavender">
                            <div class="flex items-center justify-between border-b border-lavender-border px-5 py-3">
                                <span class="inline-flex items-center gap-2.5 font-mono text-[11px] tracking-[0.08em] text-ink uppercase">
                                    <x-soniczk.brand-mark />
                                    <span>{{ $meta['terminalCode'] }} • SONIC-ZK</span>
                                </span>
                                <span class="font-mono text-[10px] tracking-[0.08em] text-ink-muted uppercase" data-i18n="atm.c.badge">CASH DISPENSE</span>
                            </div>

                            <div class="p-6">
                                <p class="font-mono text-[10px] tracking-[0.08em] text-plum uppercase" data-i18n="atm.c.eyebrow">✓ SCREEN C / AUTHORIZED</p>
                                <h3 id="sim-atm-dispense-title" class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl" data-i18n="atm.c.title">
                                    Verified. Take your cash below.
                                </h3>

                                <div class="mt-5 flex items-center justify-between border-t border-b border-lavender-border py-2.5 font-mono text-[10px] tracking-[0.08em] text-ink-muted uppercase">
                                    <span>NULLIFIER LOG / <strong id="sim-atm-nullifier" class="text-ink">7B4C…92E1</strong></span>
                                    <span class="text-plum font-medium">ZKP VERIFIED</span>
                                </div>

                                <div class="mt-5">
                                    <p class="font-mono text-[10px] tracking-[0.08em] text-ink-muted uppercase" data-i18n="atm.c.collect">↓ COLLECT CASH</p>
                                    <div class="mt-2 bg-plum p-3">
                                        <div class="h-2.5 w-full bg-obsidian"></div>
                                    </div>
                                    <div class="mt-2 flex items-center justify-between font-mono text-[10px] tracking-[0.08em] text-ink-muted uppercase">
                                        <span data-i18n="atm.c.slot">CASH SLOT</span>
                                        <span data-i18n="atm.c.ready">COLLECTION READY</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Interactive Hardware & Nonvisual Input Deck (Edge-AI Gestures vs Pocket Clicker) --}}
                <div class="border border-hairline bg-paper p-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-hairline pb-3.5">
                        <div>
                            <span class="sonic-label text-plum">KONTROL INPUT NONVISUAL (GAMBAR 1 &amp; GAMBAR 3)</span>
                            <h3 class="mt-0.5 text-sm font-semibold text-ink">Uji Pemilihan Menu 3-Zona &amp; Jalur Cadangan</h3>
                        </div>
                        <div class="inline-flex border border-hairline bg-alabaster p-0.5" role="group" aria-label="Pilih mode input">
                            <button type="button" data-input-mode="gesture" class="sim-input-mode-btn bg-plum px-2.5 py-1 font-mono text-[10px] uppercase text-paper">
                                Gestur Kamera (Edge-AI)
                            </button>
                            <button type="button" data-input-mode="clicker" class="sim-input-mode-btn px-2.5 py-1 font-mono text-[10px] uppercase text-ink-muted hover:text-ink">
                                Pocket Clicker (Bluetooth)
                            </button>
                        </div>
                    </div>

                    <div id="sim-gesture-panel" class="mt-4">
                        <p class="text-xs text-ink-muted">
                            Arahkan pilihan menu di tiga zona depan dada tanpa papan angka layar. Setiap klik memutar audio spasial kanan/tengah/kiri di telinga Anda:
                        </p>
                        <div class="mt-3 grid gap-2 sm:grid-cols-3">
                            <button type="button" data-select-zone="left" class="sim-zone-card border border-hairline bg-alabaster p-3 text-left transition-colors hover:border-plum">
                                <span class="sonic-label text-ink-muted">ZONA KIRI (PAN -0.85)</span>
                                <span class="mt-1 block text-sm font-semibold text-ink">Rp 100.000 / Cek Saldo</span>
                                <span class="mt-0.5 block font-mono text-[10px] text-ink-muted">Geser jari kiri + cubit</span>
                            </button>
                            <button type="button" data-select-zone="center" class="sim-zone-card border border-hairline bg-alabaster p-3 text-left transition-colors hover:border-plum">
                                <span class="sonic-label text-ink-muted">ZONA TENGAH (PAN 0.0)</span>
                                <span class="mt-1 block text-sm font-semibold text-ink">Rp 300.000</span>
                                <span class="mt-0.5 block font-mono text-[10px] text-ink-muted">Posisi tengah + cubit</span>
                            </button>
                            <button type="button" data-select-zone="right" class="sim-zone-card border border-plum bg-lavender/60 p-3 text-left transition-colors hover:border-plum">
                                <span class="sonic-label text-plum">ZONA KANAN (PAN +0.85)</span>
                                <span class="mt-1 block text-sm font-semibold text-ink">Rp 500.000</span>
                                <span class="mt-0.5 block font-mono text-[10px] text-ink-muted">Geser jari kanan + cubit</span>
                            </button>
                        </div>
                    </div>

                    <div id="sim-clicker-panel" class="hidden mt-4">
                        <p class="text-xs text-ink-muted">
                            Mode cadangan saat kamera terhalang, gelap, atau memakai sarung tangan: tekan satu dari tiga titik taktil pada <strong>Pocket Clicker</strong> di dalam saku:
                        </p>
                        <div class="mt-3 flex flex-wrap items-center gap-4 border border-hairline bg-sand-soft p-4">
                            <div class="inline-flex items-center gap-3 border border-ink/20 bg-obsidian px-4 py-2.5 text-paper">
                                <span class="font-mono text-[10px] tracking-[0.08em] text-plum-soft uppercase">BLE SAKU</span>
                                <button type="button" data-select-zone="left" aria-label="Tombol Saku 1: Kiri Rp 100.000" class="flex h-8 w-8 items-center justify-center rounded-full border border-paper/30 bg-obsidian-panel text-xs font-mono hover:border-paper hover:bg-plum">1</button>
                                <button type="button" data-select-zone="center" aria-label="Tombol Saku 2: Tengah Rp 300.000" class="flex h-8 w-8 items-center justify-center rounded-full border border-paper/30 bg-obsidian-panel text-xs font-mono hover:border-paper hover:bg-plum">2</button>
                                <button type="button" data-select-zone="right" aria-label="Tombol Saku 3: Kanan Rp 500.000" class="flex h-8 w-8 items-center justify-center rounded-full border border-plum-soft bg-plum text-xs font-mono">3</button>
                            </div>
                            <div class="text-xs text-ink-muted">
                                <p class="font-medium text-ink">Tangan tetap diam di dalam saku</p>
                                <p>Pengamat tidak melihat gerakan jari maupun arah pilihan.</p>
                            </div>
                        </div>
                    </div>

                    {{-- Live Telemetry Sync Matching Table 1 --}}
                    <div
                        id="sim-live-telemetry"
                        aria-live="polite"
                        class="mt-4 grid gap-3 border-t border-hairline pt-4 text-xs sm:grid-cols-3"
                    >
                        <div>
                            <span class="sonic-label text-ink-muted">TINDAKAN PENGGUNA</span>
                            <p id="sim-tel-user" class="mt-1 text-ink">{{ $interactionFlow[0]['userAction'] }}</p>
                        </div>
                        <div>
                            <span class="sonic-label text-ink-muted">PROSES SISTEM</span>
                            <p id="sim-tel-system" class="mt-1 text-ink">{{ $interactionFlow[0]['systemProcess'] }}</p>
                        </div>
                        <div>
                            <span class="sonic-label text-plum">YANG TERLIHAT PENGAMAT</span>
                            <p id="sim-tel-observer" class="mt-1 font-medium text-ink">{{ $interactionFlow[0]['observerView'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="application/json" id="soniczk-flow-data">@json($interactionFlow)</script>
</section>
