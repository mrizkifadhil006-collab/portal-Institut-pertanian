<x-layouts.app title="Beranda" metaDescription="Portal resmi Universitas Republik Indonesia - pendidikan bermutu, riset berdampak, dan pengabdian bagi kemajuan bangsa.">
    {{-- 1. HERO SLIDER --}}
    <section class="relative bg-light-primary text-light-on-primary overflow-hidden" x-data="{ active: 0, total: {{ count($slides) }}, timer: null, start(){ this.stop(); this.timer = setInterval(() => this.next(), 6000); }, stop(){ if(this.timer){ clearInterval(this.timer); this.timer = null; } }, next(){ this.active = (this.active + 1) % this.total; }, prev(){ this.active = (this.active - 1 + this.total) % this.total; }, go(i){ this.active = i; this.start(); } }" x-init="start()">
        <div class="relative min-h-[560px] md:min-h-[640px]">
            @foreach ($slides as $i => $slide)
                <div x-show="active === {{ $i }}" x-transition:enter="transition ease-surface-enter duration-surface-enter" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-surface-exit duration-surface-exit" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0" @if($i !== 0) style="display:none;" @endif>
                    <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}" class="absolute inset-0 w-full h-full object-cover" @if($i === 0) fetchpriority="high" @else loading="lazy" @endif>
                    <div class="absolute inset-0 bg-gradient-to-r from-light-primary/95 via-light-primary/80 to-light-primary/35"></div>
                    <div class="relative container-page h-full min-h-[560px] md:min-h-[640px] flex items-center py-16">
                        <div class="max-w-3xl">
                            <p class="inline-flex items-center gap-2 font-label text-label-md text-light-secondary-container uppercase tracking-[0.18em] mb-gutter-md">
                                <span class="w-8 h-px bg-gold-accent" aria-hidden="true"></span>
                                <span>{{ $slide['eyebrow'] }}</span>
                            </p>
                            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-white text-balance">{{ $slide['title'] }}</h1>
                            <p class="mt-gutter-lg text-body-lg text-light-primary-fixed/92 max-w-2xl leading-8">{{ $slide['desc'] }}</p>
                            <div class="mt-gutter-xl flex flex-wrap items-center gap-gutter-md">
                                <a href="{{ $slide['primary']['url'] }}" class="inline-flex items-center gap-2 rounded bg-light-secondary-container text-light-on-secondary-container px-6 py-3 font-label text-label-lg hover:bg-gold-accent transition-colors duration-state-change ease-state-change">
                                    <span>{{ $slide['primary']['label'] }}</span>
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                                </a>
                                <a href="{{ $slide['secondary']['url'] }}" class="inline-flex items-center gap-2 rounded border border-white/35 text-white px-6 py-3 font-label text-label-lg hover:bg-white/10 transition-colors duration-state-change ease-state-change">
                                    <span>{{ $slide['secondary']['label'] }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="absolute bottom-0 left-0 right-0 z-10">
            <div class="container-page pb-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    @foreach ($slides as $i => $slide)
                        <button type="button" @click="go({{ $i }})" class="h-2.5 rounded-full transition-all duration-state-change ease-state-change" :class="active === {{ $i }} ? 'w-8 bg-light-secondary-container' : 'w-2.5 bg-white/40 hover:bg-white/70'" aria-label="Slide {{ $i + 1 }}" :aria-current="active === {{ $i }} ? 'true' : 'false'"></button>
                    @endforeach
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="prev(); start()" class="w-10 h-10 rounded border border-white/30 text-white inline-flex items-center justify-center hover:bg-white/10 transition-colors duration-state-change ease-state-change" aria-label="Slide sebelumnya">
                        <span class="material-symbols-outlined" aria-hidden="true">chevron_left</span>
                    </button>
                    <button type="button" @click="next(); start()" class="w-10 h-10 rounded border border-white/30 text-white inline-flex items-center justify-center hover:bg-white/10 transition-colors duration-state-change ease-state-change" aria-label="Slide berikutnya">
                        <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- STATS STRIP --}}
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="container-page py-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
                @foreach ($stats as $stat)
                    <div class="flex items-start gap-4">
                        <div class="w-1 self-stretch bg-gold-accent/70 rounded-full shrink-0"></div>
                        <div>
                            <p class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stat['value'] }}</p>
                            <p class="font-title text-title-md text-light-on-surface mt-1">{{ $stat['label'] }}</p>
                            <p class="text-body-sm text-light-on-surface-variant mt-1">{{ $stat['note'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 2. SAMBUTAN PIMPINAN + PENGUMUMAN --}}
    <section class="py-section bg-light-surface">
        <div class="container-page">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div class="lg:col-span-7">
                    <p class="font-label text-label-md text-light-secondary uppercase tracking-[0.18em] mb-3">Sambutan Pimpinan Universitas</p>
                    <h2 class="font-headline text-headline-lg text-light-primary text-balance">Membangun Generasi Unggul untuk Indonesia</h2>
                    <div class="mt-gutter-lg flex flex-col md:flex-row gap-gutter-lg">
                        <div class="md:w-56 shrink-0">
                            <div class="aspect-[4/5] rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                                <img src="{{ $leader['photo'] }}" alt="{{ $leader['name'] }}" class="w-full h-full object-cover" loading="lazy">
                            </div>
                            <div class="mt-4">
                                <p class="font-title text-title-md text-light-primary">{{ $leader['name'] }}</p>
                                <p class="text-body-sm text-light-on-surface-variant mt-1">{{ $leader['role'] }}</p>
                            </div>
                        </div>
                        <div class="flex-1">
                            <div class="text-gold-accent mb-3" aria-hidden="true">
                                <span class="material-symbols-outlined text-[40px]">format_quote</span>
                            </div>
                            <p class="font-display text-[22px] leading-9 text-light-on-surface">{{ $leader['quote'] }}</p>
                            <p class="mt-gutter-md text-body-md text-light-on-surface-variant leading-7">{{ $leader['message'] }}</p>
                            <a href="{{ route('profile') }}" class="mt-gutter-lg inline-flex items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary px-5 py-2.5 font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                                <span>Profil Pimpinan</span>
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant p-gutter-lg">
                        <div class="flex items-center justify-between gap-4 mb-gutter-md">
                            <div>
                                <p class="font-label text-label-md text-light-secondary uppercase tracking-[0.18em] mb-1">Informasi Kampus</p>
                                <h3 class="font-headline text-headline-md text-light-primary">Pengumuman</h3>
                            </div>
                            <span class="w-10 h-10 rounded bg-light-primary flex items-center justify-center text-light-secondary-container shrink-0">
                                <span class="material-symbols-outlined" aria-hidden="true">campaign</span>
                            </span>
                        </div>
                        <div class="divide-y divide-light-outline-variant">
                            @foreach ($announcements as $item)
                                <article class="py-gutter-md first:pt-0 last:pb-0">
                                    <p class="font-label text-label-md text-light-secondary tabular-nums mb-1">{{ $item['date'] }}</p>
                                    <h4 class="font-title text-title-md text-light-on-surface">{{ $item['title'] }}</h4>
                                    <p class="mt-1 text-body-sm text-light-on-surface-variant leading-6">{{ $item['desc'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- 3. BERITA TERKINI --}}
    <section class="py-section bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="container-page">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
                <x-section-heading eyebrow="Kabar Kampus" title="Berita Terkini" description="Informasi terbaru seputar kegiatan akademik, riset, dan kemahasiswaan Universitas Republik Indonesia." />
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change ease-state-change shrink-0">
                    <span>Lihat semua berita</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
                @foreach ($latestNews as $item)
                    <x-news-card :item="$item" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. PRESTASI UNGGULAN --}}
    <section class="py-section bg-light-primary text-light-on-primary">
        <div class="container-page">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
                <x-section-heading eyebrow="Kebanggaan URI" title="Prestasi Mahasiswa & Penghargaan" description="Capaian membanggakan sivitas akademika URI di tingkat wilayah, nasional, hingga internasional." :dark="true" />
                <a href="{{ route('achievements') }}" class="inline-flex items-center gap-2 rounded border border-white/30 text-white px-5 py-2.5 font-label text-label-lg hover:bg-white/10 transition-colors duration-state-change ease-state-change shrink-0">
                    <span>Lihat semua prestasi</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
                @foreach ($achievements as $achievement)
                    <article class="bg-light-primary-container/70 border border-white/10 rounded-md overflow-hidden flex flex-col hover:border-gold-accent/60 transition-colors duration-state-change ease-state-change">
                        <div class="aspect-[4/3] overflow-hidden bg-light-primary-container">
                            <img src="{{ $achievement['image'] }}" alt="{{ $achievement['title'] }}" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="p-gutter-lg flex flex-col gap-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-badge variant="gold">{{ $achievement['level'] }}</x-badge>
                                <span class="font-label text-label-md text-light-primary-fixed tabular-nums">{{ $achievement['year'] }}</span>
                            </div>
                            <h3 class="font-title text-title-lg text-white">{{ $achievement['title'] }}</h3>
                            <p class="text-body-sm text-light-primary-fixed/85">{{ $achievement['name'] }} &bull; {{ $achievement['unit'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. FAKULTAS & PROGRAM STUDI --}}
    <section class="py-section bg-light-surface">
        <div class="container-page">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
                <x-section-heading eyebrow="Pendidikan" title="Fakultas & Program Studi" description="Beragam pilihan bidang ilmu untuk mengembangkan potensi dan masa depan Anda." />
                <a href="{{ route('programs') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change ease-state-change shrink-0">
                    <span>Lihat semua program studi</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
                @foreach ($faculties as $faculty)
                    <article class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant p-gutter-lg flex flex-col hover:shadow-sm transition-shadow duration-state-change ease-state-change">
                        <div class="flex items-start justify-between gap-4 mb-gutter-md">
                            <div class="w-12 h-12 rounded bg-light-primary flex items-center justify-center text-light-secondary-container shrink-0">
                                <span class="material-symbols-outlined" aria-hidden="true">{{ $faculty['icon'] }}</span>
                            </div>
                            <span class="font-label text-label-md text-light-secondary tabular-nums">{{ $faculty['count'] }} Program Studi</span>
                        </div>
                        <h3 class="font-title text-title-lg text-light-primary">{{ $faculty['name'] }}</h3>
                        <p class="mt-2 text-body-md text-light-on-surface-variant leading-7 flex-1">{{ $faculty['desc'] }}</p>
                        <div class="mt-gutter-lg pt-gutter-md border-t border-light-outline-variant">
                            <a href="{{ route('programs') }}#{{ $faculty['slug'] }}" class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change ease-state-change">
                                <span>Lihat program</span>
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. FASILITAS KAMPUS --}}
    <section class="py-section bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="container-page">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
                <x-section-heading eyebrow="Lingkungan Kampus" title="Fasilitas Kampus Terpadu" description="Fasilitas modern yang mendukung pembelajaran, riset, dan kehidupan mahasiswa yang produktif." />
                <a href="{{ route('facilities') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change ease-state-change shrink-0">
                    <span>Jelajahi fasilitas</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
                @foreach ($facilities as $facility)
                    <article class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant overflow-hidden flex flex-col">
                        <div class="aspect-[4/3] overflow-hidden bg-light-surface-container">
                            <img src="{{ $facility['image'] }}" alt="{{ $facility['name'] }}" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="p-gutter-lg flex flex-col gap-2">
                            <div class="flex items-center gap-2 text-light-secondary">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $facility['icon'] }}</span>
                                <span class="font-label text-label-md uppercase tracking-wide">{{ $facility['tag'] }}</span>
                            </div>
                            <h3 class="font-title text-title-lg text-light-primary">{{ $facility['name'] }}</h3>
                            <p class="text-body-sm text-light-on-surface-variant leading-6">{{ $facility['desc'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. TESTIMONI --}}
    <section class="py-section bg-light-surface">
        <div class="container-page">
            <div class="mb-gutter-xl">
                <x-section-heading eyebrow="Suara Sivitas & Mitra" title="Apa Kata Mereka" description="Pengalaman mahasiswa, alumni, dan mitra yang tumbuh bersama Universitas Republik Indonesia." align="center" />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
                @foreach ($testimonials as $item)
                    <article class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant p-gutter-lg flex flex-col">
                        <span class="material-symbols-outlined text-[36px] text-gold-accent mb-3" aria-hidden="true">format_quote</span>
                        <p class="text-body-md text-light-on-surface leading-7 flex-1">“{{ $item['quote'] }}”</p>
                        <div class="mt-gutter-lg pt-gutter-md border-t border-light-outline-variant flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-light-primary text-light-secondary-container flex items-center justify-center font-label text-label-lg shrink-0">
                                {{ $item['avatar'] }}
                            </div>
                            <div>
                                <p class="font-title text-title-md text-light-primary">{{ $item['name'] }}</p>
                                <p class="text-body-sm text-light-on-surface-variant">{{ $item['role'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-light-primary-container text-light-on-primary border-t border-white/10">
        <div class="container-page py-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg">
            <div>
                <p class="font-label text-label-md text-light-secondary-container uppercase tracking-[0.18em] mb-2">Bergabung Bersama URI</p>
                <h2 class="font-headline text-headline-lg text-white text-balance">Mulai Langkah Akademik Anda di Universitas Republik Indonesia</h2>
                <p class="mt-3 text-body-md text-light-primary-fixed/90 max-w-2xl">Temukan program studi yang sesuai minat Anda dan jadilah bagian dari komunitas akademik yang unggul dan berintegritas.</p>
            </div>
            <div class="flex flex-wrap gap-gutter-sm shrink-0">
                <a href="{{ route('programs') }}" class="inline-flex items-center gap-2 rounded bg-light-secondary-container text-light-on-secondary-container px-6 py-3 font-label text-label-lg hover:bg-gold-accent transition-colors duration-state-change ease-state-change">
                    <span>Jelajahi Program Studi</span>
                </a>
                <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 rounded border border-white/30 text-white px-6 py-3 font-label text-label-lg hover:bg-white/10 transition-colors duration-state-change ease-state-change">
                    <span>Tentang URI</span>
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
