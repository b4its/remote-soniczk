<x-layouts.app title="SONIC-ZK Terminal · Cash Dispense" surface="lavender">
    <header class="border-b border-lavender-border bg-lavender px-6 py-4 text-ink sm:px-10">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4">
            <a href="{{ route('terminal.idle') }}" class="inline-flex items-center gap-3 font-mono text-xs tracking-[0.12em] uppercase">
                <x-soniczk.brand-mark />
                <span>{{ $state['terminal_code'] }} • SONIC-ZK</span>
            </a>
            <span class="font-mono text-[11px] tracking-[0.08em] text-ink-muted uppercase">CASH DISPENSE</span>
        </div>
    </header>

    <main id="main-content" class="flex-1 flex items-center">
        <div class="mx-auto w-full max-w-6xl px-6 py-10 sm:px-10 sm:py-16">
            <div>
                <p class="font-mono text-[11px] tracking-[0.08em] text-plum uppercase">✓ SCREEN C / AUTHORIZED</p>
                <h1 class="mt-3 text-4xl font-semibold leading-[1.08] tracking-tight text-ink sm:text-5xl lg:text-[3.25rem]">
                    Verified. Take your<br>cash below.
                </h1>

                <div class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-b border-lavender-border py-3.5 font-mono text-xs tracking-[0.08em] text-ink-muted uppercase">
                    <span>NULLIFIER LOG / <strong class="text-ink">{{ $state['nullifier'] }}</strong></span>
                    <span class="font-medium text-plum">ZKP VERIFIED</span>
                </div>

                <div class="mt-10">
                    <p class="font-mono text-[11px] tracking-[0.08em] text-ink-muted uppercase">↓ COLLECT CASH</p>
                    <a
                        href="{{ route('terminal.idle') }}"
                        class="mt-3 block bg-plum p-4 transition-colors hover:bg-plum-hover sm:p-5"
                        aria-label="Collect cash and return terminal to idle screen"
                    >
                        <div class="h-3.5 w-full bg-obsidian"></div>
                    </a>
                    <div class="mt-3 flex items-center justify-between font-mono text-[11px] tracking-[0.08em] text-ink-muted uppercase">
                        <span>CASH SLOT</span>
                        <span>COLLECTION READY</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <x-soniczk.flow-dock surface="lavender" active="terminal.dispense" />
</x-layouts.app>
