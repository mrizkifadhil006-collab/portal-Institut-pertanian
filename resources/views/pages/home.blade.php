@php
    $cleanIp = function ($value): string {
        $text = (string) ($value ?? '');
        $text = str_ireplace('Universitas Republik Indonesia', 'Institut Pertanian', $text);
        $text = preg_replace('/\bURI\b/iu', 'IP', $text) ?? $text;
        return trim($text);
    };

    $localAssetBase = asset('images/');
    $isUploadedMedia = fn (?string $url): bool => is_string($url) && $url !== '' && ! str_starts_with($url, $localAssetBase);

    $leaderTitles = ['prof', 'dr', 'ir', 'drs', 'dra', 'h', 'm', 'si', 'msc', 'phd', 'sp', 'mm', 'ms'];
    $leaderWords = collect(preg_split('/\s+/', preg_replace('/[^\p{L}\s]/u', ' ', (string) ($leader['name'] ?? ''))))
        ->filter(fn ($w) => $w !== '' && ! in_array(mb_strtolower($w), $leaderTitles, true))
        ->values();
    $leaderInitials = ($leaderWords->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('')) ?: 'IP';
    $leaderPhoto = (string) ($leader['photo'] ?? '');
    $leaderHasPhoto = $isUploadedMedia($leaderPhoto);

    $visiItems = [
        [
            'icon' => 'school',
            'title' => 'Pendidikan Berbasis Lapangan',
            'desc' => 'Menyelenggarakan pembelajaran agronomi yang memadukan teori laboratorium dan praktik langsung di kebun percobaan.',
        ],
        [
            'icon' => 'biotech',
            'title' => 'Pemuliaan Varietas Unggul',
            'desc' => 'Mengembangkan benih dan komoditas adaptif perubahan iklim dengan produktivitas tinggi dan ramah lingkungan.',
        ],
    ];

    $misiItems = [
        'Menyelenggarakan pendidikan tinggi pertanian yang bermutu, inklusif, dan relevan dengan kebutuhan bangsa.',
        'Mengembangkan riset dan inovasi pertanian melalui Kebun Percobaan dan laboratorium terpadu untuk ketahanan pangan.',
        'Melaksanakan pengabdian kepada masyarakat dan petani berbasis potensi wilayah serta pertanian berkelanjutan.',
        'Membangun tata kelola institut yang transparan, akuntabel, dan jejaring kerja sama nasional maupun internasional.',
    ];
@endphp

