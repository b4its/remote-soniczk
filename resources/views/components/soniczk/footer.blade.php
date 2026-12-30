@props([
    'meta',
])

<footer class="bg-obsidian py-10 text-paper">
    <div class="mx-auto flex max-w-7xl flex-col justify-between gap-6 px-4 sm:px-6 lg:flex-row lg:items-center lg:px-8">
        <div>
            <div class="inline-flex items-center gap-2.5">
                <x-soniczk.brand-mark tone="light" />
                <span class="font-mono text-xs font-semibold tracking-[0.14em] uppercase">{{ $meta['brand'] }}</span>
            </div>
            <p class="mt-2 max-w-xl text-xs leading-relaxed text-paper/70">
                {{ $meta['competition'] }} — {{ $meta['theme'] }} (Subtema: {{ $meta['subtheme'] }}).
            </p>
        </div>

        <div class="flex flex-col items-start gap-2 text-xs text-paper/70 lg:items-end">
            <span class="font-mono text-[10px] tracking-[0.08em] text-plum-soft uppercase">
                STATUS: USULAN KONSEPTUAL · BELUM TERUJI KLINIS MAUPUN PERBANKAN
            </span>
            <a href="#main-content" class="font-mono text-[11px] text-paper underline underline-offset-4 hover:text-plum-soft">
                Kembali ke Atas ↑
            </a>
        </div>
    </div>
</footer>
