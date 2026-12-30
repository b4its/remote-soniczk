<x-layouts.app
    title="SONIC-ZK · Audio Receipt"
    surface="alabaster"
    :eyewear-volume="$state['eyewear_volume']"
    :clicker-enabled="$state['clicker_enabled']"
    :clicker-volume="$state['clicker_volume']"
>
    <header class="border-b border-lavender-border bg-lavender px-6 py-5 sm:px-8">
        <div class="mx-auto max-w-5xl">
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('app.ready') }}" class="inline-flex items-center gap-2.5 text-ink">
                    <x-soniczk.brand-mark />
                    <span class="font-mono text-xs font-semibold tracking-[0.14em] uppercase">SONIC-ZK REMOTE</span>
                </a>
                <span class="sonic-label text-ink-muted">AUDIO RECEIPT</span>
            </div>
            <p class="mt-3 font-mono text-xs font-medium tracking-[0.08em] text-plum uppercase">✓ AUTHORIZED</p>
        </div>
    </header>

    <main id="main-content" class="flex-1 flex items-center">
        <div class="mx-auto w-full max-w-5xl px-6 py-8 sm:px-8 sm:py-12">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center lg:gap-14">
                <div class="lg:col-span-6">
                    <p class="text-4xl font-semibold tracking-tight text-ink sm:text-5xl">
                        {{ $bankReceipt['formatted_amount'] ?? $state['selected_option']['amount'] }}
                    </p>
                    <h1 class="mt-3 text-lg font-semibold text-ink">
                        {{ $bankReceipt ? 'Bank Transfer Authorized' : 'Cash Withdrawal Authorized' }}
                    </h1>
                    <p class="mt-1.5 text-sm text-ink-muted">
                        @if ($bankReceipt)
                            Settled via SONIC-ZK Remote to {{ $bankReceipt['recipient_name'] }} ({{ $bankReceipt['recipient_bank_code'] }}).
                        @else
                            Collect your cash from the ATM slot.
                        @endif
                    </p>

                    <button
                        type="button"
                        id="replay-receipt-audio-btn"
                        data-amount="{{ $bankReceipt['formatted_amount'] ?? $state['selected_option']['amount'] }}"
                        class="mt-6 inline-flex items-center gap-2 border border-hairline bg-paper px-4 py-2.5 font-mono text-[11px] uppercase text-plum transition-colors hover:bg-lavender"
                    >
                        <span>Replay Voice Readout</span>
                        <span aria-hidden="true">▷</span>
                    </button>
                </div>

                <div class="lg:col-span-6 flex flex-col justify-between">
                    <div>
                        <p class="sonic-label mb-3 text-ink-muted">TRANSACTION RECORD</p>
                        <div class="divide-y divide-hairline border-t border-b border-hairline text-sm">
                            <div class="flex items-center justify-between py-3.5">
                                <span class="text-ink-muted">ZKP Verified</span>
                                <span class="font-medium text-ink">Yes</span>
                            </div>
                            @if ($bankReceipt)
                                <div class="flex items-center justify-between py-3.5">
                                    <span class="text-ink-muted">Bank Reference</span>
                                    <span class="font-mono text-xs text-ink">{{ $bankReceipt['reference_code'] }}</span>
                                </div>
                            @endif
                            <div class="flex items-center justify-between py-3.5">
                                <span class="text-ink-muted">Nullifier</span>
                                <span class="font-mono text-xs text-ink">{{ $bankReceipt['nullifier'] ?? $state['nullifier'] }}</span>
                            </div>
                            <div class="flex items-center justify-between py-3.5">
                                <span class="text-ink-muted">Voice Readout Complete</span>
                                <span class="font-medium text-ink">
                                    {{ $state['eyewear_volume'] > 0 ? "Yes (Vol {$state['eyewear_volume']}%)" : 'Muted (0%)' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <a
                            href="{{ route('app.ready') }}"
                            class="flex w-full items-center justify-between bg-plum px-5 py-3.5 text-sm font-medium text-paper transition-colors hover:bg-plum-hover"
                        >
                            <span>Done</span>
                            <span aria-hidden="true">✓</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <x-soniczk.flow-dock surface="alabaster" active="app.receipt" />
</x-layouts.app>
