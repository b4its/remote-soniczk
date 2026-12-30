@props([
    'title' => 'SONIC-ZK — Screenless Acoustic-AR & Zero-Knowledge Payments',
    'description' => 'Rancangan konseptual transaksi privat dan mandiri bagi pengguna tunanetra di terminal pembayaran publik.',
])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <title>{{ $title }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-alabaster text-ink antialiased selection:bg-plum selection:text-paper">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-plum focus:px-4 focus:py-2 focus:text-xs focus:font-mono focus:uppercase focus:tracking-widest focus:text-paper"
    >
        Lewati ke konten utama
    </a>

    {{ $slot }}
</body>
</html>
