@php
    $volumeLevel = match (true) {
        $state['eyewear_volume'] === 0 => 'Muted',
        $state['eyewear_volume'] <= 35 => 'Low',
        $state['eyewear_volume'] <= 75 => 'Adaptive',
        default => 'High',
    };
@endphp

<x-layouts.app
    title="SONIC-ZK · Accessibility & Security"
    surface="alabaster"
    :eyewear-volume="$state['eyewear_volume']"
    :clicker-enabled="$state['clicker_enabled']"
    :clicker-volume="$state['clicker_volume']"
>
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
            class="mx-auto w-full max-w-5xl px-6 py-8 sm:px-8 sm:py-10"
        >
            @csrf
            <input type="hidden" id="auth_method_input" name="auth_method" value="{{ $state['auth_method'] }}">
            <input type="hidden" id="spatial_direction_input" name="spatial_direction" value="{{ $state['spatial_direction'] }}">
            <input type="hidden" id="ble_fallback_input" name="ble_fallback" value="{{ $state['ble_fallback'] ? '1' : '0' }}">
            <input type="hidden" id="clicker_enabled_input" name="clicker_enabled" value="{{ $state['clicker_enabled'] ? '1' : '0' }}">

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

                    {{-- Desktop BLE fallback row --}}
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

                <div class="lg:col-span-7 flex flex-col gap-6">
                    <div>
                        <p class="sonic-label mb-2.5 text-ink-muted">AUTHENTICATION</p>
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
                                    class="flex w-full items-center justify-between py-3 text-left text-sm transition-colors hover:bg-sand-soft/60"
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
                        <p class="sonic-label mb-2.5 text-ink-muted">SPATIAL AUDIO DIRECTION</p>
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
                                    class="py-2.5 text-sm font-medium transition-colors {{ $active ? 'bg-plum text-paper' : 'text-ink-muted hover:text-ink' }}"
                                >
                                    {{ $dir['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Synced Bone-Conduction Eyewear & Pocket Clicker Volume Controls --}}
                    <div class="border-t border-b border-hairline divide-y divide-hairline">
                        <div class="py-4">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <label for="eyewear_volume_slider" class="text-sm font-semibold text-ink">
                                        Bone-Conduction Eyewear Volume
                                    </label>
                                    <p class="mt-0.5 text-xs text-ink-muted">Synced to eyewear audio output (85% battery).</p>
                                </div>
                                <div class="text-right">
                                    <span id="eyewear-volume-value" class="font-mono text-xs font-semibold text-ink">{{ $state['eyewear_volume'] }}%</span>
                                    <span id="eyewear-volume-level" class="ml-1.5 font-mono text-[10px] text-plum uppercase">{{ $volumeLevel }}</span>
                                </div>
                            </div>
                            <div class="mt-3">
                                <input
                                    type="range"
                                    id="eyewear_volume_slider"
                                    name="eyewear_volume"
                                    min="0"
                                    max="100"
                                    value="{{ $state['eyewear_volume'] }}"
                                    class="sonic-range w-full"
                                >
                            </div>
                        </div>

                        <div class="py-4">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-sm font-semibold text-ink">Pocket Clicker Sync</p>
                                    <p class="mt-0.5 text-xs text-ink-muted">Pair 3-dot tactile clicker &amp; cue volume.</p>
                                </div>
                                <button
                                    type="button"
                                    id="clicker-enabled-toggle"
                                    aria-pressed="{{ $state['clicker_enabled'] ? 'true' : 'false' }}"
                                    class="inline-flex items-center gap-2 {{ $state['clicker_enabled'] ? 'bg-plum' : 'bg-ink-muted' }} px-2.5 py-1.5 font-mono text-[11px] text-paper transition-colors"
                                >
                                    <span id="clicker-enabled-label">{{ $state['clicker_enabled'] ? 'ON' : 'OFF' }}</span>
                                    <span class="h-3.5 w-3.5 bg-paper"></span>
                                </button>
                            </div>

                            <div id="clicker-volume-group" class="mt-3.5 {{ $state['clicker_enabled'] ? '' : 'opacity-50' }}">
                                <div class="flex items-center justify-between">
                                    <label for="clicker_volume_slider" class="sonic-label text-ink-muted">
                                        CLICKER CUE VOLUME
                                    </label>
                                    <span id="clicker-volume-value" class="font-mono text-xs font-semibold text-ink">{{ $state['clicker_volume'] }}%</span>
                                </div>
                                <div class="mt-2">
                                    <input
                                        type="range"
                                        id="clicker_volume_slider"
                                        name="clicker_volume"
                                        min="0"
                                        max="100"
                                        value="{{ $state['clicker_volume'] }}"
                                        class="sonic-range w-full"
                                        @disabled(! $state['clicker_enabled'])
                                    >
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Mobile BLE fallback toggle --}}
                    <div class="flex items-center justify-between border-b border-hairline pb-4 lg:hidden">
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
