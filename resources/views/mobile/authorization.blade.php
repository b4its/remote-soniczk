<x-layouts.app
    title="SONIC-ZK · Zero-Knowledge Authorization"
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

            <span class="sonic-label text-ink-muted">AUTHORIZATION</span>
        </div>
    </header>

    <main id="main-content" class="flex-1 flex items-center">
        <div class="mx-auto w-full max-w-5xl px-6 py-8 sm:px-8 sm:py-12">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center lg:gap-14">
                <div class="lg:col-span-6">
                    <p class="sonic-label text-ink-muted">STEP 02 / 03 — ZKP HANDSHAKE</p>
                    <h1 class="mt-2.5 text-3xl font-semibold leading-tight tracking-tight text-ink sm:text-4xl">
                        Confirming<br>ownership<br>privately
                    </h1>
                    <p class="mt-4 text-sm leading-relaxed text-ink-muted">
                        Your device proves it can authorize the transaction without exposing your PIN on public terminals.
                    </p>

                    <div class="mt-8 border border-hairline bg-paper p-4 space-y-2">
                        <div class="flex items-center justify-between font-mono text-[11px] tracking-[0.08em] text-ink-muted uppercase">
                            <span>SELECTED AMOUNT</span>
                            <strong class="text-ink font-semibold">
                                {{ $activeBankTransfer['formatted_amount'] ?? $state['selected_option']['amount'] }}
                            </strong>
                        </div>
                        @if ($activeBankTransfer)
                            <div class="flex items-center justify-between border-t border-hairline pt-2 font-mono text-[11px] text-ink-muted">
                                <span>BANK RECIPIENT</span>
                                <strong class="text-plum">{{ $activeBankTransfer['recipient_name'] }} · {{ $activeBankTransfer['recipient_bank_code'] }}</strong>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-6 flex flex-col justify-between">
                    <div>
                        <p class="sonic-label mb-3 text-ink-muted">VERIFICATION CHECKLIST</p>
                        <div class="divide-y divide-hairline border-t border-b border-hairline">
                            <div class="flex items-start gap-3 py-4">
                                <span class="mt-0.5 text-sm font-bold text-plum" aria-hidden="true">✓</span>
                                <div>
                                    <p class="text-sm font-semibold text-ink">Local match</p>
                                    <p class="text-xs text-ink-muted">Authentication confirmed on this device</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3 py-4">
                                <span class="mt-0.5 text-sm font-bold text-plum" aria-hidden="true">✓</span>
                                <div>
                                    <p class="text-sm font-semibold text-ink">ZKP generated</p>
                                    <p class="text-xs text-ink-muted">Proof sent for verification</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3 py-4">
                                <span class="mt-0.5 text-sm font-bold text-plum" aria-hidden="true">✓</span>
                                <div>
                                    <p class="text-sm font-semibold text-ink">Zero PINs transmitted</p>
                                    <p class="text-xs text-ink-muted">Your PIN stays on your device</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <div class="flex items-center justify-between font-mono text-[11px] tracking-[0.08em] text-ink-muted uppercase">
                            <span>VERIFYING PROOF</span>
                            <span id="zkp-step-counter">02 / 03</span>
                        </div>
                        <div class="mt-2 h-1 w-full bg-sand">
                            <div id="zkp-progress-bar" class="h-1 w-2/3 bg-plum transition-all duration-500"></div>
                        </div>
                        <p class="mt-2.5 text-xs text-ink-muted">Keep your phone near the ATM or linked bank terminal.</p>

                        <form method="POST" action="{{ route('app.authorization.verify') }}" class="mt-6 space-y-3">
                            @csrf

                            @if ($activeBankTransfer)
                                <div>
                                    <label for="pin" class="sonic-label block text-ink-muted">
                                        6-DIGIT BANK SONIC-ZK PIN ({{ $activeBankTransfer['reference_code'] }})
                                    </label>
                                    <input
                                        id="pin"
                                        type="password"
                                        name="pin"
                                        inputmode="numeric"
                                        maxlength="6"
                                        required
                                        placeholder="••••••"
                                        class="mt-1.5 w-full border border-hairline bg-paper px-4 py-3 text-center font-mono text-base tracking-[0.4em] text-ink focus:border-plum focus:outline-none"
                                    >
                                    @error('pin')
                                        <p class="mt-1 font-mono text-[11px] text-terracotta">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endif

                            <button
                                type="submit"
                                class="flex w-full items-center justify-between bg-plum px-5 py-3.5 text-sm font-medium text-paper transition-colors hover:bg-plum-hover"
                            >
                                <span>{{ $activeBankTransfer ? 'Authorize Bank Transfer' : 'Authorize Withdrawal' }}</span>
                                <span aria-hidden="true">✓</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <x-soniczk.flow-dock surface="alabaster" active="app.authorization" />
</x-layouts.app>
