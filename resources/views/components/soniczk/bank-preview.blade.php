@props([
    'state',
    'bankPublicUrl' => 'http://localhost:16925',
])

@php
    $snapshot = is_array($state['bank_snapshot'] ?? null) ? $state['bank_snapshot'] : [];
    $bankUser = is_array($snapshot['user'] ?? null) ? $snapshot['user'] : [];
    $device = is_array($snapshot['device'] ?? null) ? $snapshot['device'] : [];
    $accounts = is_array($snapshot['accounts'] ?? null) ? $snapshot['accounts'] : [];
    $pendingTransfers = is_array($snapshot['pending_transfers'] ?? null) ? $snapshot['pending_transfers'] : [];
    $recentTransfers = is_array($snapshot['recent_transfers'] ?? null) ? $snapshot['recent_transfers'] : [];
    $recentLedger = is_array($snapshot['recent_ledger'] ?? null) ? $snapshot['recent_ledger'] : [];
    $atm = is_array($snapshot['atm'] ?? null) ? $snapshot['atm'] : [];
    $atmScreen = (string) ($atm['screen'] ?? 'menu');
    $atmButtons = is_array($atm['buttons'] ?? null) ? $atm['buttons'] : [];
    $defaultAtmButtons = [
        'left' => ['label' => 'Kembali ke Pengaturan', 'sub' => 'KIRI', 'hint' => '<-----------'],
        'center' => ['label' => 'Tarik Tunai', 'sub' => 'TENGAH', 'hint' => '• TARIK TUNAI •'],
        'right' => ['label' => 'Transfer', 'sub' => 'KANAN', 'hint' => '----------->'],
    ];
    foreach (['left', 'center', 'right'] as $dirKey) {
        $atmButtons[$dirKey] = array_merge($defaultAtmButtons[$dirKey], is_array($atmButtons[$dirKey] ?? null) ? $atmButtons[$dirKey] : []);
    }
    $isShielded = (bool) ($bankUser['privacy_shield'] ?? false);
    $activeDirection = (string) ($bankUser['spatial_direction'] ?? $state['selected_zone'] ?? 'center');
    $combinedTransfers = array_slice(array_merge($pendingTransfers, $recentTransfers), 0, 5);
@endphp

<section
    id="sonic-bank-preview-panel"
    data-open-bank-url="{{ route('remote.open-bank') }}"
    data-snapshot-url="{{ route('remote.snapshot') }}"
    class="mt-10 border border-hairline bg-sand p-5 sm:p-6 space-y-5"
    aria-label="Live Bank SONIC-ZK Preview"
