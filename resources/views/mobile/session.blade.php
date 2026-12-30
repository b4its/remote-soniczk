<x-layouts.app
    title="SONIC-ZK · Active Private Session"
    surface="obsidian"
    :eyewear-volume="$state['eyewear_volume']"
    :clicker-enabled="$state['clicker_enabled']"
    :clicker-volume="$state['clicker_volume']"
>
    <header class="border-b border-obsidian-border bg-obsidian px-6 py-4 sm:px-8">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-4">
            <a href="{{ route('app.ready') }}" class="inline-flex items-center gap-2.5 text-paper">
                <x-soniczk.brand-mark tone="light" />
                <span class="font-mono text-xs font-semibold tracking-[0.14em] uppercase">SONIC-ZK REMOTE</span>
            </a>

            <span class="sonic-label text-paper/70">PRIVATE SESSION</span>
        </div>
    </header>

    <main id="main-content" class="flex-1 flex items-center">
        <div class="mx-auto w-full max-w-5xl px-6 py-8 sm:px-8 sm:py-12">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start lg:gap-14">
                <div class="lg:col-span-6">
                    <div class="inline-flex items-center gap-2 font-mono text-xs tracking-[0.08em] text-plum-soft uppercase">
                        <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                            <rect x="3.5" y="7" width="9" height="6.5" rx="1" />
                            <path d="M5.5 7V5a2.5 2.5 0 015 0v2" />
                        </svg>
                        <span id="session-timer-display">00:42 • ENCRYPTED</span>
                    </div>

                    <h1 class="mt-4 text-3xl font-semibold leading-tight tracking-tight text-paper sm:text-4xl">
                        Private Audio Active • Screen Hidden
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-paper/70">
                        Use the Kiri, Tengah, and Kanan remote buttons to choose an amount cue and confirm your transaction privately.
                    </p>

                    {{-- Zone selection form (maps spatial audio cue to ZKP handshake / Bank Transfer) --}}
                    <form method="POST" action="{{ route('app.session.select') }}" class="mt-7">
                        @csrf
                        <input type="hidden" id="session_zone_input" name="zone" value="{{ $state['selected_zone'] }}">

                        <p class="sonic-label text-paper/55">SPATIAL REMOTE SELECTION (KIRI · TENGAH · KANAN)</p>
                        <div class="mt-2.5 grid grid-cols-3 gap-2">
                            @foreach ([
                                ['zone' => 'left', 'dir' => 'Kiri · Left', 'amount' => 'Rp 100.000'],
                                ['zone' => 'center', 'dir' => 'Tengah · Center', 'amount' => 'Rp 300.000'],
                                ['zone' => 'right', 'dir' => 'Kanan · Right', 'amount' => 'Rp 500.000'],
                            ] as $item)
                                @php $active = $state['selected_zone'] === $item['zone']; @endphp
                                <button
                                    type="button"
                                    data-session-zone="{{ $item['zone'] }}"
                                    class="border px-3 py-3 text-left transition-colors {{ $active ? 'border-plum-soft bg-plum' : 'border-obsidian-border bg-obsidian-panel hover:border-plum-soft/60' }}"
                                >
                                    <span class="block font-mono text-[10px] text-paper/65 uppercase">{{ $item['dir'] }}</span>
                                    <span class="mt-0.5 block text-xs font-medium text-paper sm:text-sm">{{ $item['amount'] }}</span>
                                </button>
                            @endforeach
                        </div>

                        <div class="mt-6 flex flex-col gap-2.5">
                            <button
                                type="submit"
                                class="flex w-full items-center justify-between border border-plum-soft/50 bg-plum px-5 py-3.5 text-sm font-medium text-paper transition-colors hover:bg-plum-hover"
                            >
                                <span>Pinch / Confirm Selection</span>
                                <span aria-hidden="true">→</span>
                            </button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('app.session.cancel') }}" class="mt-2.5">
                        @csrf
                        <button
                            type="submit"
                            class="flex w-full items-center justify-between bg-terracotta px-5 py-3.5 text-sm font-medium text-paper transition-colors hover:bg-terracotta-hover"
                        >
                            <span>Cancel Transaction</span>
                            <span aria-hidden="true">✕</span>
                        </button>
                    </form>
                </div>

                {{-- Acoustic Waveform & Remote Deck --}}
                <div class="lg:col-span-6 space-y-4">
                    <div class="border-t border-b border-obsidian-border py-8 sm:py-10">
                        <div id="session-waveform" class="flex h-24 items-center justify-between gap-1 sm:h-28" aria-hidden="true">
                            @foreach ([18, 28, 14, 38, 22, 48, 30, 56, 40, 68, 34, 72, 44, 62, 78, 52, 74, 46, 66, 36, 54, 42, 60, 32, 46, 24, 34, 18, 26, 14] as $height)
                                <span class="sonic-wave-bar w-[2px] sm:w-[3px] rounded-full bg-plum-soft/85" style="height: {{ $height }}%"></span>
                            @endforeach
                        </div>
                        <div class="mt-5 flex items-center justify-between font-mono text-[11px] tracking-[0.1em] text-paper/65 uppercase">
                            <span>AUDIO SIGNAL</span>
                            <span class="text-plum-soft">EYEWEAR VOL {{ $state['eyewear_volume'] }}%</span>
                            <span>LIVE</span>
                        </div>
                    </div>

                    @if ($state['clicker_enabled'])
                        <div class="border border-obsidian-border bg-obsidian-panel p-4">
                            <div class="flex items-center justify-between font-mono text-[10px] tracking-[0.08em] text-paper/70 uppercase">
                                <span>POCKET CLICKER · 3-DOT BACKUP</span>
                                <span class="text-plum-soft">CUE VOL {{ $state['clicker_volume'] }}%</span>
                            </div>
                            <div class="mt-3 grid grid-cols-3 gap-2">
                                @foreach ([
                                    ['zone' => 'left', 'dots' => '•', 'label' => 'Kiri / Left'],
                                    ['zone' => 'center', 'dots' => '••', 'label' => 'Tengah / Center'],
                                    ['zone' => 'right', 'dots' => '•••', 'label' => 'Kanan / Right'],
                                ] as $dot)
                                    @php $active = $state['selected_zone'] === $dot['zone']; @endphp
                                    <button
                                        type="button"
                                        data-clicker-zone="{{ $dot['zone'] }}"
                                        class="border px-3 py-2 font-mono text-xs transition-colors {{ $active ? 'border-plum-soft bg-plum text-paper' : 'border-obsidian-border bg-obsidian-panel text-paper/80 hover:border-plum-soft/60' }}"
                                    >
                                        <span class="block tracking-[0.15em]">{{ $dot['dots'] }}</span>
                                        <span class="mt-0.5 block text-[10px] opacity-75 uppercase">{{ $dot['label'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="flex items-center justify-between border border-obsidian-border bg-obsidian-panel px-4 py-3 font-mono text-[10px] tracking-[0.08em] text-paper/60 uppercase">
                            <span>POCKET CLICKER · STANDBY</span>
                            <a href="{{ route('app.preferences') }}" class="text-plum-soft underline underline-offset-4 hover:text-paper">
                                Enable in Preferences
                            </a>
                        </div>
                    @endif

                    @if ($state['bank_linked'])
                        <x-soniczk.remote-deck :state="$state" :bank-public-url="$bankPublicUrl" />
                    @endif
                </div>
            </div>
        </div>
    </main>

    <x-soniczk.flow-dock surface="obsidian" active="app.session" />
</x-layouts.app>
