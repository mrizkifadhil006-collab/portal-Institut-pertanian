<x-layouts.app title="Fasilitas" metaDescription="Fasilitas kampus Universitas Republik Indonesia untuk mendukung pembelajaran, riset, dan kehidupan mahasiswa.">
    <x-page-header
        eyebrow="Lingkungan Kampus"
        title="Fasilitas Kampus Terpadu"
        description="Lingkungan kampus yang modern dan nyaman untuk mendukung kegiatan akademik, riset, kreativitas, serta pengembangan diri mahasiswa."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Fasilitas', 'url' => route('facilities')]]"
    />

    <section class="py-section bg-light-surface">
        <div class="container-page">
            <div class="mb-gutter-xl max-w-3xl">
                <p class="font-label text-label-md text-light-secondary uppercase tracking-[0.18em] mb-3">Sarana & Prasarana</p>
                <h2 class="font-headline text-headline-lg text-light-primary text-balance">Fasilitas untuk Mendukung Keunggulan</h2>
                <p class="mt-3 text-body-md text-light-on-surface-variant leading-7">Universitas Republik Indonesia menyediakan berbagai fasilitas yang dirancang untuk menciptakan pengalaman belajar yang berkualitas, kolaboratif, dan berorientasi pada masa depan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
                @foreach ($facilities as $facility)
                    <article class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant overflow-hidden flex flex-col hover:shadow-sm transition-shadow duration-state-change ease-state-change">
                        <div class="aspect-[4/3] overflow-hidden bg-light-surface-container">
                            <img src="{{ $facility['image'] }}" alt="{{ $facility['name'] }}" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="p-gutter-lg flex flex-col gap-3 flex-1">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2 text-light-secondary">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $facility['icon'] }}</span>
                                    <span class="font-label text-label-md uppercase tracking-wide">{{ $facility['tag'] }}</span>
                                </div>
                            </div>
                            <h3 class="font-title text-title-lg text-light-primary">{{ $facility['name'] }}</h3>
                            <p class="text-body-md text-light-on-surface-variant leading-7">{{ $facility['desc'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-section bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="container-page">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-5">
                    <p class="font-label text-label-md text-light-secondary uppercase tracking-[0.18em] mb-3">Kehidupan Kampus</p>
                    <h2 class="font-headline text-headline-lg text-light-primary text-balance">Lingkungan yang Mendukung Tumbuh dan Berkarya</h2>
                    <p class="mt-gutter-md text-body-md text-light-on-surface-variant leading-7">Dari ruang belajar hingga ruang kolaborasi, setiap fasilitas di URI dirancang untuk mendorong interaksi, kreativitas, dan prestasi sivitas akademika.</p>
                    <ul class="mt-gutter-lg flex flex-col gap-3">
                        @foreach (['Akses perpustakaan digital dan ruang baca nyaman', 'Laboratorium modern untuk riset dan praktikum', 'Ruang kegiatan mahasiswa dan pusat konvensi', 'Fasilitas olahraga dan hunian kampus yang aman'] as $point)
                            <li class="flex items-start gap-3 text-body-md text-light-on-surface">
                                <span class="material-symbols-outlined text-[18px] text-gold-accent mt-0.5" aria-hidden="true">check_circle</span>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="lg:col-span-7 grid grid-cols-2 gap-gutter-md">
                    <div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container">
                        <img src="{{ asset('images/campus-library.svg') }}" alt="Perpustakaan Pusat URI" class="w-full h-full object-cover aspect-[4/5]" loading="lazy">
                    </div>
                    <div class="flex flex-col gap-gutter-md">
                        <div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container">
                            <img src="{{ asset('images/campus-auditorium.svg') }}" alt="Balairung dan Pusat Konvensi URI" class="w-full h-full object-cover aspect-[4/3]" loading="lazy">
                        </div>
                        <div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container">
                            <img src="{{ asset('images/campus-sports.svg') }}" alt="Kompleks Olahraga Mahasiswa URI" class="w-full h-full object-cover aspect-[4/3]" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
