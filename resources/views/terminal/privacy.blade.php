<x-layouts.app title="SONIC-ZK Terminal · Privacy Mode" surface="obsidian">
    <header class="border-b border-obsidian-border bg-obsidian px-6 py-4 text-paper sm:px-10">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4">
            <a href="{{ route('terminal.idle') }}" class="inline-flex items-center gap-3 font-mono text-xs tracking-[0.12em] uppercase">
                <x-soniczk.brand-mark tone="light" />
                <span>{{ $state['terminal_code'] }} • SONIC-ZK</span>
            </a>
            <span class="font-mono text-[11px] tracking-[0.08em] text-paper/70 uppercase">PRIVACY MODE</span>
        </div>
    </header>

    <main id="main-content" class="flex-1 flex items-center">
        <div class="mx-auto w-full max-w-6xl px-6 py-10 sm:px-10 sm:py-16">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center lg:gap-16">
                <div class="lg:col-span-5">
                    <div class="border border-obsidian-border bg-obsidian-panel p-6 sm:p-8">
                        <p class="font-mono text-[11px] tracking-[0.08em] text-paper/60 uppercase">PRIVATE SESSION</p>
                        <div class="my-10 flex items-center justify-center sm:my-14">
                            <x-soniczk.lock-graphic />
                        </div>
                        <div class="h-px bg-obsidian-border"></div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <p class="font-mono text-[11px] tracking-[0.08em] text-plum-soft uppercase">SCREEN B / PRIVACY</p>
                    <h1 class="mt-3 text-4xl font-semibold leading-[1.08] tracking-tight text-paper sm:text-5xl lg:text-[3.25rem]">
                        Continue on<br>your device.
                    </h1>

                    <div class="mt-6 border-t border-obsidian-border pt-5">
                        <p class="font-mono text-[11px] tracking-[0.08em] text-paper/85 uppercase">
                            SESSION LOCKED — INPUT ROUTED TO USER DEVICE
                        </p>
                        <p class="mt-2.5 max-w-md text-sm leading-relaxed text-paper/65">
                            This terminal won't show your inputs or transaction details.
                        </p>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a
                            href="{{ route('terminal.dispense') }}"
                            class="inline-flex items-center gap-2 border border-obsidian-border bg-obsidian-panel px-4 py-2.5 font-mono text-[11px] tracking-[0.08em] text-paper uppercase transition-colors hover:border-plum-soft"
                        >
                            <span>Complete ZKP &amp; Dispense</span>
                            <span aria-hidden="true">→</span>
                        </a>
                        <a
                            href="{{ route('terminal.idle') }}"
                            class="inline-flex items-center gap-2 px-3 py-2.5 font-mono text-[11px] tracking-[0.08em] text-paper/60 uppercase transition-colors hover:text-paper"
                        >
                            Reset
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="border-t border-obsidian-border bg-obsidian px-6 py-4 sm:px-10">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 font-mono text-[11px] tracking-[0.08em] text-paper/65 uppercase">
            <span>TERMINAL INPUT DISABLED</span>
            <span>PRIVATE AUDIO ACTIVE</span>
        </div>
    </div>

    <x-soniczk.flow-dock surface="obsidian" active="terminal.privacy" />
</x-layouts.app>
