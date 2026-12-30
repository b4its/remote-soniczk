@props([
    'state',
    'bankPublicUrl' => 'http://localhost:16925',
])

@php
    $snapshot = is_array($state['bank_snapshot'] ?? null) ? $state['bank_snapshot'] : [];
    $bankUser = is_array($snapshot['user'] ?? null) ? $snapshot['user'] : [];
    $recipients = is_array($snapshot['recipients'] ?? null) ? $snapshot['recipients'] : [];
    $pendingTransfers = is_array($snapshot['pending_transfers'] ?? null) ? $snapshot['pending_transfers'] : [];
    $accounts = is_array($snapshot['accounts'] ?? null) ? $snapshot['accounts'] : [];
    $primaryAccount = $accounts[0] ?? null;

    $recipientCount = count($recipients);
    $recipientIndex = $recipientCount > 0 ? ($state['selected_recipient_index'] % $recipientCount) : 0;
    $activeRecipient = $recipientCount > 0 ? $recipients[$recipientIndex] : null;
    $activePending = $pendingTransfers[0] ?? null;
    $isShielded = (bool) ($bankUser['privacy_shield'] ?? false);
    $selectedZone = $state['selected_zone'] ?? 'right';
    $remoteMode = $state['remote_mode'] ?? 'transfer';
    if ($activePending !== null && $remoteMode === 'transfer') {
        $remoteMode = 'authorize';
    }
@endphp

<div
    id="sonic-remote-deck"
    data-command-url="{{ route('remote.command') }}"
    data-qr-url="{{ route('remote.qr-pass') }}"
    data-snapshot-url="{{ route('remote.snapshot') }}"
    data-selected-zone="{{ $selectedZone }}"
    data-remote-mode="{{ $remoteMode }}"
    class="border border-obsidian-border bg-obsidian text-paper p-5 sm:p-6 space-y-5"
