@php
    $image = \App\Support\ContentImage::url($commodity->image_path, 'images/campus-building.svg');
    $hasPhoto = filled($commodity->image_path) && ! str_starts_with($image, asset('images/'));
    $publishedLabel = optional($commodity->published_at)->translatedFormat('d M Y') ?: '-';
@endphp

<x-layouts.app :title="$commodity->title" :metaDescription="\Illuminate\Support\Str::limit((string) $commodity->description, 150)">
    <div class="max-w-7xl w-full mx-auto px-gutter-md md:px-page-margin py-8 md:py-12 flex flex-col gap-gutter-xl">

        {{-- Breadcrumb & Tombol Kembali --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
            <nav class="flex flex-wrap items-center gap-2 font-body text-body-md text-light-on-surface-variant min-w-0" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-light-primary hover:underline">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('commodities.index') }}" class="hover:text-light-primary hover:underline">Katalog Komoditas</a>
                <span aria-hidden="true">/</span>
                <span class="font-label text-label-lg text-light-on-surface break-words" aria-current="page">{{ $commodity->title }}</span>
            </nav>

            <a href="{{ route('commodities.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-secondary-container transition-colors duration-state-change ease-state-change self-start sm:self-auto shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span class="font-label text-label-lg">Kembali ke Katalog</span>
            </a>
        </div>

        {{-- Konten Utama Detail Komoditas --}}
        <article class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            {{-- Foto Utama --}}
            <div class="lg:col-span-6 flex flex-col gap-gutter-md min-w-0">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-secondary-container">
                    <div class="relative w-full">
                        @if ($hasPhoto)
                            <img src="{{ $image }}" alt="{{ $commodity->title }}" class="w-full h-72 md:h-96 object-cover block" onerror="this.style.display='none';var f=this.parentElement.querySelector('[data-fallback]');if(f){f.removeAttribute('hidden');}">
                        @endif
                        <div data-fallback @if($hasPhoto) hidden @endif class="w-full h-72 md:h-96 bg-light-secondary-container flex flex-col items-center justify-center gap-2 text-light-primary text-center px-6">
                            <span class="material-symbols-outlined text-display-lg" aria-hidden="true">agriculture</span>
                            <span class="font-label text-label-sm">Dokumentasi Komoditas Kebun Percobaan</span>
                        </div>
                    </div>
                </div>
                <p class="font-body text-body-md text-light-on-surface-variant break-words">
                    Dokumentasi lapangan {{ $commodity->plot_location ? $commodity->plot_location . ', ' : '' }}Kebun Percobaan Institut Pertanian.
                </p>
            </div>

            {{-- Spesifikasi & Deskripsi --}}
            <div class="lg:col-span-6 flex flex-col gap-gutter-lg min-w-0">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                            <span class="font-label text-label-sm">Kebun Percobaan</span>
                        </span>
                        <span class="font-mono text-mono-sm text-light-primary break-all">SLUG: {{ $commodity->slug }}</span>
                    </div>
                    <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance break-words">
                        {{ $commodity->title }}
                    </h1>
                    @if ($commodity->variety)
                        <p class="font-body text-body-lg text-light-on-surface-variant italic break-words">
                            Varietas {{ $commodity->variety }}
                        </p>
                    @endif
                </div>

                {{-- Grid Spesifikasi --}}
                <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <div class="flex flex-col gap-0.5 min-w-0">
                        <span class="font-label text-label-sm text-light-on-surface-variant">Lokasi Blok</span>
                        <span class="font-mono text-mono-sm text-light-primary break-words">{{ $commodity->plot_location ?: '-' }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5 min-w-0">
                        <span class="font-label text-label-sm text-light-on-surface-variant">Varietas</span>
                        <span class="font-title text-title-md text-light-on-surface break-words">{{ $commodity->variety ?: '-' }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5 min-w-0">
                        <span class="font-label text-label-sm text-light-on-surface-variant">Musim Tanam</span>
                        <span class="font-title text-title-md text-light-on-surface break-words">{{ $commodity->planting_season ?: '-' }}</span>
                    </div>
                    <div class="flex flex-col gap-0.5 min-w-0">
                        <span class="font-label text-label-sm text-light-on-surface-variant">Tanggal Publikasi</span>
                        <span class="font-title text-title-md text-light-on-surface break-words">{{ $publishedLabel }}</span>
                    </div>
                </div>

                {{-- Deskripsi Lengkap --}}
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-md text-light-on-surface">Deskripsi Lengkap Komoditas</h2>
                    <div class="font-body text-body-lg text-light-on-surface-variant text-pretty leading-relaxed break-words">
                        {!! nl2br(e($commodity->description)) !!}
                    </div>
                </div>

                {{-- Tombol Kembali Bawah --}}
                <div class="pt-2">
                    <a href="{{ route('commodities.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span class="font-label text-label-lg">Kembali ke Katalog</span>
                    </a>
                </div>
            </div>
        </article>

    </div>
</x-layouts.app>
