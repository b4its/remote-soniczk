<x-layouts.app title="SONIC-ZK Terminal · Idle" surface="alabaster">
    <header class="bg-plum px-6 py-4 text-paper sm:px-10">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4">
            <a href="{{ route('terminal.idle') }}" class="inline-flex items-center gap-3 font-mono text-xs tracking-[0.12em] uppercase">
                <x-soniczk.brand-mark tone="light" />
                <span>{{ $state['terminal_code'] }} • SONIC-ZK ENABLED</span>
            </a>
            <span class="font-mono text-[11px] tracking-[0.08em] text-paper/80 uppercase">CONTACTLESS ACCESS</span>
        </div>
    </header>

    <main id="main-content" class="flex-1 flex items-center">
        <div class="mx-auto w-full max-w-6xl px-6 py-10 sm:px-10 sm:py-16">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center lg:gap-16">
                <div class="lg:col-span-7">
                    <p class="sonic-label text-plum">SCREEN A / READY</p>
                    <h1 class="mt-3 text-4xl font-semibold leading-[1.08] tracking-tight text-ink sm:text-5xl lg:text-[3.25rem]">
                        Tap Smartphone<br>to Begin
                    </h1>
                    <p class="mt-4 max-w-lg text-sm leading-relaxed text-ink-muted sm:text-base">
                        Hold your phone near the NFC pad. Continue using the private audio instructions on your device.
                    </p>

                    <div class="mt-8 border-t border-hairline pt-4">
                        <a
                            href="{{ route('terminal.privacy') }}"
                            class="inline-flex items-center gap-2 font-mono text-xs tracking-[0.08em] text-ink uppercase transition-colors hover:text-plum"
                        >
                            <span>→ TAP AT THE NFC PAD</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <a
                        href="{{ route('terminal.privacy') }}"
                        class="group flex flex-col justify-between bg-sand p-6 transition-colors hover:bg-sand/85 sm:p-8"
                        aria-label="Simulate smartphone tap on terminal NFC pad"
                    >
                        <div class="flex items-center justify-between font-mono text-[11px] tracking-[0.08em] text-ink-muted uppercase">
                            <span>NFC PAD</span>
                            <span>01</span>
                        </div>

                        <div class="my-10 flex items-center justify-center sm:my-14">
                            <x-soniczk.nfc-pad-graphic size="lg" class="transition-transform group-hover:scale-105" />
                        </div>

                        <p class="font-mono text-[11px] tracking-[0.08em] text-ink-muted uppercase">READY TO DETECT</p>
                    </a>
                </div>
            </div>
        </div>
    </main>

    <div class="border-t border-hairline bg-alabaster px-6 py-4 sm:px-10">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 text-xs">
            <div>
                <span class="sonic-label text-ink-muted">NFC READER</span>
                <strong class="ml-2 font-semibold text-ink">Ready</strong>
            </div>
            <div>
                <span class="sonic-label text-ink-muted">AUDIO HANDOFF</span>
                <strong class="ml-2 font-semibold text-ink">Available</strong>
            </div>
            <div>
                <span class="sonic-label text-ink-muted">CASH DISPENSER</span>
                <strong class="ml-2 font-semibold text-ink">Ready</strong>
            </div>
        </div>
    </div>

    <x-soniczk.flow-dock surface="alabaster" active="terminal.idle" />
</x-layouts.app>
