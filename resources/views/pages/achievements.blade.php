<x-layouts.app title="Prestasi" metaDescription="Prestasi mahasiswa dan penghargaan Universitas Republik Indonesia.">
    <x-page-header
        eyebrow="Kebanggaan URI"
        title="Prestasi Mahasiswa & Penghargaan"
        description="Daftar capaian mahasiswa, tim, dan sivitas akademika Universitas Republik Indonesia di berbagai tingkat kompetisi."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Prestasi', 'url' => route('achievements')]]"
    />

    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-6">
        <div class="container-page flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($levels as $level)
                    @php $isActive = $activeLevel === $level; $url = $level === 'Semua' ? route('achievements', array_filter(['q' => $q])) : route('achievements', array_filter(['tingkat' => $level, 'q' => $q])); @endphp
                    <a href="{{ $url }}" class="inline-flex items-center rounded-full px-4 py-2 font-label text-label-lg border transition-colors duration-state-change ease-state-change {{ $isActive ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface-container-lowest text-light-on-surface-variant border-light-outline-variant hover:border-light-primary hover:text-light-primary' }}">
                        {{ $level }}
                    </a>
                @endforeach
            </div>
            <form action="{{ route('achievements') }}" method="GET" class="w-full lg:w-80">
                @if ($activeLevel !== 'Semua')
                    <input type="hidden" name="tingkat" value="{{ $activeLevel }}">
                @endif
                <label class="relative block">
                    <span class="sr-only">Cari prestasi</span>
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-light-on-surface-variant" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari prestasi..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-4 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-1 focus:ring-light-primary" />
                </label>
            </form>
        </div>
    </section>

    <section class="py-section bg-light-surface">
        <div class="container-page">
            @if (count($achievements) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
                    @foreach ($achievements as $item)
                        <article class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant overflow-hidden flex flex-col hover:shadow-sm transition-shadow duration-state-change ease-state-change">
                            <div class="aspect-[4/3] overflow-hidden bg-light-surface-container">
                                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover" loading="lazy">
                            </div>
                            <div class="p-gutter-lg flex flex-col gap-3 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-badge :variant="$item['level'] === 'Internasional' ? 'gold' : 'navy'">{{ $item['level'] }}</x-badge>
                                    <span class="font-label text-label-md text-light-secondary uppercase tracking-wide">{{ $item['category'] }}</span>
                                    <span class="ml-auto font-label text-label-md text-light-on-surface-variant tabular-nums">{{ $item['year'] }}</span>
                                </div>
                                <h3 class="font-title text-title-lg text-light-primary">{{ $item['title'] }}</h3>
                                <p class="text-body-md text-light-on-surface-variant leading-7">{{ $item['desc'] }}</p>
                                <div class="mt-auto pt-gutter-md border-t border-light-outline-variant">
                                    <p class="font-title text-title-md text-light-primary">{{ $item['name'] }}</p>
                                    <p class="text-body-sm text-light-on-surface-variant mt-1">{{ $item['unit'] }}</p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl text-center">
                    <span class="material-symbols-outlined text-[40px] text-light-outline mb-3" aria-hidden="true">emoji_events</span>
                    <h2 class="font-headline text-headline-md text-light-primary">Prestasi tidak ditemukan</h2>
                    <p class="mt-2 text-body-md text-light-on-surface-variant">Coba ubah kata kunci atau pilih tingkat lain.</p>
                    <a href="{{ route('achievements') }}" class="mt-gutter-md inline-flex items-center gap-2 rounded border border-light-outline-variant px-5 py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">Reset filter</a>
                </div>
            @endif

            @if ($achievements->hasPages())
                <div class="mt-gutter-xl">{{ $achievements->links() }}</div>
            @endif
        </div>
    </section>
</x-layouts.app>
