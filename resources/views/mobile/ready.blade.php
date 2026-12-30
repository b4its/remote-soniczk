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
                        <p class="text-sm font-medium text-ink sm:text-base">Hold phone near ATM NFC pad or connect with Bank SONIC-ZK</p>
                        <p class="mt-1 text-xs text-ink-muted sm:text-sm">Scan the Bank QR via camera, register with optional fingerprint, and control transfers.</p>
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
                        @php
                            $initialTab = ($errors->has('name') || $errors->has('pin') || old('name'))
                                ? 'register'
                                : ($errors->has('email') || $errors->has('password') ? 'credentials' : 'qr');
                        @endphp
                        <div
                            id="sonic-onboarding-panel"
                            data-pair-url="{{ route('remote.pair.code') }}"
                            data-challenge-url="{{ route('remote.biometrics.challenge') }}"
                            data-verify-url="{{ route('remote.biometrics.verify') }}"
                            data-remote-code="{{ $state['remote_code'] }}"
                            class="border border-hairline bg-sand p-6 sm:p-8 space-y-5"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-2 font-mono text-[11px] tracking-[0.08em] text-ink-muted uppercase">
                                <span>CONNECT TO BANK SONIC-ZK</span>
                                <span class="inline-flex items-center gap-2 border border-plum/30 bg-lavender px-2.5 py-1 text-plum">
                                    <span>REMOTE CODE:</span>
                                    <strong id="remote-unique-code">{{ $state['remote_code'] }}</strong>
                                </span>
                            </div>

                            {{-- Mode Tabs: Camera QR Scan · Register · Credentials --}}
                            <div class="grid grid-cols-3 border border-hairline bg-paper font-mono text-[10px] tracking-[0.08em] uppercase" role="tablist" aria-label="Remote connection methods">
                                <button
                                    type="button"
                                    role="tab"
                                    aria-selected="{{ $initialTab === 'qr' ? 'true' : 'false' }}"
                                    data-unlinked-tab="qr"
                                    class="py-2.5 transition-colors {{ $initialTab === 'qr' ? 'bg-plum text-paper' : 'text-ink-muted hover:text-plum' }}"
                                >
                                    01 Scan QR
                                </button>
                                <button
                                    type="button"
                                    role="tab"
                                    aria-selected="{{ $initialTab === 'register' ? 'true' : 'false' }}"
                                    data-unlinked-tab="register"
                                    class="border-x border-hairline py-2.5 transition-colors {{ $initialTab === 'register' ? 'bg-plum text-paper' : 'text-ink-muted hover:text-plum' }}"
                                >
                                    02 Register
                                </button>
                                <button
                                    type="button"
                                    role="tab"
                                    aria-selected="{{ $initialTab === 'credentials' ? 'true' : 'false' }}"
                                    data-unlinked-tab="credentials"
                                    class="py-2.5 transition-colors {{ $initialTab === 'credentials' ? 'bg-plum text-paper' : 'text-ink-muted hover:text-plum' }}"
                                >
                                    03 Sign In
                                </button>
                            </div>

                            {{-- Panel 01: Camera QR Scanner + Unique Remote Code + Manual Code --}}
                            <div data-unlinked-panel="qr" class="{{ $initialTab === 'qr' ? '' : 'hidden' }} space-y-4">
                                <div class="border border-obsidian-border bg-obsidian p-5 text-paper space-y-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <p class="font-mono text-[10px] tracking-[0.08em] text-plum-soft uppercase">
                                                CAMERA QR SCANNER · {{ $state['remote_code'] }}
                                            </p>
                                            <p class="mt-1 text-xs text-paper/75">
                                                Open the camera and point it at the QR code on Bank SONIC-ZK (`/remote`) to enter your account automatically.
                                            </p>
                                        </div>
                                        <span class="border border-plum-soft/40 bg-obsidian-panel px-2.5 py-1 font-mono text-[10px] text-plum-soft">
                                            {{ $state['remote_code'] }}
                                        </span>
                                    </div>

                                    <div id="remote-qr-viewport" class="hidden relative mx-auto aspect-video max-w-md overflow-hidden border border-plum-soft/40 bg-black">
                                        <video id="remote-qr-video" autoplay playsinline muted class="h-full w-full object-cover"></video>
                                        <div class="pointer-events-none absolute inset-6 border-2 border-plum-soft/75"></div>
                                        <canvas id="remote-qr-canvas" class="hidden"></canvas>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <button
                                            type="button"
                                            id="open-remote-qr-camera-btn"
                                            class="bg-plum px-4 py-2.5 font-mono text-xs text-paper uppercase transition-colors hover:bg-plum-hover"
                                        >
                                            Open Camera to Scan QR
                                        </button>
                                        <button
                                            type="button"
                                            id="stop-remote-qr-camera-btn"
                                            class="hidden border border-obsidian-border bg-obsidian-panel px-4 py-2.5 font-mono text-xs text-paper/80 uppercase transition-colors hover:border-terracotta hover:text-paper"
                                        >
                                            Stop Camera
                                        </button>
                                        <label
                                            for="qr-image-upload"
                                            class="cursor-pointer border border-obsidian-border bg-obsidian-panel px-3.5 py-2.5 font-mono text-[11px] text-paper/75 uppercase transition-colors hover:border-plum-soft hover:text-paper"
                                        >
                                            Upload QR Image
                                            <input id="qr-image-upload" type="file" accept="image/*" class="hidden">
                                        </label>
                                    </div>

                                    <p id="remote-qr-cam-status" aria-live="polite" class="font-mono text-[11px] text-plum-soft">
                                        Ready — unique remote code {{ $state['remote_code'] }} will bind automatically after QR scan.
                                    </p>
                                </div>

                                <form
                                    id="remote-pair-code-form"
                                    method="POST"
                                    action="{{ route('remote.pair.code') }}"
                                    class="border border-hairline bg-paper p-4 space-y-2.5"
                                >
                                    @csrf
                                    <input type="hidden" name="remote_code" value="{{ $state['remote_code'] }}">
                                    <label for="pairing_code" class="sonic-label block text-ink-muted">
                                        OR ENTER 6-CHAR PAIRING CODE / QR PAYLOAD MANUALLY
                                    </label>
                                    <div class="flex gap-2">
                                        <input
                                            id="pairing_code"
                                            type="text"
                                            name="pairing_code"
                                            maxlength="64"
                                            required
                                            placeholder="banksonic-pair:7A4K9P or 7A4K9P"
                                            class="flex-1 border border-hairline bg-alabaster px-3.5 py-2.5 font-mono text-xs tracking-[0.12em] text-ink focus:border-plum focus:outline-none"
                                        >
                                        <button
                                            type="submit"
                                            class="bg-plum px-5 py-2.5 font-mono text-xs text-paper uppercase transition-colors hover:bg-plum-hover"
                                        >
                                            Pair Code →
                                        </button>
                                    </div>
                                </form>
                            </div>

                            {{-- Panel 02: First-Time Remote Registration (Name, 6-Digit PIN, Optional Fingerprint) --}}
                            <div data-unlinked-panel="register" class="{{ $initialTab === 'register' ? '' : 'hidden' }} space-y-4">
                                <form
                                    id="remote-register-form"
                                    method="POST"
                                    action="{{ route('remote.register') }}"
                                    class="border border-hairline bg-paper p-5 space-y-4"
                                >
                                    @csrf
                                    <input type="hidden" name="remote_code" value="{{ $state['remote_code'] }}">
                                    <input type="hidden" id="register_fp_credential_id" name="fingerprint_credential_id" value="">
                                    <input type="hidden" id="register_fp_public_key" name="fingerprint_public_key" value="">
                                    <input type="hidden" id="register_fp_device_label" name="fingerprint_device_label" value="">

                                    <div class="flex items-center justify-between gap-2">
                                        <p class="sonic-label text-plum">FIRST-TIME REMOTE REGISTRATION</p>
                                        <span class="font-mono text-[10px] text-ink-muted uppercase">Instant Rp 5.000.000 Starter Account</span>
                                    </div>

                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div>
                                            <label for="register_name" class="sonic-label block text-ink-muted mb-1">FULL NAME</label>
                                            <input
                                                id="register_name"
                                                type="text"
                                                name="name"
                                                value="{{ old('name') }}"
                                                required
                                                placeholder="Budi Santoso"
                                                class="w-full border border-hairline bg-alabaster px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none"
                                            >
                                            @error('name')
                                                <p class="mt-1 font-mono text-[10px] text-terracotta">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="register_pin" class="sonic-label block text-ink-muted mb-1">6-DIGIT PIN</label>
                                            <x-soniczk.secret-input
                                                id="register_pin"
                                                name="pin"
                                                maxlength="6"
                                                inputmode="numeric"
                                                :required="true"
                                                placeholder="123456"
                                                input-class="font-mono tracking-[0.25em]"
                                            />
                                            @error('pin')
                                                <p class="mt-1 font-mono text-[10px] text-terracotta">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <div>
                                        <label for="register_email" class="sonic-label block text-ink-muted mb-1">EMAIL ADDRESS (OPTIONAL)</label>
                                        <input
                                            id="register_email"
                                            type="email"
                                            name="email"
                                            value="{{ old('email') }}"
                                            placeholder="Leave blank to auto-generate remote banking ID"
                                            class="w-full border border-hairline bg-alabaster px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none"
                                        >
                                        @error('email')
                                            <p class="mt-1 font-mono text-[10px] text-terracotta">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Device Fingerprint Support Check & Optional Biometric Choices --}}
                                    <div id="remote-biometrics-box" class="border border-hairline bg-alabaster p-4 space-y-3">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="sonic-label text-ink">FINGERPRINT BIOMETRICS (OPTIONAL)</span>
                                            <span id="webauthn-support-badge" class="border border-hairline bg-paper px-2 py-0.5 font-mono text-[10px] text-ink-muted uppercase">
                                                Checking device...
                                            </span>
                                        </div>

                                        <p id="webauthn-support-text" class="text-xs text-ink-muted">
                                            Checking whether this device supports platform fingerprint verification...
                                        </p>

                                        <div id="webauthn-actions-row" class="hidden flex-wrap items-center gap-2.5 pt-1">
                                            <button
                                                type="button"
                                                id="webauthn-enroll-register-btn"
                                                class="border border-plum bg-lavender px-3.5 py-2 font-mono text-[11px] text-plum uppercase transition-colors hover:bg-plum hover:text-paper"
                                            >
                                                Enroll New Fingerprint
                                            </button>
                                            <button
                                                type="button"
                                                data-webauthn-signin-trigger
                                                class="border border-hairline bg-paper px-3.5 py-2 font-mono text-[11px] text-ink uppercase transition-colors hover:border-plum hover:text-plum"
                                            >
                                                Use Registered Fingerprint
                                            </button>
                                        </div>

                                        <p id="webauthn-enroll-status" aria-live="polite" class="hidden font-mono text-[11px] text-plum"></p>
                                    </div>

                                    <button
                                        type="submit"
                                        class="flex w-full items-center justify-between bg-plum px-4 py-3 font-mono text-xs text-paper uppercase transition-colors hover:bg-plum-hover"
                                    >
                                        <span>Register &amp; Enter Remote Account</span>
                                        <span aria-hidden="true">→</span>
                                    </button>
                                </form>
                            </div>

                            {{-- Panel 03: Sign In with Existing Bank Credentials or Registered Fingerprint --}}
                            <div data-unlinked-panel="credentials" class="{{ $initialTab === 'credentials' ? '' : 'hidden' }} space-y-4">
                                <form method="POST" action="{{ route('remote.pair.credentials') }}" class="border border-hairline bg-paper p-5 space-y-3">
                                    @csrf
                                    <input type="hidden" name="remote_code" value="{{ $state['remote_code'] }}">
                                    <p class="sonic-label text-ink-muted">LINK WITH BANK SONIC-ZK CREDENTIALS</p>
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <input
                                            id="signin_email"
                                            type="email"
                                            name="email"
                                            value="{{ old('email') }}"
                                            required
                                            placeholder="raka@banksonic.test"
                                            class="border border-hairline bg-alabaster px-3.5 py-2.5 text-sm text-ink focus:border-plum focus:outline-none"
                                        >
                                        <x-soniczk.secret-input
                                            id="signin_password"
                                            name="password"
                                            :required="true"
                                            placeholder="Password"
                                        />
                                    </div>
                                    <button
                                        type="submit"
                                        class="flex w-full items-center justify-between border border-plum bg-paper px-4 py-2.5 font-mono text-xs text-plum uppercase transition-colors hover:bg-lavender"
                                    >
                                        <span>Link Remote to Bank Account</span>
                                        <span aria-hidden="true">→</span>
                                    </button>
                                </form>

                                <div class="hidden border border-hairline bg-paper p-4 space-y-2" data-webauthn-supported-only>
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="sonic-label text-plum">REGISTERED DEVICE FINGERPRINT</span>
                                        <button
                                            type="button"
                                            data-webauthn-signin-trigger
                                            class="bg-plum px-3.5 py-2 font-mono text-[11px] text-paper uppercase transition-colors hover:bg-plum-hover"
                                        >
                                            Sign In with Fingerprint →
                                        </button>
                                    </div>
                                    <p class="text-xs text-ink-muted">
                                        Sign in immediately using a fingerprint already enrolled on this device for remote code {{ $state['remote_code'] }}.
                                    </p>
                                </div>
                            </div>

                            {{-- One-Click Demo Pairing --}}
                            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-hairline pt-4">
                                <div class="flex flex-wrap gap-2">
                                    <form method="POST" action="{{ route('remote.pair.credentials') }}">
                                        @csrf
                                        <input type="hidden" name="remote_code" value="{{ $state['remote_code'] }}">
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
                                        <input type="hidden" name="remote_code" value="{{ $state['remote_code'] }}">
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
