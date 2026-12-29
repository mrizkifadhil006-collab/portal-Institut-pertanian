@props(['active' => null])

@php
    $links = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'url' => route('profile'), 'active' => request()->routeIs('profile')],
        ['label' => 'Berita', 'url' => route('news.index'), 'active' => request()->routeIs('news.*')],
        ['label' => 'Pengumuman', 'url' => route('home') . '#pengumuman', 'active' => false],
        ['label' => 'Program Studi', 'url' => route('programs'), 'active' => request()->routeIs('programs')],
        ['label' => 'Fasilitas', 'url' => route('facilities'), 'active' => request()->routeIs('facilities')],
        ['label' => 'Komoditas', 'url' => route('commodities.index'), 'active' => request()->routeIs('commodities.*')],
    ];
@endphp

<header class="sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-3.5 flex items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0 lg:shrink-0">
            <span class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">spa</span>
            </span>
            <span class="flex flex-col min-w-0">
                <span class="font-headline text-title-lg text-light-on-surface leading-tight whitespace-nowrap">Institut Pertanian</span>
                <span class="font-label text-label-sm text-light-on-surface-variant leading-snug tracking-[0.15px] mt-0.5">Portal Akademik &amp; Kebun Percobaan</span>
            </span>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-md xl:gap-gutter-lg">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}"
                   class="font-label text-label-lg whitespace-nowrap pb-1 border-b-2 transition-colors duration-state-change ease-state-change {{ $link['active'] ? 'text-light-primary border-light-primary' : 'text-light-on-surface-variant border-transparent hover:text-light-primary' }}"
                   @if($link['active']) aria-current="page" @endif>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-gutter-sm shrink-0">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                    <span class="font-label text-label-lg">Portal Admin</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                    <span class="font-label text-label-lg">Portal Admin</span>
                </a>
            @endauth

            <button type="button"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container transition-colors duration-state-change ease-state-change"
                    @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-nav" aria-label="Buka menu navigasi">
                <span class="material-symbols-outlined text-title-lg" x-show="!open" aria-hidden="true">menu</span>
                <span class="material-symbols-outlined text-title-lg" x-show="open" x-cloak aria-hidden="true">close</span>
            </button>
        </div>
    </div>

    <div id="mobile-nav" class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest" x-show="open" x-cloak x-transition.origin.top>
        <nav aria-label="Navigasi Seluler" class="max-w-7xl mx-auto px-gutter-md py-4 flex flex-col gap-1">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}"
                   @click="open = false"
                   class="font-label text-label-lg py-2.5 px-2 rounded transition-colors duration-state-change ease-state-change {{ $link['active'] ? 'text-light-primary bg-light-surface-container-low' : 'text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low' }}"
                   @if($link['active']) aria-current="page" @endif>
                    {{ $link['label'] }}
                </a>
            @endforeach
            @auth
                <a href="{{ route('admin.dashboard') }}" class="mt-2 inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                    <span>Portal Admin</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="mt-2 inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                    <span>Portal Admin</span>
                </a>
            @endauth
        </nav>
    </div>
</header>
