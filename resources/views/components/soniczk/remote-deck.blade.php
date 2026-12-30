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

    $atm = is_array($snapshot['atm'] ?? null) ? $snapshot['atm'] : [];
    $atmScreen = (string) ($atm['screen'] ?? 'menu');
    $atmButtons = is_array($atm['buttons'] ?? null) ? $atm['buttons'] : [];
    $defaultAtmButtons = [
        'left' => ['label' => 'Kembali ke Pengaturan', 'hint' => '<-----------'],
        'center' => ['label' => 'Tarik Tunai', 'hint' => '• TARIK TUNAI •'],
        'right' => ['label' => 'Transfer', 'hint' => '----------->'],
    ];
    foreach (['left', 'center', 'right'] as $dirKey) {
        $atmButtons[$dirKey] = array_merge($defaultAtmButtons[$dirKey], is_array($atmButtons[$dirKey] ?? null) ? $atmButtons[$dirKey] : []);
    }
@endphp

<div
    id="sonic-remote-deck"
    data-command-url="{{ route('remote.command') }}"
    data-enroll-url="{{ route('remote.biometrics.enroll') }}"
    data-challenge-url="{{ route('remote.biometrics.challenge') }}"
    data-snapshot-url="{{ route('remote.snapshot') }}"
    data-selected-zone="{{ $selectedZone }}"
    data-remote-mode="{{ $remoteMode }}"
    data-atm-screen="{{ $atmScreen }}"
    class="border border-obsidian-border bg-obsidian text-paper p-5 sm:p-6 space-y-5"