<x-layouts.app title="Beranda" metaDescription="Portal resmi Institut Pertanian - pendidikan bermutu, riset agronomi, kebun percobaan, dan pengabdian bagi kemajuan bangsa.">
    {{-- 1. HERO --}}
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-10 md:py-16 grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                        <span class="font-label text-label-sm">Penerimaan &amp; Riset Lapangan {{ date('Y') }}</span>
                    </span>
                </div>
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance">
                    Memajukan Ilmu Pertanian Tropis &amp; Inovasi Kebun Percobaan
                </h1>
                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                    Institut Pertanian menghadirkan pendidikan tinggi berbasis riset lapangan, pengembangan varietas unggul, serta dokumentasi komoditas Kebun Percobaan yang terbuka bagi sivitas dan masyarakat.
                </p>
                <div class="flex flex-wrap items-center gap-gutter-md pt-2">
                    <a href="{{ route('commodities.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change ease-state-change">
                        <span class="font-label text-label-lg">Jelajahi Katalog Komoditas</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('news.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-secondary-container hover:text-light-on-secondary-container transition-colors duration-state-change ease-state-change">
                        <span class="font-label text-label-lg">Baca Berita Terbaru</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <figure class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container">
                    <svg viewBox="0 0 800 520" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Ilustrasi lahan terasering hijau dan rumah kaca riset di Kebun Percobaan Institut Pertanian" class="w-full h-64 md:h-96 block">
                        <defs>
                            <linearGradient id="hero-sky" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#E6F0EA"/>
                                <stop offset="100%" stop-color="#F9FAF6"/>
                            </linearGradient>
                            <linearGradient id="hero-hill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#B7D1C2"/>
                                <stop offset="100%" stop-color="#95BEA4"/>
                            </linearGradient>
                        </defs>
                        <rect width="800" height="520" fill="url(#hero-sky)"/>
                        <circle cx="625" cy="112" r="52" fill="#F4E7C3" opacity="0.85"/>
                        <circle cx="625" cy="112" r="74" fill="#D5E7DB" opacity="0.45"/>
                        <path d="M0 235 Q150 150 320 205 T640 185 T800 210 L800 320 L0 320 Z" fill="url(#hero-hill)"/>
                        <path d="M0 265 Q210 205 430 248 T800 240 L800 340 L0 340 Z" fill="#86AF99"/>

                        {{-- Rumah kaca riset --}}
                        <g transform="translate(470,148)">
                            <rect x="0" y="58" width="210" height="88" rx="3" fill="#F9FAF6" stroke="#1B4332" stroke-width="3"/>
                            <polygon points="-10,58 105,4 220,58" fill="#D5E7DB" stroke="#1B4332" stroke-width="3" stroke-linejoin="round"/>
                            <line x1="52" y1="58" x2="52" y2="146" stroke="#1B4332" stroke-width="2" opacity="0.65"/>
                            <line x1="105" y1="58" x2="105" y2="146" stroke="#1B4332" stroke-width="2" opacity="0.65"/>
                            <line x1="158" y1="58" x2="158" y2="146" stroke="#1B4332" stroke-width="2" opacity="0.65"/>
                            <line x1="0" y1="100" x2="210" y2="100" stroke="#1B4332" stroke-width="1.5" opacity="0.4"/>
                            <rect x="86" y="104" width="38" height="42" fill="#1B4332"/>
                            <line x1="105" y1="4" x2="105" y2="58" stroke="#1B4332" stroke-width="2" opacity="0.6"/>
                            <line x1="52" y1="28" x2="52" y2="58" stroke="#1B4332" stroke-width="1.5" opacity="0.5"/>
                            <line x1="158" y1="28" x2="158" y2="58" stroke="#1B4332" stroke-width="1.5" opacity="0.5"/>
                        </g>

                        {{-- Lahan terasering --}}
                        <path d="M0 290 C180 255 340 285 520 262 C640 247 725 255 800 270 L800 520 L0 520 Z" fill="#40916C"/>
                        <path d="M0 332 C200 300 390 336 580 312 C670 300 740 306 800 316 L800 520 L0 520 Z" fill="#52B788"/>
                        <path d="M0 382 C210 352 420 388 610 366 C695 356 755 362 800 370 L800 520 L0 520 Z" fill="#2D6A4F"/>
                        <path d="M0 438 C220 410 430 444 630 424 C710 416 765 422 800 428 L800 520 L0 520 Z" fill="#74C69D"/>

                        <g fill="none" stroke="#D5E7DB" stroke-width="2" opacity="0.5">
                            <path d="M0 306 C180 272 340 302 520 279 C640 264 725 272 800 286"/>
                            <path d="M0 354 C200 322 390 358 580 334 C670 322 740 328 800 338"/>
                            <path d="M0 404 C210 374 420 410 610 388 C695 378 755 384 800 392"/>
                            <path d="M0 462 C220 434 430 468 630 448 C710 440 765 446 800 452"/>
                        </g>

                        {{-- Barisan tanaman padi --}}
                        <g stroke="#012D1D" stroke-width="2.5" stroke-linecap="round" fill="none" opacity="0.78">
                            @foreach ([48, 108, 168, 228, 288, 348, 408] as $x)
                                <path d="M{{ $x }} 332 q-5 -18 -12 -24 M{{ $x }} 332 q0 -20 2 -28 M{{ $x }} 332 q6 -16 13 -21"/>
                                <path d="M{{ $x + 22 }} 390 q-5 -18 -12 -24 M{{ $x + 22 }} 390 q0 -20 2 -28 M{{ $x + 22 }} 390 q6 -16 13 -21"/>
                                <path d="M{{ $x }} 448 q-5 -18 -12 -24 M{{ $x }} 448 q0 -20 2 -28 M{{ $x }} 448 q6 -16 13 -21"/>
                            @endforeach
                            @foreach ([520, 575, 630, 685, 740] as $x)
                                <path d="M{{ $x }} 276 q-4 -14 -10 -19 M{{ $x }} 276 q0 -16 2 -22 M{{ $x }} 276 q5 -12 11 -16"/>
                            @endforeach
                        </g>

                        {{-- Pepohonan tepi lahan --}}
                        <g fill="#1B4332">
                            <circle cx="72" cy="218" r="28"/>
                            <circle cx="104" cy="226" r="22"/>
                            <circle cx="138" cy="220" r="25"/>
                            <circle cx="392" cy="212" r="24"/>
                            <circle cx="422" cy="222" r="19"/>
                        </g>
                        <g fill="#2D6A4F">
                            <circle cx="86" cy="208" r="18"/>
                            <circle cx="124" cy="212" r="16"/>
                            <circle cx="404" cy="204" r="16"/>
                        </g>
                    </svg>
                </figure>
            </div>
        </div>
    </section>

    {{-- STATS STRIP --}}
    <section aria-label="Statistik Institut" class="bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
                @foreach ($stats as $stat)
                    <div class="flex flex-col gap-0.5 border-l-2 border-light-primary pl-gutter-md">
                        <p class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stat['value'] }}</p>
                        <p class="font-title text-title-md text-light-on-surface">{{ $stat['label'] }}</p>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $stat['note'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 2. SAMBUTAN PIMPINAN & PENGUMUMAN --}}
    <section id="pengumuman" class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start scroll-mt-24">
        <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg md:p-gutter-xl flex flex-col sm:flex-row gap-gutter-lg items-start">
            <div class="w-24 h-24 md:w-32 md:h-32 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0 border border-light-outline-variant overflow-hidden relative">
                @if ($leaderHasPhoto)
                    <img src="{{ $leaderPhoto }}" alt="{{ $cleanIp($leader['name']) }}" class="w-full h-full object-cover" loading="lazy" onerror="this.style.display='none';var f=this.parentElement.querySelector('[data-fallback]');if(f){f.removeAttribute('hidden');}">
                @endif
                <span data-fallback @if($leaderHasPhoto) hidden @endif class="font-headline text-headline-lg">{{ $leaderInitials }}</span>
            </div>
            <div class="flex flex-col gap-gutter-sm min-w-0">
                <span class="font-label text-label-sm uppercase text-light-primary">Sambutan Pimpinan</span>
                <h2 class="font-headline text-headline-md text-light-on-surface">
                    Sinergi Akademik dan Ketahanan Pangan Nasional
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                    {{ $cleanIp($leader['quote']) }}
                </p>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                    {{ $cleanIp($leader['message']) }}
                </p>
                <div class="pt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
                    <div>
                        <p class="font-title text-title-md text-light-on-surface">{{ $cleanIp($leader['name']) }}</p>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $cleanIp($leader['role']) }}</p>
                    </div>
                    <a href="{{ route('profile') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:underline shrink-0">
                        <span>Profil Institut</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-2">
                <h2 class="font-headline text-headline-md text-light-on-surface">Pengumuman</h2>
                <span class="font-label text-label-sm text-light-primary">Terbaru</span>
            </div>
            <ul class="flex flex-col gap-gutter-md">
                @forelse ($announcements as $item)
                    <li class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-md flex flex-col gap-1.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-label text-label-sm text-light-primary">Informasi</span>
                            <span class="font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $item['date'] }}</span>
                        </div>
                        <h3 class="font-title text-title-md text-light-on-surface break-words">{{ $cleanIp($item['title']) }}</h3>
                        @if (! empty($item['desc']))
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $cleanIp(\Illuminate\Support\Str::limit($cleanIp($item['desc']), 120)) }}</p>
                        @endif
                    </li>
                @empty
                    <li class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-md text-center">
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman terbaru saat ini.</p>
                    </li>
                @endforelse
            </ul>
        </div>
    </section>

    {{-- 3. VISI & MISI --}}
    <section id="visi-misi" class="bg-light-surface-container-low border-y border-light-outline-variant scroll-mt-24">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-section grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
            <div class="md:col-span-5 flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm uppercase text-light-primary">Arah Institusi</span>
                <h2 class="font-headline text-[28px] leading-[34px] font-semibold md:text-headline-lg text-light-on-surface">Visi &amp; Misi Institut Pertanian</h2>
                <div class="pt-1 flex flex-col gap-2">
                    <span class="font-label text-label-sm uppercase text-light-primary">Visi</span>
                    <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                        Menjadi institut pertanian yang unggul, berintegritas, dan inovatif dalam mengembangkan ilmu pengetahuan, teknologi, serta kemandirian pangan demi kesejahteraan masyarakat.
                    </p>
                </div>
            </div>
            <div class="md:col-span-7 flex flex-col gap-gutter-md">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($visiItems as $item)
                        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-2">
                            <span class="material-symbols-outlined text-headline-md text-light-primary" aria-hidden="true">{{ $item['icon'] }}</span>
                            <h3 class="font-title text-title-md text-light-on-surface">{{ $item['title'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $item['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
                    <h3 class="font-title text-title-lg text-light-on-surface">Misi Kami</h3>
                    <ul class="flex flex-col gap-2.5">
                        @foreach ($misiItems as $misi)
                            <li class="flex items-start gap-2.5 font-body text-body-md text-light-on-surface-variant">
                                <span class="material-symbols-outlined text-title-md text-light-primary mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                                <span>{{ $misi }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. BERITA TERBARU --}}
    <section class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-section flex flex-col gap-gutter-lg">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-1">
                <span class="font-label text-label-sm uppercase text-light-primary">Kabar Kampus</span>
                <h2 class="font-headline text-[28px] leading-[34px] font-semibold md:text-headline-lg text-light-on-surface">Berita Terbaru</h2>
            </div>
            <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:underline self-start sm:self-auto">
                <span>Lihat Semua Berita</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        @if (count($latestNews) > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach (array_slice($latestNews, 0, 3) as $item)
                    @php
                        $newsTitle = $cleanIp($item['title']);
                        $newsImg = $item['image'] ?? '';
                        $hasNewsImg = $isUploadedMedia($newsImg);
                    @endphp
                    <a href="{{ route('news.show', $item['slug']) }}" class="group h-full flex flex-col bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden hover:border-light-primary transition-colors duration-state-change ease-state-change">
                        <div class="relative w-full h-48 bg-light-secondary-container overflow-hidden">
                            @if ($hasNewsImg)
                                <img src="{{ $newsImg }}" alt="{{ $newsTitle }}" loading="lazy" class="w-full h-48 object-cover" onerror="this.style.display='none';var f=this.parentElement.querySelector('[data-fallback]');if(f){f.removeAttribute('hidden');}">
                            @endif
                            <div data-fallback @if($hasNewsImg) hidden @endif class="h-48 bg-light-secondary-container flex flex-col items-center justify-center gap-1 text-light-primary text-center px-4">
                                <span class="material-symbols-outlined text-display-lg" aria-hidden="true">agriculture</span>
                                <span class="font-label text-label-sm">Liputan Akademik IP</span>
                            </div>
                        </div>
                        <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                            <header>
                                <p class="font-label text-label-sm text-light-primary mb-1">{{ $cleanIp($item['category']) }} &bull; {{ $item['date'] }}</p>
                                <h3 class="font-title text-title-lg text-light-on-surface group-hover:text-light-primary transition-colors duration-state-change break-words">
                                    {{ $newsTitle }}
                                </h3>
                            </header>
                            <p class="font-body text-body-md text-light-on-surface-variant">
                                {{ $cleanIp(\Illuminate\Support\Str::limit($cleanIp($item['excerpt']), 120)) }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-xl text-center">
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada berita terbit yang dapat ditampilkan.</p>
            </div>
        @endif
    </section>

    {{-- PRESTASI --}}
    @if (count($achievements) > 0)
        <section class="bg-light-surface-container-low border-t border-light-outline-variant">
            <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-section flex flex-col gap-gutter-lg">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                    <div class="flex flex-col gap-1">
                        <span class="font-label text-label-sm uppercase text-light-primary">Kebanggaan IP</span>
                        <h2 class="font-headline text-[28px] leading-[34px] font-semibold md:text-headline-lg text-light-on-surface">Prestasi Mahasiswa &amp; Penghargaan</h2>
                    </div>
                    <a href="{{ route('achievements') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:underline self-start sm:self-auto">
                        <span>Lihat Semua Prestasi</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($achievements as $achievement)
                        @php
                            $achImg = $achievement['image'] ?? '';
                            $hasAchImg = $isUploadedMedia($achImg);
                        @endphp
                        <article class="h-full flex flex-col bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden hover:border-light-primary transition-colors duration-state-change">
                            <div class="relative w-full h-44 bg-light-secondary-container overflow-hidden">
                                @if ($hasAchImg)
                                    <img src="{{ $achImg }}" alt="{{ $achievement['title'] }}" loading="lazy" class="w-full h-44 object-cover" onerror="this.style.display='none';var f=this.parentElement.querySelector('[data-fallback]');if(f){f.removeAttribute('hidden');}">
                                @endif
                                <div data-fallback @if($hasAchImg) hidden @endif class="h-44 bg-light-secondary-container flex flex-col items-center justify-center gap-1 text-light-primary text-center px-4">
                                    <span class="material-symbols-outlined text-display-lg" aria-hidden="true">emoji_events</span>
                                    <span class="font-label text-label-sm">Prestasi Sivitas IP</span>
                                </div>
                            </div>
                            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                                        <span class="font-label text-label-sm">{{ $achievement['level'] }}</span>
                                    </span>
                                    <span class="font-mono text-mono-sm text-light-primary tabular-nums">{{ $achievement['year'] }}</span>
                                </div>
                                <h3 class="font-title text-title-lg text-light-on-surface break-words">{{ $cleanIp($achievement['title']) }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant break-words">{{ $cleanIp($achievement['name']) }} &bull; {{ $cleanIp($achievement['unit']) }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 5. PROGRAM STUDI & FASILITAS --}}
    <section id="program-studi" class="bg-light-surface-container-low border-t border-light-outline-variant scroll-mt-24">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-page-margin py-section flex flex-col gap-gutter-xl">
            <div class="flex flex-col gap-gutter-lg">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                    <div class="flex flex-col gap-1">
                        <span class="font-label text-label-sm uppercase text-light-primary">Fakultas &amp; Departemen</span>
                        <h2 class="font-headline text-[28px] leading-[34px] font-semibold md:text-headline-lg text-light-on-surface">Program Studi Unggulan</h2>
                    </div>
                    <a href="{{ route('programs') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:underline self-start sm:self-auto">
                        <span>Lihat Semua Program Studi</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md items-stretch">
                    @foreach ($faculties as $faculty)
                        <article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-2 hover:border-light-primary transition-colors duration-state-change">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-mono-sm text-light-primary">{{ $faculty['count'] }} PROGRAM STUDI</span>
                                <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">{{ $faculty['icon'] }}</span>
                            </div>
                            <h3 class="font-title text-title-lg text-light-on-surface break-words">{{ $faculty['name'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ $faculty['desc'] }}</p>
                            <a href="{{ route('programs') }}#{{ $faculty['slug'] }}" class="mt-2 inline-flex items-center gap-1.5 font-label text-label-sm text-light-primary hover:underline self-start">
                                <span>Daftar Program Studi</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>

            <div id="fasilitas" class="flex flex-col gap-gutter-lg pt-gutter-md scroll-mt-24">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                    <div class="flex flex-col gap-1">
                        <span class="font-label text-label-sm uppercase text-light-primary">Sarana Penunjang</span>
                        <h2 class="font-headline text-[28px] leading-[34px] font-semibold md:text-headline-lg text-light-on-surface">Fasilitas Riset &amp; Kampus</h2>
                    </div>
                    <a href="{{ route('facilities') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:underline self-start sm:self-auto">
                        <span>Jelajahi Fasilitas</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
                    @foreach ($facilities as $facility)
                        <article class="h-full flex flex-col bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg gap-gutter-sm hover:border-light-primary transition-colors duration-state-change">
                            <div class="flex items-center justify-between gap-2">
                                <span class="w-11 h-11 rounded bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $facility['icon'] }}</span>
                                </span>
                                <span class="font-label text-label-sm text-light-primary">{{ $facility['tag'] }}</span>
                            </div>
                            <h3 class="font-title text-title-lg text-light-on-surface break-words">{{ $facility['name'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility['desc'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
