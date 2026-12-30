@props([
    'surface' => 'alabaster',
    'active' => 'app.ready',
])

@php
    $barBorder = match ($surface) {
        'obsidian' => 'border-obsidian-border bg-obsidian text-paper/70',
        'lavender' => 'border-lavender-border bg-lavender text-ink-muted',
        default => 'border-hairline bg-alabaster text-ink-muted',
    };
    $activeClass = match ($surface) {
        'obsidian' => 'text-paper underline underline-offset-4',
        default => 'text-plum font-semibold underline underline-offset-4',
    };
    $hoverClass = $surface === 'obsidian' ? 'hover:text-paper' : 'hover:text-ink';
@endphp

<footer class="border-t {{ $barBorder }} px-4 py-2.5 sm:px-8">
    <nav aria-label="SONIC-ZK Screen Routes" class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-2 font-mono text-[10px] tracking-[0.08em] uppercase">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
            <span class="opacity-60">Mobile:</span>
            @foreach ([
                ['route' => 'app.ready', 'label' => '01 Ready'],
                ['route' => 'app.preferences', 'label' => '02 Security'],
                ['route' => 'app.session', 'label' => '03 Session'],
                ['route' => 'app.authorization', 'label' => '04 ZKP'],
                ['route' => 'app.receipt', 'label' => '05 Receipt'],
            ] as $item)
                @if (Route::has($item['route']))
                    <a
                        href="{{ route($item['route']) }}"
                        class="{{ $active === $item['route'] ? $activeClass : $hoverClass }} transition-colors"
                    >
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
            <span class="opacity-60">Desktop Terminal:</span>
            @foreach ([
                ['route' => 'terminal.idle', 'label' => 'Screen A'],
                ['route' => 'terminal.privacy', 'label' => 'Screen B'],
                ['route' => 'terminal.dispense', 'label' => 'Screen C'],
            ] as $item)
                @if (Route::has($item['route']))
                    <a
                        href="{{ route($item['route']) }}"
                        class="{{ $active === $item['route'] ? $activeClass : $hoverClass }} transition-colors"
                    >
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        </div>
    </nav>
</footer>
