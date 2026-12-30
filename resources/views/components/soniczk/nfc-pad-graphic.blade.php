@props([
    'size' => 'md',
])

@php
    $boxClass = $size === 'lg' ? 'h-28 w-36 sm:h-32 sm:w-40' : 'h-24 w-32 sm:h-28 sm:w-36';
    $iconClass = $size === 'lg' ? 'h-12 w-16 sm:h-14 sm:w-20' : 'h-11 w-14 sm:h-12 sm:w-16';
@endphp

<div {{ $attributes->merge(['class' => "relative flex items-center justify-center {$boxClass}"]) }}>
    <span class="absolute top-0 left-0 h-3.5 w-3.5 border-t border-l border-plum"></span>
    <span class="absolute top-0 right-0 h-3.5 w-3.5 border-t border-r border-plum"></span>
    <span class="absolute bottom-0 left-0 h-3.5 w-3.5 border-b border-l border-plum"></span>
    <span class="absolute bottom-0 right-0 h-3.5 w-3.5 border-b border-r border-plum"></span>

    <svg class="{{ $iconClass }} text-plum" viewBox="0 0 56 40" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
        <rect x="11" y="5" width="16" height="30" rx="2" />
        <path d="M32 14.5c2.2 3 2.2 8 0 11M36.5 11.5c3.5 4.8 3.5 12.2 0 17M41 8.5c4.8 6.5 4.8 16.5 0 23" stroke-linecap="round" />
    </svg>
</div>
