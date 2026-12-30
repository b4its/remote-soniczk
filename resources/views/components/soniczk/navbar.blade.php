@props([
    'meta',
])

<header class="sticky top-0 z-40 border-b border-hairline bg-alabaster/95 backdrop-blur-sm">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-ink focus-visible:outline-plum">
            <x-soniczk.brand-mark />
            <span class="font-mono text-xs font-semibold tracking-[0.14em] uppercase">{{ $meta['brand'] }}</span>
            <span class="hidden border-l border-hairline pl-2.5 font-mono text-[10px] tracking-[0.08em] text-ink-muted uppercase sm:inline-block">
                WISE Essay · Technology
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden items-center gap-6 lg:flex">
            <a href="#purwarupa" class="text-xs font-medium text-ink-muted transition-colors hover:text-ink">Purwarupa UI</a>
            <a href="#latar-belakang" class="text-xs font-medium text-ink-muted transition-colors hover:text-ink">Latar Belakang</a>
            <a href="#arsitektur" class="text-xs font-medium text-ink-muted transition-colors hover:text-ink">Arsitektur</a>
            <a href="#mekanisme" class="text-xs font-medium text-ink-muted transition-colors hover:text-ink">Mekanisme</a>
            <a href="#perbandingan-ancaman" class="text-xs font-medium text-ink-muted transition-colors hover:text-ink">Perbandingan &amp; Ancaman</a>
            <a href="#validasi-referensi" class="text-xs font-medium text-ink-muted transition-colors hover:text-ink">Validasi &amp; Referensi</a>
        </nav>

        <div class="flex items-center gap-2">
            <a
                href="#purwarupa"
                class="inline-flex items-center gap-2 bg-plum px-3.5 py-2 text-xs font-medium text-paper transition-colors hover:bg-plum-hover"
            >
                <span>Simulasi Interaktif</span>
                <span aria-hidden="true" class="font-mono text-[10px]">→</span>
            </a>

            <button
                type="button"
                id="mobile-menu-toggle"
                aria-expanded="false"
                aria-controls="mobile-nav-drawer"
                class="inline-flex h-9 w-9 items-center justify-center border border-hairline bg-paper text-ink transition-colors hover:bg-sand lg:hidden"
                aria-label="Buka menu navigasi"
            >
                <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path d="M2.5 4.5h11M2.5 8h11M2.5 11.5h11" stroke-linecap="square" />
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-nav-drawer" class="hidden border-t border-hairline bg-paper px-4 py-4 lg:hidden">
        <nav aria-label="Navigasi seluler" class="grid grid-cols-2 gap-2.5 text-xs">
            <a href="#purwarupa" class="border border-hairline bg-alabaster px-3 py-2 font-medium text-ink hover:bg-sand">Purwarupa UI</a>
            <a href="#latar-belakang" class="border border-hairline bg-alabaster px-3 py-2 font-medium text-ink hover:bg-sand">Latar Belakang</a>
            <a href="#arsitektur" class="border border-hairline bg-alabaster px-3 py-2 font-medium text-ink hover:bg-sand">Arsitektur</a>
            <a href="#mekanisme" class="border border-hairline bg-alabaster px-3 py-2 font-medium text-ink hover:bg-sand">Mekanisme</a>
            <a href="#perbandingan-ancaman" class="border border-hairline bg-alabaster px-3 py-2 font-medium text-ink hover:bg-sand">Perbandingan</a>
            <a href="#validasi-referensi" class="border border-hairline bg-alabaster px-3 py-2 font-medium text-ink hover:bg-sand">Referensi</a>
        </nav>
    </div>
</header>
