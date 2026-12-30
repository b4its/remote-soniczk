@props([
    'tone' => 'dark',
])

@php
    $barClass = $tone === 'light' ? 'bg-paper' : 'bg-plum';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-[2px] h-4', 'aria-hidden' => 'true']) }}>
    <span class="w-[1.5px] h-1.5 rounded-full {{ $barClass }}"></span>
    <span class="w-[1.5px] h-3 rounded-full {{ $barClass }}"></span>
    <span class="w-[1.5px] h-4 rounded-full {{ $barClass }}"></span>
    <span class="w-[1.5px] h-2.5 rounded-full {{ $barClass }}"></span>
    <span class="w-[1.5px] h-1.5 rounded-full {{ $barClass }}"></span>
</span>
