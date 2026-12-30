@props([
    'remoteCode' => '',
    'bankPublicUrl' => 'http://localhost:16925',
    'variant' => 'light',
    'activeCustomerCode' => null,
])

@php
    $accounts = \App\Support\BankSonicBridge::QUICK_TEST_ACCOUNTS;
    $isDark = $variant === 'dark';
@endphp

@if ($isDark)
    <div class="border-t border-obsidian-border pt-3 flex flex-wrap items-center justify-between gap-2">
        <span class="font-mono text-[10px] tracking-[0.08em] text-paper/55 uppercase">
            QUICK SWITCH (TEST · PIN 123456)
        </span>
        <div class="flex flex-wrap gap-1.5">
            @foreach ($accounts as $account)
                @php $isCurrent = $activeCustomerCode === $account['customer_code']; @endphp
                <form method="POST" action="{{ route('remote.quick-login') }}">
                    @csrf
                    <input type="hidden" name="account" value="{{ $account['key'] }}">
                    <input type="hidden" name="remote_code" value="{{ $remoteCode }}">
                    <button
                        type="submit"
                        class="border px-2.5 py-1 font-mono text-[10px] uppercase transition-colors {{ $isCurrent ? 'border-plum-soft bg-plum text-paper' : 'border-obsidian-border bg-obsidian-panel text-paper/75 hover:border-plum-soft hover:text-paper' }}"
                    >
                        {{ strtok($account['name'], ' ') }} · {{ $account['customer_code'] }}
                    </button>
                </form>
            @endforeach
        </div>
    </div>
@else
    <div class="border-t border-hairline pt-4 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="sonic-label text-ink-muted">QUICK TEST ACCOUNTS (PIN: 123456)</span>
            <a
                href="{{ $bankPublicUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="font-mono text-[11px] text-plum uppercase hover:underline underline-offset-4"
            >
                Open Bank SONIC-ZK ↗
            </a>
        </div>

        <div class="grid gap-2 sm:grid-cols-3">
            @foreach ($accounts as $account)
                <form method="POST" action="{{ route('remote.quick-login') }}">
                    @csrf
                    <input type="hidden" name="account" value="{{ $account['key'] }}">
                    <input type="hidden" name="remote_code" value="{{ $remoteCode }}">
                    <button
                        type="submit"
                        class="flex w-full flex-col justify-between border border-hairline bg-paper p-3 text-left transition-colors hover:border-plum hover:bg-lavender/50"
                    >
                        <span class="font-mono text-[10px] text-plum uppercase">{{ $account['customer_code'] }}</span>
                        <span class="mt-0.5 text-xs font-semibold text-ink">{{ $account['name'] }}</span>
                        <span class="mt-1 font-mono text-[10px] text-ink-muted">Quick Login →</span>
                    </button>
                </form>
            @endforeach
        </div>
    </div>
@endif
