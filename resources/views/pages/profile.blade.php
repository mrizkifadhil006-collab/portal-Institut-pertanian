<x-layouts.app title="Profil" metaDescription="Profil Universitas Republik Indonesia: sejarah, visi, misi, nilai, dan pimpinan universitas.">
    <x-page-header
        eyebrow="Tentang Universitas"
        title="Profil Universitas Republik Indonesia"
        description="Mengenal lebih dekat Universitas Republik Indonesia sebagai perguruan tinggi yang berkomitmen pada keunggulan, integritas, dan pengabdian bagi bangsa."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Profil', 'url' => route('profile')]]"
    />

    <section class="py-section bg-light-surface">
        <div class="container-page">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div class="lg:col-span-7">
                    <p class="font-label text-label-md text-light-secondary uppercase tracking-[0.18em] mb-3">Tentang URI</p>
                    <h2 class="font-headline text-headline-lg text-light-primary text-balance">Universitas yang Tumbuh Bersama Bangsa</h2>
                    <div class="mt-gutter-lg space-y-4 text-body-lg text-light-on-surface leading-8">
                        <p>Universitas Republik Indonesia (URI) adalah perguruan tinggi yang berdedikasi untuk menyelenggarakan pendidikan bermutu, mengembangkan riset yang berdampak, dan menjalankan pengabdian kepada masyarakat yang bermakna. Dengan semangat kebangsaan dan wawasan global, URI hadir sebagai ruang tumbuh bagi generasi pemimpin masa depan.</p>
                        <p>Melalui 12 fakultas dan {{ collect($stats)->firstWhere('label','Program Studi')['value'] ?? '86' }} program studi terakreditasi, URI memadukan kekuatan ilmu pengetahuan, teknologi, dan nilai-nilai kemanusiaan. Kami percaya bahwa pendidikan tinggi harus mampu menjawab tantangan zaman sekaligus menjaga akar nilai integritas dan keadilan.</p>
                        <p>Kampus URI dirancang sebagai ekosistem akademik yang kolaboratif: ruang kelas yang inspiratif, laboratorium riset terpadu, perpustakaan modern, hingga fasilitas kemahasiswaan yang mendukung pengembangan potensi secara utuh.</p>
                    </div>
                </div>
                <div class="lg:col-span-5">
                    <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                        <img src="{{ asset('images/campus-building.svg') }}" alt="Gedung kampus Universitas Republik Indonesia" class="w-full h-full object-cover aspect-[4/3]" loading="lazy">
                    </div>
                    <div class="grid grid-cols-2 gap-gutter-md mt-gutter-md">
                        @foreach (array_slice($stats, 0, 4) as $stat)
                            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md">
                                <p class="font-headline text-headline-md text-light-primary tabular-nums">{{ $stat['value'] }}</p>
                                <p class="text-body-sm text-light-on-surface-variant mt-1">{{ $stat['label'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-section bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="container-page">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-xl">
                <div class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant p-gutter-xl">
                    <div class="w-12 h-12 rounded bg-light-primary flex items-center justify-center text-light-secondary-container mb-gutter-md">
                        <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                    </div>
                    <p class="font-label text-label-md text-light-secondary uppercase tracking-[0.18em] mb-2">Arah & Tujuan</p>
                    <h2 class="font-headline text-headline-lg text-light-primary mb-gutter-md">Visi</h2>
                    <p class="text-body-lg text-light-on-surface leading-8">Menjadi universitas unggul yang berintegritas, inovatif, dan berdaya saing global dalam pengembangan ilmu pengetahuan, teknologi, dan seni demi kemajuan bangsa.</p>
                </div>
                <div class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant p-gutter-xl">
                    <div class="w-12 h-12 rounded bg-light-primary flex items-center justify-center text-light-secondary-container mb-gutter-md">
                        <span class="material-symbols-outlined" aria-hidden="true">flag</span>
                    </div>
                    <p class="font-label text-label-md text-light-secondary uppercase tracking-[0.18em] mb-2">Komitmen Kami</p>
                    <h2 class="font-headline text-headline-lg text-light-primary mb-gutter-md">Misi</h2>
                    <ul class="flex flex-col gap-3">
                        @foreach ($missions as $mission)
                            <li class="flex items-start gap-3 text-body-md text-light-on-surface leading-7">
                                <span class="material-symbols-outlined text-[18px] text-gold-accent mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                                <span>{{ $mission }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="py-section bg-light-surface">
        <div class="container-page">
            <div class="mb-gutter-xl">
                <x-section-heading eyebrow="Nilai-Nilai" title="Nilai yang Kami Junjung" description="Nilai-nilai ini menjadi landasan seluruh sivitas akademika URI dalam berkarya dan mengabdi." align="center" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
                @foreach ($values as $value)
                    <article class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant p-gutter-lg text-center">
                        <div class="w-14 h-14 rounded-full bg-light-primary text-light-secondary-container flex items-center justify-center mx-auto mb-gutter-md">
                            <span class="material-symbols-outlined text-[28px]" aria-hidden="true">{{ $value['icon'] }}</span>
                        </div>
                        <h3 class="font-title text-title-lg text-light-primary">{{ $value['title'] }}</h3>
                        <p class="mt-2 text-body-md text-light-on-surface-variant leading-7">{{ $value['desc'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-section bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="container-page">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-4">
                    <div class="aspect-[4/5] rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest max-w-sm mx-auto">
                        <img src="{{ $leader['photo'] }}" alt="{{ $leader['name'] }}" class="w-full h-full object-cover" loading="lazy">
                    </div>
                </div>
                <div class="lg:col-span-8">
                    <p class="font-label text-label-md text-light-secondary uppercase tracking-[0.18em] mb-3">Pimpinan Universitas</p>
                    <h2 class="font-headline text-headline-lg text-light-primary text-balance mb-1">{{ $leader['name'] }}</h2>
                    <p class="text-body-md text-light-secondary font-label mb-gutter-lg">{{ $leader['role'] }}</p>
                    <div class="text-gold-accent mb-3" aria-hidden="true"><span class="material-symbols-outlined text-[40px]">format_quote</span></div>
                    <p class="font-display text-[22px] leading-9 text-light-on-surface">{{ $leader['quote'] }}</p>
                    <p class="mt-gutter-md text-body-md text-light-on-surface-variant leading-7">{{ $leader['message'] }}</p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
