<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $metaDescription ?? 'Institut Pertanian - portal resmi dan katalog komoditas Kebun Percobaan.' }}">
    <title>{{ isset($title) ? $title . ' - Institut Pertanian' : 'Institut Pertanian' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=Lato:wght@400;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --color-gold-accent: #8A5A19;
            --color-success: #1B6E3D;
            --color-warning: #9A6300;
            --color-light-primary: #012D1D;
            --color-light-on-primary: #FFFFFF;
            --color-light-primary-container: #1B4332;
            --color-light-on-primary-container: #86AF99;
            --color-light-primary-fixed: #D5E7DB;
            --color-light-on-primary-fixed: #012D1D;
            --color-light-secondary: #526259;
            --color-light-on-secondary: #FFFFFF;
            --color-light-secondary-container: #D5E7DB;
            --color-light-on-secondary-container: #58685F;
            --color-light-background: #F9FAF6;
            --color-light-on-background: #1A1C1A;
            --color-light-surface: #F9FAF6;
            --color-light-surface-dim: #DADAD7;
            --color-light-surface-bright: #F9FAF6;
            --color-light-surface-container-lowest: #FFFFFF;
            --color-light-surface-container-low: #F3F4F1;
            --color-light-surface-container: #EEEEEB;
            --color-light-surface-container-high: #E8E8E5;
            --color-light-surface-container-highest: #E2E3E0;
            --color-light-on-surface: #1A1C1A;
            --color-light-surface-variant: #DDE4DE;
            --color-light-on-surface-variant: #414844;
            --color-light-outline: #717973;
            --color-light-outline-variant: #C1C8C2;
            --color-light-inverse-surface: #2F312F;
            --color-light-inverse-on-surface: #F0F1EE;
            --color-light-inverse-primary: #A5D0B9;

            --font-display: "Crimson Pro", Georgia, serif;
            --font-headline: "Crimson Pro", Georgia, serif;
            --font-title: "Lato", ui-sans-serif, system-ui, sans-serif;
            --font-body: "Lato", ui-sans-serif, system-ui, sans-serif;
            --font-label: "Lato", ui-sans-serif, system-ui, sans-serif;
            --font-mono: "Spline Sans Mono", ui-monospace, SFMono-Regular, monospace;

            --text-headline-lg: 36px;
            --text-headline-lg--line-height: 44px;
            --text-headline-md: 26px;
            --text-headline-md--line-height: 32px;
            --text-title-lg: 20px;
            --text-title-lg--line-height: 28px;
            --text-title-md: 16px;
            --text-title-md--line-height: 24px;
            --text-body-lg: 16px;
            --text-body-lg--line-height: 26px;
            --text-body-md: 14px;
            --text-body-md--line-height: 22px;
            --text-body-sm: 13px;
            --text-body-sm--line-height: 20px;
            --text-label-sm: 12px;
            --text-label-sm--line-height: 16px;

            --spacing-section: 56px;
            --spacing-page-margin: 24px;

            --radius: 6px;
            --radius-md: 8px;
            --radius-lg: 12px;
        }

        body { overflow-x: clip; }
        ::selection { background: #D5E7DB; color: #012D1D; }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid #1B4332;
            outline-offset: 2px;
        }

        .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
            display: inline-block; width: 1em; height: 1em; line-height: 1 !important;
            box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; flex-shrink: 0;
        }
        .material-symbols-outlined { font-size: 24px; }
        .material-symbols-outlined.text-\[16px\] { font-size: 16px; }
        .material-symbols-outlined.text-\[18px\] { font-size: 18px; }
        .material-symbols-outlined.text-\[20px\] { font-size: 20px; }
        .material-symbols-outlined.text-\[32px\] { font-size: 32px; }
        .material-symbols-outlined.text-\[36px\] { font-size: 36px; }
        .material-symbols-outlined.text-\[40px\] { font-size: 40px; }
        .material-symbols-outlined.text-title-md { font-size: 16px; }
        .material-symbols-outlined.text-title-lg { font-size: 20px; }
        .material-symbols-outlined.text-headline-md { font-size: 26px; }
        .material-symbols-outlined.text-headline-lg { font-size: 36px; }
        .material-symbols-outlined.text-display-lg { font-size: 40px; }
        [hidden] { display: none !important; }

        /* Selaraskan elemen chrome bersama (topbar/footer) dengan palet hijau-krem tanpa mengubah komponen bersama. */
        body > footer { border-top-width: 1px; border-top-color: var(--color-light-primary-container); }
        body > footer .border-gold-accent { border-color: #86AF99; }
        .bg-light-primary .text-gold-accent { color: #D5E7DB; }
        .bg-light-primary .bg-gold-accent { background-color: #D5E7DB; }
        .bg-light-primary .text-gold-accent\/50, .bg-light-primary .text-gold-accent\/60 { color: rgba(213, 231, 219, 0.55); }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-light-surface text-light-on-surface font-body antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:bg-light-secondary-container focus:text-light-on-secondary-container focus:px-4 focus:py-2 focus:rounded font-label text-label-lg">Lewati ke konten utama</a>
    <x-topbar />
    <x-navbar />
    <main id="konten-utama" class="flex-1">
        {{ $slot }}
    </main>
    <x-footer />
</body>
</html>
