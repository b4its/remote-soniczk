<x-layouts.app title="SONIC-ZK · Accessibility & Security" surface="alabaster">
    <header class="border-b border-hairline bg-alabaster px-6 py-4 sm:px-8">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-4">
            <a href="{{ route('app.ready') }}" class="inline-flex items-center gap-2.5 text-ink">
                <x-soniczk.brand-mark />
                <span class="font-mono text-xs font-semibold tracking-[0.14em] uppercase">SONIC-ZK</span>
            </a>

            <span class="sonic-label text-ink-muted">PREFERENCES</span>
        </div>
    </header>

    <main id="main-content" class="flex-1 flex items-center">
        <form
            method="POST"
            action="{{ route('app.preferences.update') }}"
            class="mx-auto w-full max-w-5xl px-6 py-8 sm:px-8 sm:py-12"
        >
            @csrf
            <input type="hidden" id="auth_method_input" name="auth_method" value="{{ $state['auth_method'] }}">
            <input type="hidden" id="spatial_direction_input" name="spatial_direction" value="{{ $state['spatial_direction'] }}">
            <input type="hidden" id="ble_fallback_input" name="ble_fallback" value="{{ $state['ble_fallback'] ? '1' : '0' }}">

            @if (session('status'))
                <div role="status" class="mb-6 border border-lavender-border bg-lavender px-4 py-2.5 font-mono text-xs text-plum">
                    ✓ {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-10 lg:grid-cols-12 lg:items-start lg:gap-14">
                <div class="lg:col-span-5">
                    <h1 class="text-3xl font-semibold leading-tight tracking-tight text-ink sm:text-4xl">
                        Accessibility<br>&amp; Security
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-ink-muted">
                        Set up how you confirm and hear transactions.
                    </p>

                    {{-- BLE fallback row (desktop left column, mobile flows cleanly via order) --}}
                    <div class="mt-8 hidden items-center justify-between border-t border-b border-hairline py-4 lg:flex">
                        <div>
                            <p class="text-sm font-semibold text-ink">BLE fallback</p>
                            <p class="mt-0.5 text-xs text-ink-muted">Use Bluetooth if NFC is unavailable.</p>
                        </div>
                        <button
                            type="button"
                            data-ble-toggle
                            aria-pressed="{{ $state['ble_fallback'] ? 'true' : 'false' }}"
                            class="inline-flex items-center gap-2 {{ $state['ble_fallback'] ? 'bg-plum' : 'bg-ink-muted' }} px-2.5 py-1.5 font-mono text-[11px] text-paper transition-colors"
                        >
                            <span data-ble-label>{{ $state['ble_fallback'] ? 'ON' : 'OFF' }}</span>
                            <span class="h-3.5 w-3.5 bg-paper"></span>
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-7 flex flex-col gap-7">
                    <div>
                        <p class="sonic-label mb-3 text-ink-muted">AUTHENTICATION</p>
                        <div class="divide-y divide-hairline border-t border-b border-hairline" role="radiogroup" aria-label="Authentication method">
                            @foreach ([
                                ['id' => 'fingerprint', 'label' => 'Phone Fingerprint'],
                                ['id' => 'gesture', 'label' => 'Secret Gesture Pattern'],
                                ['id' => 'clicker', 'label' => 'Pocket Clicker Sequence'],
                            ] as $option)
                                @php $active = $state['auth_method'] === $option['id']; @endphp
                                <button
                                    type="button"
                                    role="radio"
                                    aria-checked="{{ $active ? 'true' : 'false' }}"
                                    data-auth-choice="{{ $option['id'] }}"
                                    class="flex w-full items-center justify-between py-3.5 text-left text-sm transition-colors hover:bg-sand-soft/60"
                                >
                                    <span class="inline-flex items-center gap-3">
                                        <span data-auth-box class="flex h-4 w-4 items-center justify-center border {{ $active ? 'border-plum' : 'border-hairline' }} bg-paper">
                                            <span data-auth-dot class="h-2 w-2 bg-plum {{ $active ? '' : 'hidden' }}"></span>
                                        </span>
                                        <span class="font-medium text-ink">{{ $option['label'] }}</span>
                                    </span>
                                    <span data-auth-check class="text-plum {{ $active ? '' : 'hidden' }}" aria-hidden="true">✓</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <p class="sonic-label mb-3 text-ink-muted">SPATIAL AUDIO DIRECTION</p>
                        <div class="grid grid-cols-3 border border-hairline bg-sand" role="group" aria-label="Spatial audio direction">
                            @foreach ([
                                ['id' => 'left', 'label' => 'Left'],
                                ['id' => 'center', 'label' => 'Center'],
                                ['id' => 'right', 'label' => 'Right'],
                            ] as $dir)
                                @php $active = $state['spatial_direction'] === $dir['id']; @endphp
                                <button
                                    type="button"
                                    data-dir-choice="{{ $dir['id'] }}"
                                    aria-pressed="{{ $active ? 'true' : 'false' }}"
                                    class="py-3 text-sm font-medium transition-colors {{ $active ? 'bg-plum text-paper' : 'text-ink-muted hover:text-ink' }}"
                                >
                                    {{ $dir['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Mobile BLE fallback toggle --}}
                    <div class="flex items-center justify-between border-t border-b border-hairline py-4 lg:hidden">
                        <div>
                            <p class="text-sm font-semibold text-ink">BLE fallback</p>
                            <p class="mt-0.5 text-xs text-ink-muted">Use Bluetooth if NFC is unavailable.</p>
                        </div>
                        <button
                            type="button"
                            data-ble-toggle
                            aria-pressed="{{ $state['ble_fallback'] ? 'true' : 'false' }}"
                            class="inline-flex items-center gap-2 {{ $state['ble_fallback'] ? 'bg-plum' : 'bg-ink-muted' }} px-2.5 py-1.5 font-mono text-[11px] text-paper transition-colors"
                        >
                            <span data-ble-label>{{ $state['ble_fallback'] ? 'ON' : 'OFF' }}</span>
                            <span class="h-3.5 w-3.5 bg-paper"></span>
                        </button>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <button
                            type="submit"
                            class="flex w-full items-center justify-between bg-plum px-5 py-3.5 text-sm font-medium text-paper transition-colors hover:bg-plum-hover"
                        >
                            <span>Save Preferences</span>
                            <span aria-hidden="true">✓</span>
                        </button>
                        <a
                            href="{{ route('app.ready') }}"
                            class="inline-flex items-center justify-center border border-hairline bg-paper px-5 py-3.5 font-mono text-xs uppercase text-ink-muted transition-colors hover:text-ink"
                        >
                            Back
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </main>

    <x-soniczk.flow-dock surface="alabaster" active="app.preferences" />
</x-layouts.app>
