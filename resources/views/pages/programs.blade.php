<x-layouts.app title="Program Studi" metaDescription="Daftar fakultas dan program studi Universitas Republik Indonesia.">
    <x-page-header
        eyebrow="Pendidikan"
        title="Fakultas & Program Studi"
        description="Temukan bidang ilmu yang sesuai dengan minat dan cita-cita Anda di 12 fakultas Universitas Republik Indonesia."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Program Studi', 'url' => route('programs')]]"
    />

    <section class="py-section bg-light-surface">
        <div class="container-page">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
                <div>
                    <p class="font-label text-label-md text-light-secondary uppercase tracking-[0.18em] mb-3">Jelajahi Fakultas</p>
                    <h2 class="font-headline text-headline-lg text-light-primary text-balance">Program Pendidikan di URI</h2>
                    <p class="mt-3 text-body-md text-light-on-surface-variant max-w-2xl leading-7">Seluruh program studi dirancang untuk menghasilkan lulusan yang kompeten, berkarakter, dan siap berkontribusi di tingkat nasional maupun global.</p>
                </div>
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md px-gutter-lg py-gutter-md shrink-0">
                    <p class="font-headline text-headline-md text-light-primary tabular-nums">{{ collect($faculties)->sum('count') }}</p>
                    <p class="text-body-sm text-light-on-surface-variant">Total Program Studi</p>
                </div>
            </div>

            <div class="flex flex-col gap-gutter-lg">
                @foreach ($faculties as $faculty)
                    <article id="{{ $faculty['slug'] }}" class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant overflow-hidden scroll-mt-24">
                        <div class="p-gutter-lg md:p-gutter-xl border-b border-light-outline-variant bg-light-surface-container-low/40">
                            <div class="flex flex-col md:flex-row md:items-start gap-gutter-md">
                                <div class="w-14 h-14 rounded bg-light-primary text-light-secondary-container flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[28px]" aria-hidden="true">{{ $faculty['icon'] }}</span>
                                </div>
                                <div class="flex-1">
                                    <div class="flex flex-wrap items-center gap-3 mb-2">
                                        <h3 class="font-headline text-headline-md text-light-primary">{{ $faculty['name'] }}</h3>
                                        <x-badge variant="gold">{{ $faculty['count'] }} Program Studi</x-badge>
                                    </div>
                                    <p class="text-body-md text-light-on-surface-variant leading-7 max-w-3xl">{{ $faculty['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-gutter-lg md:p-gutter-xl">
                            <p class="font-label text-label-md text-light-secondary uppercase tracking-[0.16em] mb-gutter-md">Daftar Program Studi</p>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-gutter-lg gap-y-3">
                                @foreach ($faculty['programs'] as $program)
                                    <li class="flex items-start gap-3 text-body-md text-light-on-surface">
                                        <span class="material-symbols-outlined text-[18px] text-gold-accent mt-0.5 shrink-0" aria-hidden="true">school</span>
                                        <span>{{ $program }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-light-primary text-light-on-primary border-t border-white/10">
        <div class="container-page py-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg">
            <div>
                <h2 class="font-headline text-headline-lg text-white text-balance">Butuh informasi lebih lanjut?</h2>
                <p class="mt-3 text-body-md text-light-primary-fixed/90 max-w-2xl">Tim admisi URI siap membantu Anda memilih program studi yang tepat dan menjawab pertanyaan seputar pendaftaran.</p>
            </div>
            <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 rounded bg-light-secondary-container text-light-on-secondary-container px-6 py-3 font-label text-label-lg hover:bg-gold-accent transition-colors duration-state-change ease-state-change shrink-0">
                <span>Kenali URI Lebih Dekat</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </section>
</x-layouts.app>