>
    {{-- Top Remote Status Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-obsidian-border pb-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-plum-soft"></span>
                <span class="font-mono text-[10px] tracking-[0.1em] text-plum-soft uppercase">
                    LINKED · {{ $bankUser['customer_code'] ?? 'BANK SONIC-ZK' }}
                </span>
            </div>
            <p class="mt-1 text-sm font-semibold text-paper">
                {{ $bankUser['name'] ?? 'Connected Customer' }}
            </p>
            <p class="font-mono text-xs text-paper/70">
                {{ $primaryAccount['account_name'] ?? 'Primary Checking' }} ·
                <span id="remote-live-balance">{{ $bankUser['formatted_total_balance'] ?? 'Rp 0' }}</span>
            </p>
        </div>

        <div class="flex items-center gap-2">
            <form method="POST" action="{{ route('remote.command') }}">
                @csrf
                <input type="hidden" name="action" value="toggle_privacy_shield">
                <button
                    type="submit"
                    aria-pressed="{{ $isShielded ? 'true' : 'false' }}"
                    title="{{ $isShielded ? 'Show balances on Bank SONIC-ZK' : 'Hide balances on Bank SONIC-ZK' }}"
                    class="inline-flex items-center gap-1.5 border px-2.5 py-1.5 font-mono text-[10px] uppercase transition-colors {{ $isShielded ? 'border-plum-soft bg-plum text-paper' : 'border-obsidian-border bg-obsidian-panel text-paper/80 hover:border-plum-soft' }}"
                >
                    <x-soniczk.eye-icon :closed="$isShielded" />
                    <span>{{ $isShielded ? 'Hidden' : 'Visible' }}</span>
                </button>
            </form>

            <a
                href="{{ $bankPublicUrl }}/dashboard"
                target="_blank"
                rel="noopener noreferrer"
                class="border border-obsidian-border bg-obsidian-panel px-2.5 py-1.5 font-mono text-[10px] text-paper/80 uppercase transition-colors hover:border-plum-soft hover:text-paper"
            >
                Bank ↗
            </a>
        </div>
    </div>

    {{-- Remote Mode Selector --}}
    <div class="grid grid-cols-3 border border-obsidian-border bg-obsidian-panel font-mono text-[10px] tracking-[0.08em] uppercase" role="tablist" aria-label="Remote modes">
        <button
            type="button"
            data-remote-mode-btn="transfer"
            class="py-2 transition-colors {{ $remoteMode === 'transfer' ? 'bg-plum text-paper' : 'text-paper/65 hover:text-paper' }}"
        >
            01 Transfer
        </button>
        <button
            type="button"
            data-remote-mode-btn="authorize"
            class="py-2 transition-colors {{ $remoteMode === 'authorize' ? 'bg-plum text-paper' : 'text-paper/65 hover:text-paper' }}"
        >
            02 Auth ({{ count($pendingTransfers) }})
        </button>
        <button
            type="button"
            data-remote-mode-btn="qr"
            class="py-2 transition-colors {{ $remoteMode === 'qr' ? 'bg-plum text-paper' : 'text-paper/65 hover:text-paper' }}"
        >
            03 QR Login
        </button>
    </div>

    {{-- Mode 01: Quick Transfer Screen --}}
    <div data-remote-panel="transfer" class="{{ $remoteMode === 'transfer' ? '' : 'hidden' }} space-y-4">
        {{-- Beneficiary Stepper --}}
        <div class="border border-obsidian-border bg-obsidian-panel p-3.5">
            <div class="flex items-center justify-between gap-2">
                <button
                    type="button"
                    data-remote-recipient-step="prev_recipient"
                    class="border border-obsidian-border px-2.5 py-1.5 font-mono text-xs text-paper/80 transition-colors hover:border-plum-soft hover:text-paper"
                    aria-label="Previous recipient"
                >
                    ◀
                </button>
                <div class="min-w-0 text-center">
                    <p class="font-mono text-[10px] tracking-[0.08em] text-plum-soft uppercase">TARGET BENEFICIARY</p>
                    @if ($activeRecipient)
                        <p id="remote-recipient-name" class="mt-0.5 truncate text-sm font-semibold text-paper">
                            {{ $activeRecipient['account_holder_name'] }}
                        </p>
                        <p id="remote-recipient-meta" class="truncate font-mono text-[11px] text-paper/65">
                            {{ $activeRecipient['bank_code'] }} · {{ $activeRecipient['formatted_number'] }}
                        </p>
                    @else
                        <p id="remote-recipient-name" class="mt-0.5 text-sm text-paper/75">No saved contacts yet</p>
                        <p id="remote-recipient-meta" class="font-mono text-[10px] text-paper/55">Add contacts in Bank SONIC-ZK</p>
                    @endif
                </div>
                <button
                    type="button"
                    data-remote-recipient-step="next_recipient"
                    class="border border-obsidian-border px-2.5 py-1.5 font-mono text-xs text-paper/80 transition-colors hover:border-plum-soft hover:text-paper"
                    aria-label="Next recipient"
                >
                    ▶
                </button>
            </div>
        </div>

        {{-- 3-Column Spatial Readout (Kiri · Tengah · Kanan) --}}
        <div class="grid grid-cols-3 gap-2">
            @foreach ([
                ['zone' => 'left', 'dir' => 'KIRI', 'amount' => 'Rp 100.000'],
                ['zone' => 'center', 'dir' => 'TENGAH', 'amount' => 'Rp 300.000'],
                ['zone' => 'right', 'dir' => 'KANAN', 'amount' => 'Rp 500.000'],
            ] as $slot)
                @php $active = $selectedZone === $slot['zone']; @endphp
                <div
                    data-remote-slot="{{ $slot['zone'] }}"
                    class="border px-3 py-3 text-center transition-colors {{ $active ? 'border-plum-soft bg-plum/70' : 'border-obsidian-border bg-obsidian-panel' }}"
                >
                    <span class="block font-mono text-[10px] tracking-[0.08em] text-paper/65 uppercase">{{ $slot['dir'] }}</span>
                    <span class="mt-1 block font-mono text-xs font-semibold text-paper">{{ $slot['amount'] }}</span>
                </div>
            @endforeach
        </div>

        <form method="POST" action="{{ route('remote.transfers.initiate') }}" class="space-y-3">
            @csrf
            <input type="hidden" id="remote_zone_input" name="zone" value="{{ $selectedZone }}">
            <input type="hidden" id="remote_recipient_id_input" name="recipient_id" value="{{ $activeRecipient['id'] ?? '' }}">

            <button
                type="submit"
                @disabled($activeRecipient === null)
                class="flex w-full items-center justify-between border border-plum-soft/50 bg-plum px-4 py-3 text-sm font-medium text-paper transition-colors hover:bg-plum-hover disabled:opacity-50"
            >
                <span>Stage Transfer on Bank SONIC-ZK</span>
                <span aria-hidden="true">→</span>
            </button>
        </form>
    </div>

    {{-- Mode 02: Pending Transfer Authorization --}}
    <div data-remote-panel="authorize" class="{{ $remoteMode === 'authorize' ? '' : 'hidden' }} space-y-4">
        @if ($activePending)
            <div class="border border-obsidian-border bg-obsidian-panel p-4 space-y-3">
                <div class="flex items-center justify-between font-mono text-[10px] tracking-[0.08em] text-plum-soft uppercase">
                    <span>PENDING BANK TRANSFER</span>
                    <span>{{ $activePending['reference_code'] }}</span>
                </div>
                <p class="text-2xl font-semibold text-paper">{{ $activePending['formatted_amount'] }}</p>
                <p class="text-xs text-paper/75">
                    To <strong class="text-paper">{{ $activePending['recipient_name'] }}</strong> · {{ $activePending['recipient_bank_code'] }}
                </p>
            </div>

            <form method="POST" action="{{ route('remote.transfers.authorize', $activePending['id']) }}" class="space-y-3">
                @csrf
                <div>
                    <label for="remote_pin_input" class="sonic-label block text-paper/70">6-DIGIT BANK PIN</label>
                    <input
                        id="remote_pin_input"
                        type="password"
                        name="pin"
                        inputmode="numeric"
                        maxlength="6"
                        required
                        placeholder="••••••"
                        class="mt-1.5 w-full border border-obsidian-border bg-obsidian-panel px-4 py-2.5 text-center font-mono text-base tracking-[0.45em] text-paper focus:border-plum-soft focus:outline-none"
                    >
                </div>
                <button
                    type="submit"
                    class="flex w-full items-center justify-between border border-plum-soft/50 bg-plum px-4 py-3 text-sm font-medium text-paper transition-colors hover:bg-plum-hover"
                >
                    <span>Authorize &amp; Settle via Remote</span>
                    <span aria-hidden="true">✓</span>
                </button>
            </form>

            <form method="POST" action="{{ route('remote.transfers.cancel', $activePending['id']) }}">
                @csrf
                <button
                    type="submit"
                    class="flex w-full items-center justify-between bg-terracotta px-4 py-2.5 text-xs font-medium text-paper transition-colors hover:bg-terracotta-hover"
                >
                    <span>Cancel Pending Transfer</span>
                    <span aria-hidden="true">✕</span>
                </button>
            </form>
        @else
            <div class="border border-obsidian-border bg-obsidian-panel p-5 text-center text-xs text-paper/70">
                No pending transfers on Bank SONIC-ZK. Stage one from <strong class="text-paper">01 Transfer</strong> or in the Bank web app.
            </div>
        @endif
    </div>

    {{-- Mode 03: Scannable QR Login Pass --}}
    <div data-remote-panel="qr" class="{{ $remoteMode === 'qr' ? '' : 'hidden' }} space-y-4">
        <div class="border border-obsidian-border bg-obsidian-panel p-4 text-center space-y-3">
            <p class="font-mono text-[10px] tracking-[0.08em] text-plum-soft uppercase">
                CAMERA QR LOGIN PASS · BANK SONIC-ZK
            </p>
            <div class="mx-auto flex h-48 w-48 items-center justify-center bg-paper p-3">
                <div id="remote-qr-svg" class="h-full w-full flex items-center justify-center text-ink font-mono text-[10px]">
                    Generating QR...
                </div>
            </div>
            <p id="remote-qr-status" class="font-mono text-[10px] text-paper/70">
                Open {{ $bankPublicUrl }}/login and scan this QR pass with camera.
            </p>
            <button
                type="button"
                id="refresh-remote-qr-btn"
                class="border border-obsidian-border bg-obsidian px-4 py-2 font-mono text-[10px] text-plum-soft uppercase transition-colors hover:border-plum-soft hover:text-paper"
            >
                Generate Fresh QR Pass ↻
            </button>
        </div>
    </div>

    {{-- Physical 3-Button Remote Control Pad: KIRI · TENGAH · KANAN --}}
    <div class="border-t border-obsidian-border pt-4">
        <div class="mb-2.5 flex items-center justify-between font-mono text-[10px] tracking-[0.1em] text-paper/55 uppercase">
            <span>REMOTE CONTROL PAD</span>
            <span>KIRI · TENGAH · KANAN</span>
        </div>

        <div class="grid grid-cols-3 gap-2.5" role="group" aria-label="Left Center Right Remote Controls">
            <button
                type="button"
                data-remote-paddle="left"
                class="group border px-3 py-4 text-center transition-colors {{ $selectedZone === 'left' ? 'border-plum-soft bg-plum text-paper' : 'border-obsidian-border bg-obsidian-panel text-paper/85 hover:border-plum-soft' }}"
            >
                <span class="block font-mono text-sm tracking-[0.15em]">◀ •</span>
                <span class="mt-1 block font-mono text-[11px] font-semibold tracking-[0.1em] uppercase">KIRI</span>
                <span class="mt-0.5 block font-mono text-[10px] opacity-70">Rp 100K</span>
            </button>

            <button
                type="button"
                data-remote-paddle="center"
                class="group border px-3 py-4 text-center transition-colors {{ $selectedZone === 'center' ? 'border-plum-soft bg-plum text-paper' : 'border-obsidian-border bg-obsidian-panel text-paper/85 hover:border-plum-soft' }}"
            >
                <span class="block font-mono text-sm tracking-[0.15em]">● ••</span>
                <span class="mt-1 block font-mono text-[11px] font-semibold tracking-[0.1em] uppercase">TENGAH</span>
                <span class="mt-0.5 block font-mono text-[10px] opacity-70">Rp 300K</span>
            </button>

            <button
                type="button"
                data-remote-paddle="right"
                class="group border px-3 py-4 text-center transition-colors {{ $selectedZone === 'right' ? 'border-plum-soft bg-plum text-paper' : 'border-obsidian-border bg-obsidian-panel text-paper/85 hover:border-plum-soft' }}"
            >
                <span class="block font-mono text-sm tracking-[0.15em]">••• ▶</span>
                <span class="mt-1 block font-mono text-[11px] font-semibold tracking-[0.1em] uppercase">KANAN</span>
                <span class="mt-0.5 block font-mono text-[10px] opacity-70">Rp 500K</span>
            </button>
        </div>

        <div class="mt-3 flex items-center justify-between gap-2 text-[10px] font-mono text-paper/60 uppercase">
            <span id="remote-paddle-status">READY · KEYS ← / ENTER / →</span>
            <form method="POST" action="{{ route('remote.disconnect') }}">
                @csrf
                <button type="submit" class="text-terracotta hover:underline underline-offset-4 uppercase">
                    Unpair Remote
                </button>
            </form>
        </div>
    </div>
</div>
