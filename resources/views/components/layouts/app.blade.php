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
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
    data-tts-url="{{ route('tts.synthesize') }}"
    data-tts-voice="{{ config('services.azure_speech.voice') }}"
    data-tts-azure="{{ filled(config('services.azure_speech.key')) ? '1' : '0' }}"
>
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-plum focus:px-3.5 focus:py-2 focus:font-mono focus:text-[11px] focus:uppercase focus:tracking-widest focus:text-paper"
    >
        Skip to content
    </a>

    @if (session('status') || session('error'))
        <div class="mx-auto w-full max-w-5xl px-6 pt-4 sm:px-8">
            @if (session('status'))
                <div role="status" class="border border-lavender-border bg-lavender px-4 py-2 font-mono text-xs text-plum">
                    ✓ {{ session('status') }}
                </div>
            @endif
            @if (session('error'))
                <div role="alert" class="border border-terracotta/40 bg-paper px-4 py-2 font-mono text-xs text-terracotta">
                    ✕ {{ session('error') }}
                </div>
            @endif
        </div>
    @endif

    {{ $slot }}
</body>
</html>
