<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $metaDescription ?? 'Universitas Republik Indonesia - perguruan tinggi unggul yang berintegritas, inovatif, dan berdaya saing global.' }}">
    <title>{{ isset($title) ? $title . ' - Universitas Republik Indonesia' : 'Universitas Republik Indonesia' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=PT+Sans:wght@400;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-surface text-light-on-surface font-body antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:bg-light-secondary-container focus:text-light-on-secondary-container focus:px-4 focus:py-2 focus:rounded font-label text-label-lg">Lewati ke konten utama</a>
    <x-topbar />
    <x-navbar />
    <main id="konten-utama" class="flex-1">
        {{ $slot }}
    </main>
    <x-footer />
</body>
</html>
