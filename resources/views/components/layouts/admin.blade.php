<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title . ' - Admin Portal URI' : 'Admin Portal URI' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=PT+Sans:wght@400;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-surface text-light-on-surface font-body flex">
    @php($user = auth()->user())
    <aside class="w-64 shrink-0 min-h-screen bg-light-primary text-light-on-primary flex flex-col justify-between border-r border-light-primary-container">
        <div class="flex flex-col">
            <div class="p-6 border-b border-white/10 flex items-center gap-3">
                <div class="w-10 h-10 rounded bg-light-primary-container border border-gold-accent flex items-center justify-center text-light-secondary-container shrink-0">
                    <span class="material-symbols-outlined text-[28px]" aria-hidden="true">account_balance</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline text-[18px] leading-tight text-light-on-primary">Admin Portal URI</span>
                    <span class="font-label text-label-sm text-light-secondary-container">Manajemen Konten</span>
                </div>
            </div>

            <nav aria-label="Menu Admin" class="p-4 flex flex-col gap-1">
                @php($menu = [
                    ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'show' => true],
                    ['label' => 'Kelola Berita', 'icon' => 'newspaper', 'route' => 'admin.news.index', 'active' => request()->routeIs('admin.news.*'), 'show' => $user?->hasRole(\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_EDITOR)],
                    ['label' => 'Kelola Prestasi', 'icon' => 'emoji_events', 'route' => 'admin.achievements.index', 'active' => request()->routeIs('admin.achievements.*'), 'show' => $user?->hasRole(\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_EDITOR)],
                    ['label' => 'Pengumuman', 'icon' => 'campaign', 'route' => 'admin.announcements.index', 'active' => request()->routeIs('admin.announcements.*'), 'show' => $user?->hasRole(\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_EDITOR)],
                    ['label' => 'Manajemen Pengguna', 'icon' => 'group', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*'), 'show' => $user?->isAdmin()],
                ])
                @foreach($menu as $item)
                    @if($item['show'])
                        <a href="{{ route($item['route']) }}" @if($item['active']) aria-current="page" @endif
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change ease-state-change {{ $item['active'] ? 'bg-light-secondary-container text-light-on-secondary-container' : 'text-light-primary-fixed hover:bg-light-primary-container hover:text-light-on-primary' }}">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endif
                @endforeach
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded text-light-primary-fixed hover:bg-light-primary-container hover:text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">open_in_new</span>
                    <span>Lihat Portal Publik</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-white/10 flex flex-col gap-3">
            <div class="flex items-center gap-3 px-2">
                <div class="w-9 h-9 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center font-label text-label-md shrink-0">
                    {{ strtoupper(mb_substr($user?->name ?? 'U', 0, 2)) }}
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-label text-label-lg text-light-on-primary truncate">{{ $user?->name }}</span>
                    <span class="font-body text-body-sm text-light-primary-fixed truncate">{{ $user?->isAdmin() ? 'Administrator' : 'Editor Konten' }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2 rounded text-light-primary-fixed hover:bg-light-primary-container font-label text-label-md transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-light-surface-container-lowest border-b border-light-outline-variant px-8 flex items-center justify-between gap-4">
            <div>
                <p class="font-mono text-mono-sm text-light-on-surface-variant">{{ $moduleCode ?? 'PORTAL-ADMIN' }}</p>
                <h1 class="font-headline text-headline-md text-light-primary">{{ $pageTitle ?? 'Dashboard' }}</h1>
            </div>
            <div class="flex items-center gap-4">
                <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums hidden md:inline">{{ now()->translatedFormat('l, d F Y') }}</span>
                @isset($headerAction)
                    {{ $headerAction }}
                @endisset
            </div>
        </header>

        <main class="flex-1 p-8 flex flex-col gap-6">
            @if(session('status'))
                <div class="rounded border border-success/20 bg-success-container px-4 py-3 text-on-success-container font-body text-body-md">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="rounded border border-light-error/30 bg-light-error-container px-4 py-3 text-light-on-error-container" role="alert">
                    <p class="font-label text-label-lg">Periksa kembali isian berikut:</p>
                    <ul class="mt-2 list-disc list-inside text-body-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>
</body>
</html>
