@php
    $cleanIp = function ($value): string {
        $text = (string) ($value ?? '');
        $text = str_ireplace('Universitas Republik Indonesia', 'Institut Pertanian', $text);
        $text = preg_replace('/\bURI\b/iu', 'IP', $text) ?? $text;
        return trim($text);
    };

    $localAssetBase = asset('images/');
    $isUploadedMedia = fn (?string $url): bool => is_string($url) && $url !== '' && ! str_starts_with($url, $localAssetBase);

    $allCategories = array_values(array_unique(array_merge(['Semua'], $categories)));

    $fallbackIcon = function ($category): string {
        $cat = mb_strtolower((string) $category);
        if (str_contains($cat, 'akademik')) {
            return 'school';
        }
        if (str_contains($cat, 'riset')) {
            return 'biotech';
        }
        if (str_contains($cat, 'kebun')) {
            return 'agriculture';
        }
        return 'eco';
    };

    $featuredImg = $featured ? ($featured['image'] ?? '') : '';
    $hasFeaturedImg = $featured ? $isUploadedMedia($featuredImg) : false;
@endphp

<x-layouts.app title="Berita & Liputan Institut Pertanian" metaDescription="Ikuti perkembangan riset agronomi, panen kebun percobaan, kegiatan akademik, serta pengabdian masyarakat dari sivitas Institut Pertanian.">
    <div class="max-w-7xl w-full mx-auto px-gutter-md md:px-page-margin py-8 md:py-12 flex flex-col gap-gutter-xl">

        {{-- Header Halaman Berita --}}
        <section class="flex flex-col gap-gutter-md border-b border-light-outline-variant pb-gutter-lg">
            <nav class="flex flex-wrap items-center gap-2 font-body text-body-md text-light-on-surface-variant" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-light-primary hover:underline">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="font-label text-label-lg text-light-on-surface" aria-current="page">Berita</span>
            </nav>

            <div class="flex flex-col gap-2">
                <span class="font-label text-label-sm uppercase text-light-primary">Publikasi &amp; Media Kampus</span>
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface">Berita &amp; Liputan Institut Pertanian</h1>
                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose">
                    Ikuti perkembangan riset agronomi, panen kebun percobaan, kegiatan akademik, serta pengabdian masyarakat dari sivitas Institut Pertanian.
                </p>
            </div>

            {{-- Filter Kategori & Pencarian --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md pt-2">
                <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter kategori berita">
                    @foreach ($allCategories as $cat)
                        @php
                            $isActive = $activeCategory === $cat;
                            $url = route('news.index', array_filter([
                                'kategori' => $cat === 'Semua' ? null : $cat,
                                'q' => $q !== '' ? $q : null,
                            ], fn ($v) => $v !== null && $v !== ''));
                        @endphp
                        <a href="{{ $url }}"
                           @if($isActive) aria-current="true" @endif
                           class="inline-flex items-center px-4 py-2 rounded-full font-label text-label-sm transition-colors duration-state-change ease-state-change {{ $isActive ? 'bg-light-primary text-light-on-primary border border-light-primary' : 'bg-light-surface-container-low border border-light-outline-variant text-light-on-surface hover:bg-light-secondary-container' }}">
                            <span>{{ $cleanIp($cat) }}</span>
                        </a>
                    @endforeach
                </div>

                <form action="{{ route('news.index') }}" method="GET" class="w-full lg:w-96 flex flex-col gap-1">
                    @if ($activeCategory !== 'Semua')
                        <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                    @endif
                    <label for="news-search-input" class="sr-only font-label text-label-sm">Cari berita</label>
                    <div class="flex items-center gap-2">
                        <div class="relative flex-1 flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant pointer-events-none" aria-hidden="true">search</span>
                            <input id="news-search-input" type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau topik berita..."
                                   class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-sm hover:bg-light-primary-container transition-colors duration-state-change ease-state-change shrink-0">
                            Cari
                        </button>
                    </div>
                </form>
            </div>
        </section>

        @if ($featured)
            {{-- Kartu Berita Utama --}}
            <section aria-label="Berita Utama">
                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden grid grid-cols-1 lg:grid-cols-12">
                    <div class="lg:col-span-6 relative bg-light-secondary-container min-h-64 flex items-center justify-center overflow-hidden">
                        @if ($hasFeaturedImg)
                            <img src="{{ $featuredImg }}" alt="{{ $cleanIp($featured['title']) }}" class="w-full h-64 lg:h-full object-cover" onerror="this.style.display='none';var f=this.parentElement.querySelector('[data-fallback]');if(f){f.removeAttribute('hidden');}">
                        @endif
                        <div data-fallback @if($hasFeaturedImg) hidden @endif class="w-full min-h-64 h-64 lg:h-full p-8 flex flex-col items-center justify-center gap-2 text-light-primary text-center">
                            <span class="material-symbols-outlined text-display-lg" aria-hidden="true">eco</span>
                            <span class="font-label text-label-sm">Dokumentasi Liputan Institut Pertanian</span>
                        </div>
                    </div>
                    <div class="lg:col-span-6 p-gutter-lg md:p-gutter-xl flex flex-col justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex flex-wrap items-center gap-gutter-sm">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                                    <span class="font-label text-label-sm">Berita Utama</span>
                                </span>
                                <span class="font-label text-label-sm text-light-primary">{{ $cleanIp($featured['category']) }}</span>
                                <span class="font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $featured['date'] }}</span>
                            </div>
                            <h2 class="font-headline text-[28px] leading-[34px] font-semibold md:text-headline-lg text-light-on-surface text-balance break-words">
                                <a href="{{ route('news.show', $featured['slug']) }}" class="hover:text-light-primary transition-colors duration-state-change">{{ $cleanIp($featured['title']) }}</a>
                            </h2>
                            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty break-words">
                                {{ $cleanIp($featured['excerpt']) }}
                            </p>
                        </div>
                        <div class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-3">
                            <span class="font-body text-body-md text-light-on-surface-variant break-words">Oleh {{ $cleanIp($featured['author']) !== '' ? $cleanIp($featured['author']) : 'Humas Institut Pertanian' }}</span>
                            <a href="{{ route('news.show', $featured['slug']) }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:underline">
                                <span>Baca Selengkapnya</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </article>
            </section>
        @endif

        {{-- Daftar Berita --}}
        <section class="flex flex-col gap-gutter-md" aria-label="Daftar Berita">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-headline text-headline-md text-light-on-surface">Daftar Berita</h2>
                <span class="font-body text-body-md text-light-on-surface-variant tabular-nums">
                    Menampilkan {{ $news->total() + ($featured ? 1 : 0) }} berita
                </span>
            </div>

            @if (count($news) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($news as $item)
                        @php
                            $itemTitle = $cleanIp($item['title']);
                            $itemImg = $item['image'] ?? '';
                            $hasItemImg = $isUploadedMedia($itemImg);
                        @endphp
                        <article class="h-full flex flex-col bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden hover:border-light-primary transition-colors duration-state-change ease-state-change group">
                            <div class="relative w-full h-44 bg-light-secondary-container overflow-hidden">
                                @if ($hasItemImg)
                                    <img src="{{ $itemImg }}" alt="{{ $itemTitle }}" loading="lazy" class="w-full h-44 object-cover" onerror="this.style.display='none';var f=this.parentElement.querySelector('[data-fallback]');if(f){f.removeAttribute('hidden');}">
                                @endif
                                <div data-fallback @if($hasItemImg) hidden @endif class="h-44 bg-light-secondary-container flex flex-col items-center justify-center gap-1 text-light-primary text-center px-4">
                                    <span class="material-symbols-outlined text-display-lg" aria-hidden="true">{{ $fallbackIcon($item['category']) }}</span>
                                    <span class="font-label text-label-sm">Liputan Institut Pertanian</span>
                                </div>
                            </div>
                            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                                <span class="font-label text-label-sm text-light-primary">{{ $cleanIp($item['category']) }} &bull; {{ $item['date'] }}</span>
                                <h3 class="font-title text-title-lg text-light-on-surface group-hover:text-light-primary transition-colors duration-state-change break-words">
                                    <a href="{{ route('news.show', $item['slug']) }}" class="hover:text-light-primary">{{ $itemTitle }}</a>
                                </h3>
                                <p class="font-body text-body-md text-light-on-surface-variant break-words">{{ $cleanIp(\Illuminate\Support\Str::limit($cleanIp($item['excerpt']), 130)) }}</p>
                                <div class="pt-2 mt-auto">
                                    <a href="{{ route('news.show', $item['slug']) }}" class="inline-flex items-center gap-1.5 font-label text-label-sm text-light-primary hover:underline">
                                        <span>Baca Berita</span>
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @elseif (! $featured)
                <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-8 md:p-10 text-center flex flex-col items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-display-lg text-light-on-surface-variant" aria-hidden="true">search_off</span>
                    <h3 class="font-title text-title-lg text-light-on-surface">Tidak ada berita yang cocok</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-md">Coba ubah kata kunci pencarian atau pilih kategori Semua.</p>
                    <a href="{{ route('news.index') }}" class="mt-2 inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                        <span class="font-label text-label-lg">Reset Filter</span>
                    </a>
                </div>
            @endif

            @if ($news->hasPages())
                <div class="pt-gutter-md border-t border-light-outline-variant max-w-full overflow-x-auto">
                    {{ $news->links() }}
                </div>
            @endif
        </section>

    </div>
</x-layouts.app>