>
    {{-- Top Remote Status Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-obsidian-border pb-4">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-plum-soft"></span>
                <span class="font-mono text-[10px] tracking-[0.1em] text-plum-soft uppercase">
                    LINKED · {{ $bankUser['customer_code'] ?? 'BANK SONIC-ZK' }}
                </span>
                <span class="border border-obsidian-border bg-obsidian-panel px-1.5 py-0.5 font-mono text-[10px] text-paper/75">
                    {{ $state['remote_code'] }}
                </span>
            </div>
            <p class="mt-1 text-sm font-semibold text-paper">
                {{ $bankUser['name'] ?? 'Connected Customer' }}
            </p>
            <p class="font-mono text-xs text-paper/70">
                {{ $primaryAccount['account_name'] ?? 'Primary Checking' }} ·
                <span id="remote-live-balance">{{ $bankUser['formatted_total_balance'] ?? 'Rp 0' }}</span>
                · <span id="remote-fingerprint-count" data-count="{{ (int) ($bankUser['fingerprint_count'] ?? 0) }}">Biometrics: {{ (int) ($bankUser['fingerprint_count'] ?? 0) }}</span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button
                type="button"
                id="remote-enroll-fingerprint-btn"
                data-user-label="{{ $bankUser['name'] ?? 'SONIC-ZK Customer' }}"
                class="hidden border border-obsidian-border bg-obsidian-panel px-2.5 py-1.5 font-mono text-[10px] text-plum-soft uppercase transition-colors hover:border-plum-soft hover:text-paper"
            >
                + Enroll Fingerprint
            </button>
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
                href="{{ route('remote.open-bank') }}"
                title="Redirect directly to {{ $bankPublicUrl }}"
                class="border border-plum-soft/60 bg-plum px-2.5 py-1.5 font-mono text-[10px] text-paper uppercase transition-colors hover:bg-plum-hover"
            >
                Bank →
            </a>
        </div>
    </div>

    {{-- Remote Mode Selector --}}
    <div class="grid grid-cols-2 border border-obsidian-border bg-obsidian-panel font-mono text-[10px] tracking-[0.08em] uppercase" role="tablist" aria-label="Remote modes">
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
                    <label for="remote_pin_input" class="sonic-label block text-paper/70 mb-1.5">6-DIGIT BANK PIN</label>
                    <x-soniczk.secret-input
                        id="remote_pin_input"
                        name="pin"
                        inputmode="numeric"
                        maxlength="6"
                        :required="true"
                        theme="dark"
                        placeholder="••••••"
                        input-class="text-center font-mono text-base tracking-[0.45em]"
                    />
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

    {{-- Physical 3-Button Remote Control Pad: KIRI · TENGAH · KANAN (Synced ATM Controls) --}}
    <div class="border-t border-obsidian-border pt-4 space-y-3">
        <div class="flex items-center justify-between font-mono text-[10px] tracking-[0.1em] text-paper/55 uppercase">
            <span data-tts="Mode aksesibilitas tunanetra, pencet satu kali untuk suara, pencet dua kali untuk aksi">1× SUARA · 2× AKSI</span>
            <span>KIRI · TENGAH · KANAN</span>
        </div>

        <div id="remote-atm-display" class="border border-obsidian-border bg-obsidian-panel p-3 space-y-1.5">
            <div class="flex items-center justify-between gap-2 font-mono text-[10px]">
                <span id="remote-atm-title" class="text-plum-soft uppercase">{{ $atm['title'] ?? 'MENU UTAMA ATM BANK SONIC-ZK' }}</span>
                <span id="remote-atm-tag" class="border border-obsidian-border px-1.5 py-0.5 text-paper/70 uppercase">{{ $atm['status_tag'] ?? 'MENU UTAMA' }}</span>
            </div>
            <p id="remote-atm-prompt" class="text-xs text-paper/90">
                {{ $atm['prompt'] ?? 'Pilih KIRI (Pengaturan), TENGAH (Tarik Tunai), atau KANAN (Transfer).' }}
            </p>
        </div>

        <div class="grid grid-cols-3 gap-2.5" role="group" aria-label="Left Center Right Remote Controls">
            <button
                type="button"
                data-remote-paddle="left"
                @disabled($atmScreen === 'withdraw_processing')
                class="group border px-3 py-3.5 text-center transition-colors disabled:opacity-50 {{ $selectedZone === 'left' ? 'border-plum-soft bg-plum text-paper' : 'border-obsidian-border bg-obsidian-panel text-paper/85 hover:border-plum-soft' }}"
            >
                <span class="block font-mono text-xs tracking-[0.1em]" data-remote-paddle-hint="left">{{ $atmButtons['left']['hint'] }}</span>
                <span class="mt-1 block font-mono text-[11px] font-semibold tracking-[0.1em] uppercase">KIRI</span>
                <span class="mt-0.5 block font-mono text-[10px] opacity-80 truncate" data-remote-paddle-label="left">{{ $atmButtons['left']['label'] }}</span>
            </button>

            <button
                type="button"
                data-remote-paddle="center"
                @disabled($atmScreen === 'withdraw_processing')
                class="group border px-3 py-3.5 text-center transition-colors disabled:opacity-50 {{ $selectedZone === 'center' ? 'border-plum-soft bg-plum text-paper' : 'border-obsidian-border bg-obsidian-panel text-paper/85 hover:border-plum-soft' }}"
            >
                <span class="block font-mono text-xs tracking-[0.1em]" data-remote-paddle-hint="center">{{ $atmButtons['center']['hint'] }}</span>
                <span class="mt-1 block font-mono text-[11px] font-semibold tracking-[0.1em] uppercase">TENGAH</span>
                <span class="mt-0.5 block font-mono text-[10px] opacity-80 truncate" data-remote-paddle-label="center">{{ $atmButtons['center']['label'] }}</span>
            </button>

            <button
                type="button"
                data-remote-paddle="right"
                @disabled($atmScreen === 'withdraw_processing')
                class="group border px-3 py-3.5 text-center transition-colors disabled:opacity-50 {{ $selectedZone === 'right' ? 'border-plum-soft bg-plum text-paper' : 'border-obsidian-border bg-obsidian-panel text-paper/85 hover:border-plum-soft' }}"
            >
                <span class="block font-mono text-xs tracking-[0.1em]" data-remote-paddle-hint="right">{{ $atmButtons['right']['hint'] }}</span>
                <span class="mt-1 block font-mono text-[11px] font-semibold tracking-[0.1em] uppercase">KANAN</span>
                <span class="mt-0.5 block font-mono text-[10px] opacity-80 truncate" data-remote-paddle-label="right">{{ $atmButtons['right']['label'] }}</span>
            </button>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 text-[10px] font-mono text-paper/60 uppercase">
            <span id="remote-paddle-status">READY · KEYS ← / ↓ / →</span>
            <div class="flex items-center gap-3">
                <button type="button" id="remote-atm-reset-btn" class="text-plum-soft hover:underline underline-offset-4 uppercase">
                    Menu ATM ↻
                </button>
                <form method="POST" action="{{ route('remote.disconnect') }}">
                    @csrf
                    <button type="submit" class="text-terracotta hover:underline underline-offset-4 uppercase">
                        Unpair Remote
                    </button>
                </form>
            </div>
        </div>
    </div>

    <x-soniczk.quick-accounts
        variant="dark"
        :remote-code="$state['remote_code']"
        :bank-public-url="$bankPublicUrl"
        :active-customer-code="$bankUser['customer_code'] ?? null"
    />
</div>
