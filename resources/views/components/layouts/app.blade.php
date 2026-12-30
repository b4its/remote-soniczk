@props([
    'title' => 'SONIC-ZK',
    'description' => 'Screenless Acoustic-AR & Zero-Knowledge Payments',
    'surface' => 'alabaster',
    'eyewearVolume' => 65,
    'clickerEnabled' => true,
    'clickerVolume' => 50,
])

@php
    $bodyClass = match ($surface) {
        'obsidian' => 'bg-obsidian text-paper',
        'lavender' => 'bg-lavender text-ink',
        default => 'bg-alabaster text-ink',
    };
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <title>{{ $title }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="{{ $bodyClass }} min-h-dvh flex flex-col justify-between antialiased selection:bg-plum selection:text-paper"
    data-eyewear-volume="{{ $eyewearVolume }}"
    data-clicker-enabled="{{ $clickerEnabled ? '1' : '0' }}"
    data-clicker-volume="{{ $clickerVolume }}"
>
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-plum focus:px-3.5 focus:py-2 focus:font-mono focus:text-[11px] focus:uppercase focus:tracking-widest focus:text-paper"
    >
        Skip to content
    </a>

    {{ $slot }}
</body>
</html>
