<x-layouts.app title="Katalog Komoditas Kebun Percobaan" metaDescription="Katalog komoditas Kebun Percobaan Institut Pertanian. Telusuri informasi judul komoditas, varietas, lokasi blok, dan musim tanam.">
    <div class="max-w-7xl w-full mx-auto px-gutter-md md:px-page-margin py-8 md:py-12 flex flex-col gap-gutter-xl">

        {{-- Header & Form Pencarian --}}
        <section class="flex flex-col gap-gutter-lg">
            <nav class="flex flex-wrap items-center gap-2 font-body text-body-md text-light-on-surface-variant" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-light-primary hover:underline">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="font-label text-label-lg text-light-on-surface" aria-current="page">Komoditas</span>
            </nav>

            <div class="flex flex-col gap-2">
                <span class="font-label text-label-sm uppercase text-light-primary">Modul Kebun Percobaan Cikabayan</span>
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface">Katalog Komoditas Kebun Percobaan</h1>
                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose">
                    Telusuri komoditas tanaman pangan dan hortikultura yang dibudidayakan di lahan percobaan berdasarkan judul komoditas atau lokasi blok.
                </p>
            </div>

            <form method="GET" action="{{ route('commodities.index') }}" role="search" class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-md md:p-gutter-lg grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
                <label for="commodity-q" class="md:col-span-8 flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Judul Komoditas / Lokasi Blok</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant pointer-events-none" aria-hidden="true">search</span>
                        <input id="commodity-q" type="search" name="q" value="{{ request('q') }}" placeholder="Contoh: Padi Sawah, Jagung, Blok A-01..."
                               class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                </label>

                <div class="md:col-span-4 flex flex-wrap items-center gap-gutter-sm">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                        <span class="font-label text-label-lg">Cari Komoditas</span>
                    </button>
                    <a href="{{ route('commodities.index') }}" class="inline-flex items-center justify-center px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-secondary-container transition-colors duration-state-change">
                        <span class="font-label text-label-lg">Reset</span>
                    </a>
                </div>
            </form>
        </section>

        {{-- Baris Status Hasil --}}
        <div class="flex flex-wrap items-center justify-between gap-2 -mt-gutter-md">
            <p class="font-body text-body-md text-light-on-surface-variant tabular-nums">
                @if ($commodities->total() > 0)
                    Menampilkan {{ $commodities->firstItem() }}&ndash;{{ $commodities->lastItem() }} dari {{ $commodities->total() }} komoditas terdaftar
                    @if (request('q'))
                        untuk pencarian &ldquo;{{ request('q') }}&rdquo;
                    @endif
                @else
                    0 komoditas ditemukan
                    @if (request('q'))
                        untuk pencarian &ldquo;{{ request('q') }}&rdquo;
                    @endif
                @endif
            </p>
        </div>

        @if ($commodities->count() > 0)
            {{-- Grid Kartu Komoditas --}}
            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch" aria-label="Daftar Komoditas">
                @foreach ($commodities as $commodity)
                    @php
                        $image = \App\Support\ContentImage::url($commodity->image_path, 'images/campus-building.svg');
                        $hasPhoto = filled($commodity->image_path) && ! str_starts_with($image, asset('images/'));
                    @endphp
                    <article class="h-full flex flex-col justify-between bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden hover:border-light-primary transition-colors duration-state-change ease-state-change group">
                        <div>
                            <div class="relative w-full h-48 bg-light-secondary-container overflow-hidden">
                                @if ($hasPhoto)
                                    <img src="{{ $image }}" alt="{{ $commodity->title }}" loading="lazy" class="w-full h-48 object-cover group-hover:scale-[1.02] transition-transform duration-surface-enter ease-surface-enter" onerror="this.style.display='none';var f=this.parentElement.querySelector('[data-fallback]');if(f){f.removeAttribute('hidden');}">
                                @endif
                                <div data-fallback @if($hasPhoto) hidden @endif class="h-48 bg-light-secondary-container flex flex-col items-center justify-center gap-1 text-light-primary text-center px-4">
                                    <span class="material-symbols-outlined text-display-lg" aria-hidden="true">psychiatry</span>
                                    <span class="font-label text-label-sm">Kebun Percobaan IP</span>
                                </div>
                            </div>
                            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-mono text-mono-sm text-light-primary break-words min-w-0">{{ $commodity->plot_location ?: '-' }}</span>
                                    @if ($commodity->planting_season)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                                            <span class="font-label text-label-sm">{{ $commodity->planting_season }}</span>
                                        </span>
                                    @endif
                                </div>
                                <h2 class="font-title text-title-lg text-light-on-surface break-words group-hover:text-light-primary transition-colors duration-state-change">
                                    <a href="{{ route('commodities.show', $commodity->slug) }}" class="hover:text-light-primary">{{ $commodity->title }}</a>
                                </h2>
                                <p class="font-body text-body-md text-light-on-surface-variant break-words">Varietas: {{ $commodity->variety ?: '-' }}</p>
                                @if ($commodity->description)
                                    <p class="font-body text-body-md text-light-on-surface-variant break-words line-clamp-2">{{ \Illuminate\Support\Str::limit($commodity->description, 96) }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="px-gutter-lg py-3.5 border-t border-light-outline-variant bg-light-surface-container-low">
                            <a href="{{ route('commodities.show', $commodity->slug) }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:underline">
                                <span>Lihat Detail Komoditas</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </section>

            @if ($commodities->hasPages())
                <nav class="pt-gutter-md border-t border-light-outline-variant max-w-full overflow-x-auto" aria-label="Paginasi Katalog">
                    {{ $commodities->links() }}
                </nav>
            @endif
        @else
            {{-- Empty State --}}
            <section class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-8 md:p-10 text-center flex flex-col items-center gap-gutter-sm" aria-live="polite">
                <div class="w-14 h-14 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">{{ request('q') ? 'psychiatry' : 'potted_plant' }}</span>
                </div>
                <h2 class="font-headline text-headline-md text-light-on-surface">
                    {{ request('q') ? 'Komoditas Tidak Ditemukan' : 'Belum Ada Komoditas Terpublikasi' }}
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-md break-words">
                    @if (request('q'))
                        Tidak ada komoditas yang sesuai dengan kata kunci judul atau lokasi blok yang Anda masukkan. Periksa kembali kata kunci atau atur ulang pencarian.
                    @else
                        Data komoditas Kebun Percobaan sedang dalam tahap pendataan dan verifikasi lapangan. Silakan kunjungi kembali untuk melihat informasi varietas, lokasi blok, dan musim tanam terbaru.
                    @endif
                </p>
                <div class="mt-2 flex flex-wrap items-center justify-center gap-gutter-sm">
                    @if (request('q'))
                        <a href="{{ route('commodities.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">
                            <span class="font-label text-label-lg">Tampilkan Semua Komoditas</span>
                        </a>
                    @else
                        <a href="{{ route('news.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">
                            <span class="font-label text-label-lg">Baca Berita Kebun Percobaan</span>
                        </a>
                    @endif
                </div>
            </section>
        @endif

    </div>
</x-layouts.app>