>
    {{-- Preview Header & Auto-Connect Controls --}}
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-hairline pb-4">
        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-plum"></span>
                <span class="font-mono text-[11px] font-semibold tracking-[0.08em] text-plum uppercase">
                    LIVE BANK SONIC-ZK PREVIEW
                </span>
                <span class="border border-hairline bg-paper px-2 py-0.5 font-mono text-[10px] text-ink-muted">
                    AUTO-CONNECTED · {{ $bankPublicUrl }}
                </span>
            </div>
            <p class="text-xs text-ink-muted">
                Every action on the remote (<span class="font-mono text-ink">KIRI · TENGAH · KANAN</span>, shield, transfer) syncs directly into Bank SONIC-ZK.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span id="preview-sync-time" class="font-mono text-[10px] text-ink-muted uppercase">
                LIVE SYNC ACTIVE
            </span>
            <button
                type="button"
                id="preview-sync-btn"
                class="border border-hairline bg-paper px-3 py-1.5 font-mono text-[10px] text-ink uppercase transition-colors hover:border-plum hover:text-plum"
            >
                Sync Now ↻
            </button>
            <a
                href="{{ route('remote.open-bank', ['target' => 'dashboard']) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="bg-plum px-3.5 py-1.5 font-mono text-[10px] text-paper uppercase transition-colors hover:bg-plum-hover"
            >
                Open Auto-Logged Bank ↗
            </a>
        </div>
    </div>

    {{-- Mode Switcher + Direct Auto-Authenticated Bank Pages --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="inline-grid grid-cols-2 border border-hairline bg-paper font-mono text-[10px] tracking-[0.08em] uppercase" role="tablist" aria-label="Bank preview modes">
            <button
                type="button"
                role="tab"
                aria-selected="true"
                data-bank-preview-tab="overview"
                class="bg-plum px-3.5 py-2 text-paper transition-colors"
            >
                01 Live Sync Mirror
            </button>
            <button
                type="button"
                role="tab"
                aria-selected="false"
                data-bank-preview-tab="iframe"
                class="border-l border-hairline px-3.5 py-2 text-ink-muted transition-colors hover:text-plum"
            >
                02 Live Web Embed
            </button>
        </div>

        <div class="flex flex-wrap gap-1.5 font-mono text-[10px] uppercase">
            <a
                href="{{ route('remote.open-bank', ['target' => 'transfers']) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="border border-hairline bg-paper px-2.5 py-1.5 text-ink transition-colors hover:border-plum hover:text-plum"
            >
                Transfer Page ↗
            </a>
            <a
                href="{{ route('remote.open-bank', ['target' => 'accounts']) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="border border-hairline bg-paper px-2.5 py-1.5 text-ink transition-colors hover:border-plum hover:text-plum"
            >
                Vaults ↗
            </a>
            <a
                href="{{ route('remote.open-bank', ['target' => 'transactions']) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="border border-hairline bg-paper px-2.5 py-1.5 text-ink transition-colors hover:border-plum hover:text-plum"
            >
                Full Ledger ↗
            </a>
        </div>
    </div>

    {{-- Mode 01: Live Synced Mirror of Bank SONIC-ZK --}}
    <div data-bank-preview-panel="overview" class="border border-hairline bg-alabaster p-4 sm:p-6 space-y-5">
        {{-- Bank Header Bar --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-hairline pb-3">
            <div class="flex items-center gap-2.5">
                <x-soniczk.brand-mark />
                <span class="font-mono text-xs font-semibold tracking-[0.12em] text-ink uppercase">
                    BANK SONIC-ZK PORTAL
                </span>
            </div>
            <div class="flex flex-wrap items-center gap-2 font-mono text-[10px] uppercase">
                <span id="preview-user-header" class="text-ink-muted">
                    {{ $bankUser['name'] ?? 'Connected Customer' }} · {{ $bankUser['customer_code'] ?? 'SNK-00000' }}
                </span>
                <span
                    id="preview-shield-badge"
                    class="border px-2 py-0.5 {{ $isShielded ? 'border-plum bg-plum text-paper' : 'border-hairline bg-paper text-ink-muted' }}"
                >
                    {{ $isShielded ? 'Shield Hidden' : 'Balance Visible' }}
                </span>
            </div>
        </div>

        {{-- Overview Metrics & Connected Accounts --}}
        <div class="grid gap-5 lg:grid-cols-12">
            <div class="lg:col-span-5 border border-hairline bg-paper p-5 flex flex-col justify-between space-y-4">
                <div>
                    <p class="sonic-label text-ink-muted">TOTAL BANK LIQUIDITY</p>
                    <p id="preview-total-balance" class="mt-2 text-3xl font-semibold tracking-tight text-ink sonic-tabular">
                        {{ $bankUser['formatted_total_balance'] ?? 'Rp 0' }}
                    </p>
                    <p id="preview-accounts-count" class="mt-1 text-xs text-ink-muted">
                        Across {{ count($accounts) }} connected Bank SONIC-ZK {{ count($accounts) === 1 ? 'account' : 'accounts' }}.
                    </p>
                </div>

                <div class="border-t border-hairline pt-3 flex items-center justify-between gap-2 font-mono text-[10px] uppercase">
                    <span class="text-ink-muted">LAST REMOTE SIGNAL</span>
                    <span id="preview-device-command" class="bg-lavender px-2 py-0.5 text-plum">
                        {{ $device['last_command'] ?? 'paired' }}
                    </span>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-2.5">
                <p class="sonic-label text-ink-muted">BANK ACCOUNTS &amp; VAULTS</p>
                <div id="preview-accounts-list" class="grid gap-2.5 sm:grid-cols-2">
                    @foreach ($accounts as $account)
                        <div class="border border-hairline bg-paper p-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-semibold text-ink">{{ $account['account_name'] }}</span>
                                @if ($account['is_primary'] ?? false)
                                    <span class="bg-lavender px-1.5 py-0.5 font-mono text-[9px] text-plum uppercase">Primary</span>
                                @endif
                            </div>
                            <p class="mt-1 font-mono text-[11px] text-ink-muted">{{ $account['formatted_number'] }}</p>
                            <p class="mt-2 font-mono text-sm font-semibold text-ink sonic-tabular">{{ $account['formatted_balance'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Live Synced ATM Screen Mirror + Transfers/Ledger Feed --}}
        <div class="grid gap-5 lg:grid-cols-12">
            <div class="lg:col-span-6 border border-hairline bg-paper p-4 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <span id="preview-atm-title" class="sonic-label text-plum">{{ $atm['title'] ?? 'MENU UTAMA ATM BANK SONIC-ZK' }}</span>
                    <span id="preview-nullifier" class="font-mono text-[10px] text-ink-muted">{{ $snapshot['latest_nullifier'] ?? '7B4C…92E1' }}</span>
                </div>
                <p id="preview-atm-prompt" class="border border-hairline bg-alabaster px-3.5 py-2.5 text-xs font-medium text-ink">
                    {{ $atm['prompt'] ?? 'Silakan pilih layanan perbankan dengan tombol KIRI, TENGAH, atau KANAN.' }}
                </p>
                <div class="grid grid-cols-3 gap-2 text-center">
                    @foreach (['left' => 'KIRI', 'center' => 'TENGAH', 'right' => 'KANAN'] as $zoneKey => $zoneDir)
                        @php $isRailActive = $activeDirection === $zoneKey; @endphp
                        <button
                            type="button"
                            data-preview-zone="{{ $zoneKey }}"
                            data-preview-atm-btn="{{ $zoneKey }}"
                            @disabled($atmScreen === 'withdraw_processing')
                            class="border p-2.5 text-center transition-colors disabled:opacity-50 {{ $isRailActive ? 'border-plum bg-lavender text-plum' : 'border-hairline bg-alabaster text-ink-muted hover:border-plum hover:text-plum' }}"
                        >
                            <span class="block font-mono text-[9px] uppercase" data-preview-atm-hint="{{ $zoneKey }}">{{ $atmButtons[$zoneKey]['hint'] }}</span>
                            <span class="mt-0.5 block font-mono text-[10px] font-semibold uppercase">{{ $zoneDir }}</span>
                            <span class="mt-0.5 block font-mono text-[10px] truncate" data-preview-atm-label="{{ $zoneKey }}">{{ $atmButtons[$zoneKey]['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-6 border border-hairline bg-paper p-4 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="sonic-label text-ink-muted">RECENT BANK &amp; ATM ACTIVITY</span>
                    <span class="font-mono text-[10px] text-ink-muted uppercase">
                        {{ count($pendingTransfers) }} pending · {{ $recentLedger !== [] ? count($recentLedger) : count($recentTransfers) }} settled
                    </span>
                </div>
                <div id="preview-transfers-list" class="divide-y divide-hairline">
                    @if ($recentLedger !== [])
                        @foreach (array_slice($recentLedger, 0, 5) as $entry)
                            <div class="py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
                                <div>
                                    <p class="font-medium text-ink">
                                        {{ $entry['counterparty_name'] ?? 'Entry' }}
                                        <span class="font-mono text-[10px] text-ink-muted">· {{ $entry['category_label'] ?? '' }}</span>
                                    </p>
                                    <p class="font-mono text-[10px] text-ink-muted">
                                        {{ $entry['occurred_at_human'] ?? '' }} · {{ $entry['reference_code'] ?? '' }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-mono text-xs font-semibold sonic-tabular {{ ($entry['direction'] ?? 'debit') === 'credit' ? 'text-plum' : 'text-terracotta' }}">
                                        {{ $entry['formatted_signed_amount'] ?? '' }}
                                    </p>
                                    <span class="font-mono text-[10px] text-ink-muted">
                                        Bal {{ $entry['balance_after_formatted'] ?? '' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        @forelse ($combinedTransfers as $tx)
                            @php $isPending = ($tx['status'] ?? '') === 'pending_authorization'; @endphp
                            <div class="py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
                                <div>
                                    <p class="font-medium text-ink">
                                        {{ $tx['recipient_name'] ?? 'Recipient' }}
                                        <span class="font-mono text-[10px] text-ink-muted">· {{ $tx['recipient_bank_code'] ?? 'SONIC' }}</span>
                                    </p>
                                    <p class="font-mono text-[10px] text-ink-muted">
                                        {{ $tx['reference_code'] ?? '' }}
                                        @if (!empty($tx['nullifier']))
                                            · ZKP {{ $tx['nullifier'] }}
                                        @endif
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-mono text-xs font-semibold text-ink sonic-tabular">{{ $tx['formatted_amount'] ?? '' }}</p>
                                    <span class="inline-block font-mono text-[9px] uppercase px-1.5 py-0.5 {{ $isPending ? 'bg-obsidian text-plum-soft' : 'bg-lavender text-plum' }}">
                                        {{ $isPending ? 'Pending PIN' : 'Settled' }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <p class="py-3 text-xs text-ink-muted">
                                No recent transfers on this account yet. Stage a transfer or withdraw via ATM!
                            </p>
                        @endforelse
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Mode 02: Auto-Authenticated Embedded Live Website Frame --}}
    <div data-bank-preview-panel="iframe" class="hidden space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2 border border-hairline bg-paper px-3.5 py-2 font-mono text-[10px] uppercase">
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="text-ink-muted mr-1">PAGE:</span>
                @foreach ([
                    ['target' => 'dashboard', 'label' => 'Dashboard'],
                    ['target' => 'transfers', 'label' => 'Transfer'],
                    ['target' => 'accounts', 'label' => 'Accounts'],
                    ['target' => 'transactions', 'label' => 'Ledger'],
                    ['target' => 'remote', 'label' => 'Remote Hub'],
                ] as $nav)
                    <button
                        type="button"
                        data-bank-iframe-target="{{ $nav['target'] }}"
                        class="border border-hairline bg-alabaster px-2.5 py-1 text-ink transition-colors hover:border-plum hover:text-plum"
                    >
                        {{ $nav['label'] }}
                    </button>
                @endforeach
            </div>
            <span id="bank-iframe-status" class="text-plum">Click to auto-authenticate embedded Bank SONIC-ZK...</span>
        </div>

        <div class="border border-hairline bg-paper">
            <iframe
                id="bank-live-iframe"
                title="Bank SONIC-ZK Embedded Live Website"
                class="h-[620px] w-full bg-alabaster"
                src="about:blank"
            ></iframe>
        </div>
    </div>
</section>
