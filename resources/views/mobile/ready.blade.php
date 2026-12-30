<x-layouts.app
    title="SONIC-ZK · Ready to Tap"
    surface="alabaster"
    :eyewear-volume="$state['eyewear_volume']"
    :clicker-enabled="$state['clicker_enabled']"
    :clicker-volume="$state['clicker_volume']"
>
    <header class="border-b border-hairline bg-alabaster px-6 py-4 sm:px-8">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-4">
            <a href="{{ route('app.ready') }}" class="inline-flex items-center gap-2.5 text-ink">
                <x-soniczk.brand-mark />
                <span class="font-mono text-xs font-semibold tracking-[0.14em] uppercase">SONIC-ZK REMOTE</span>
            </a>

            <div class="flex items-center gap-4">
                <a href="{{ route('app.preferences') }}" class="sonic-label text-ink-muted hover:text-plum transition-colors">
                    Preferences
                </a>
                @if ($state['bank_linked'])
                    <span class="border border-lavender-border bg-lavender px-2.5 py-1 font-mono text-[10px] text-plum uppercase">
                        BANK LINKED
                    </span>
                @else
                    <span class="sonic-label text-ink-muted">NFC READY</span>
                @endif
            </div>
        </div>
    </header>

    <main id="main-content" class="flex-1 flex items-center">
        <div class="mx-auto w-full max-w-5xl px-6 py-8 sm:px-8 sm:py-12">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-start lg:gap-12">
                <div class="lg:col-span-5 flex flex-col justify-between">
                    <div>
                        <p class="sonic-label text-ink-muted">ACOUSTIC REMOTE CONTROLLER</p>
                        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                            Ready to tap.
                        </h1>

                        <div class="mt-6 divide-y divide-hairline border border-hairline bg-paper">
                            <a href="{{ route('app.preferences') }}" class="flex items-center justify-between gap-3 px-4 py-3 text-sm transition-colors hover:bg-sand-soft/70">
                                <span class="inline-flex items-center gap-2.5 text-ink">
                                    <svg class="h-4 w-4 shrink-0 text-plum" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                                        <path d="M3 9.5a5 5 0 0110 0v2a1.5 1.5 0 01-3 0V9.5M3 9.5v2a1.5 1.5 0 003 0V9.5" />
                                    </svg>
                                    <span>Bone-Conduction Eyewear</span>
                                </span>
                                <span class="shrink-0 whitespace-nowrap font-mono text-[11px] text-ink-muted">• 85% · Vol {{ $state['eyewear_volume'] }}%</span>
                            </a>
                            <a href="{{ route('app.preferences') }}" class="flex items-center justify-between gap-3 px-4 py-3 text-sm transition-colors hover:bg-sand-soft/70">
                                <span class="inline-flex items-center gap-2.5 text-ink">
                                    <svg class="h-4 w-4 shrink-0 text-plum" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                                        <rect x="5" y="2" width="6" height="12" rx="1" />
                                        <circle cx="8" cy="5.5" r="0.75" fill="currentColor" />
                                        <circle cx="8" cy="8" r="0.75" fill="currentColor" />
                                        <circle cx="8" cy="10.5" r="0.75" fill="currentColor" />
                                    </svg>
                                    <span>Pocket Clicker</span>
                                </span>
                                @if ($state['clicker_enabled'])
                                    <span class="shrink-0 whitespace-nowrap font-mono text-[11px] text-plum">• Active · Vol {{ $state['clicker_volume'] }}%</span>
                                @else
                                    <span class="shrink-0 whitespace-nowrap font-mono text-[11px] text-ink-muted">• Standby</span>
                                @endif
                            </a>
                        </div>
                    </div>

                    {{-- Mobile-only inline NFC Pad placement --}}
                    <a
                        href="{{ route('app.session') }}"
                        class="mt-6 flex flex-col items-center justify-center bg-sand px-6 py-8 text-center transition-colors hover:bg-sand/80 lg:hidden"
                        aria-label="Tap NFC Pad to begin private session"
                    >
                        <x-soniczk.nfc-pad-graphic />
                        <span class="mt-3 sonic-label text-ink-muted">OPEN KIRI · TENGAH · KANAN REMOTE</span>
                    </a>

                    <div class="mt-6">
                        <p class="text-sm font-medium text-ink sm:text-base">Hold phone near ATM NFC pad or pair with Bank SONIC-ZK</p>
                        <p class="mt-1 text-xs text-ink-muted sm:text-sm">Control transfers, privacy shield, and camera QR passes from this remote.</p>
                    </div>

                    <div class="mt-6 flex flex-col gap-2.5 sm:flex-row sm:items-center">
                        <button
                            type="button"
                            id="test-spatial-audio-btn"
                            class="flex w-full items-center justify-between bg-plum px-5 py-3.5 text-sm font-medium text-paper transition-colors hover:bg-plum-hover sm:flex-1"
                        >
                            <span>Test 3D Spatial Audio</span>
                            <svg class="h-3.5 w-3.5" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path d="M3.5 2.5L9 6 3.5 9.5V2.5z" />
                            </svg>
                        </button>
                        <a
                            href="{{ route('app.session') }}"
                            class="inline-flex items-center justify-center border border-hairline bg-paper px-5 py-3.5 font-mono text-xs tracking-[0.08em] text-ink uppercase transition-colors hover:border-plum hover:text-plum"
                        >
                            Tap NFC →
                        </a>
                    </div>

                    <p id="spatial-audio-status" aria-live="polite" class="mt-2.5 min-h-4 font-mono text-[11px] text-plum"></p>
                </div>

                {{-- Right Column: Connected Bank SONIC-ZK Remote Deck or Pairing Console --}}
                <div class="lg:col-span-7">
                    @if ($state['bank_linked'])
                        <x-soniczk.remote-deck :state="$state" :bank-public-url="$bankPublicUrl" />
                    @else
                        <div class="border border-hairline bg-sand p-6 sm:p-8 space-y-6">
                            <div class="flex items-center justify-between font-mono text-[11px] tracking-[0.08em] text-ink-muted uppercase">
                                <span>CONNECT TO BANK SONIC-ZK</span>
                                <span>REMOTE BRIDGE</span>
                            </div>

                            {{-- Pair via 6-Char Code --}}
                            <form method="POST" action="{{ route('remote.pair.code') }}" class="border border-hairline bg-paper p-5 space-y-3">
                                @csrf
                                <label for="pairing_code" class="sonic-label block text-ink-muted">
                                    PAIR WITH 6-CHAR CODE (FROM BANK → REMOTE)
                                </label>
                                <div class="flex gap-2">
                                    <input
                                        id="pairing_code"
                                        type="text"
                                        name="pairing_code"
                                        maxlength="6"
                                        required
                                        placeholder="7A4K9P"
                                        class="flex-1 border border-hairline bg-alabaster px-3.5 py-2.5 font-mono text-sm tracking-[0.25em] text-ink uppercase focus:border-plum focus:outline-none"
                                    >
                                    <button
                                        type="submit"
                                        class="bg-plum px-5 py-2.5 font-mono text-xs text-paper uppercase transition-colors hover:bg-plum-hover"
                                    >
                                        Pair Code →
                                    </button>
                                </div>
                            </form>

                            {{-- Pair via Bank Credentials --}}
                            <form method="POST" action="{{ route('remote.pair.credentials') }}" class="border border-hairline bg-paper p-5 space-y-3">
                                @csrf
                                <p class="sonic-label text-ink-muted">OR LINK WITH BANK SONIC-ZK CREDENTIALS</p>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    <input
                                        type="email"
                                        name="email"
                                        required
                                        placeholder="raka@banksonic.test"
                                        class="border border-hairline bg-alabaster px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none"
                                    >
                                    <input
                                        type="password"
                                        name="password"
                                        required
                                        placeholder="Password"
                                        class="border border-hairline bg-alabaster px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none"
                                    >
                                </div>
                                <button
                                    type="submit"
                                    class="flex w-full items-center justify-between border border-plum bg-paper px-4 py-2.5 font-mono text-xs text-plum uppercase transition-colors hover:bg-lavender"
                                >
                                    <span>Link Remote to Bank Account</span>
                                    <span aria-hidden="true">→</span>
                                </button>
                            </form>

                            {{-- One-Click Demo Pairing --}}
                            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-hairline pt-4">
                                <div class="flex flex-wrap gap-2">
                                    <form method="POST" action="{{ route('remote.pair.credentials') }}">
                                        @csrf
                                        <input type="hidden" name="email" value="raka@banksonic.test">
                                        <input type="hidden" name="password" value="password">
                                        <button
                                            type="submit"
                                            class="border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] text-ink uppercase transition-colors hover:border-plum hover:text-plum"
                                        >
                                            Demo Pair: Raka →
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('remote.pair.credentials') }}">
                                        @csrf
                                        <input type="hidden" name="email" value="siti@banksonic.test">
                                        <input type="hidden" name="password" value="password">
                                        <button
                                            type="submit"
                                            class="border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] text-ink uppercase transition-colors hover:border-plum hover:text-plum"
                                        >
                                            Demo Pair: Siti →
                                        </button>
                                    </form>
                                </div>
                                <a
                                    href="{{ $bankPublicUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="font-mono text-[11px] text-plum uppercase hover:underline underline-offset-4"
                                >
                                    Open Bank SONIC-ZK ↗
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <x-soniczk.flow-dock surface="alabaster" active="app.ready" />
</x-layouts.app>
