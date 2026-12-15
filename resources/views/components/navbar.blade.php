@props(['active' => null])

@php
    $links = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
        ['label' => 'Berita', 'route' => 'news.index', 'active' => request()->routeIs('news.*')],
        ['label' => 'Prestasi', 'route' => 'achievements', 'active' => request()->routeIs('achievements')],
        ['label' => 'Program Studi', 'route' => 'programs', 'active' => request()->routeIs('programs')],
        ['label' => 'Fasilitas', 'route' => 'facilities', 'active' => request()->routeIs('facilities')],
    ];
@endphp

<header class="sticky top-0 z-40 bg-light-surface-container-lowest/95 backdrop-blur border-b border-light-outline-variant shadow-sm" x-data="{ open: false }">
    <div class="container-page h-20 flex items-center justify-between gap-gutter-lg">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm min-w-0">
            <span class="w-11 h-11 rounded bg-light-primary border-2 border-gold-accent flex items-center justify-center shrink-0 shadow-sm">
                <span class="font-display text-[18px] font-bold text-light-secondary-container leading-none tracking-tight">URI</span>
            </span>
            <span class="min-w-0">
                <span class="block font-headline text-[22px] leading-7 font-semibold text-light-primary truncate">Universitas Republik Indonesia</span>
                <span class="block font-label text-label-sm text-light-secondary tracking-[0.18em] uppercase truncate">Unggul • Berintegritas • Berdaya Saing</span>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-lg">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                   class="font-label text-label-lg py-2 border-b-2 transition-colors duration-state-change ease-state-change {{ $link['active'] ? 'text-light-primary border-gold-accent' : 'text-light-on-surface-variant border-transparent hover:text-light-primary hover:border-gold-accent/60' }}"
                   @if($link['active']) aria-current="page" @endif>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden lg:flex items-center gap-gutter-sm">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded bg-light-primary text-light-on-primary px-5 py-2.5 font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
                    <span>Dashboard Admin</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded bg-light-primary text-light-on-primary px-5 py-2.5 font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                    <span>Portal Admin</span>
                </a>
            @endauth
        </div>

        <button type="button" class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change"
                @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-nav" aria-label="Buka menu navigasi">
            <span class="material-symbols-outlined" x-show="!open" aria-hidden="true">menu</span>
            <span class="material-symbols-outlined" x-show="open" x-cloak aria-hidden="true">close</span>
        </button>
    </div>

    <div id="mobile-nav" class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest" x-show="open" x-cloak x-transition.origin.top>
        <nav aria-label="Navigasi utama mobile" class="container-page py-gutter-md flex flex-col">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                   class="py-3 px-2 font-label text-label-lg border-b border-light-outline-variant/70 last:border-b-0 transition-colors duration-state-change ease-state-change {{ $link['active'] ? 'text-light-primary' : 'text-light-on-surface-variant hover:text-light-primary' }}"
                   @if($link['active']) aria-current="page" @endif>
                    <span class="inline-flex items-center gap-3">
                        @if($link['active'])<span class="w-1.5 h-1.5 rounded-full bg-gold-accent" aria-hidden="true"></span>@endif
                        <span>{{ $link['label'] }}</span>
                    </span>
                </a>
            @endforeach
            @auth
                <a href="{{ route('admin.dashboard') }}" class="mt-gutter-md inline-flex items-center justify-center gap-2 rounded bg-light-primary text-light-on-primary px-5 py-3 font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
                    <span>Dashboard Admin</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="mt-gutter-md inline-flex items-center justify-center gap-2 rounded bg-light-primary text-light-on-primary px-5 py-3 font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                    <span>Portal Admin</span>
                </a>
            @endauth
        </nav>
    </div>
</header>
