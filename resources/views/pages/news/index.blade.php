<x-layouts.app title="Berita" metaDescription="Berita dan liputan kegiatan Universitas Republik Indonesia.">
    <x-page-header
        eyebrow="Kabar Kampus"
        title="Berita & Liputan Universitas"
        description="Ikuti perkembangan terbaru kegiatan akademik, riset, kemahasiswaan, dan kerja sama Universitas Republik Indonesia."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Berita', 'url' => route('news.index')]]"
    />

    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-6">
        <div class="container-page flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
            <div class="flex flex-wrap items-center gap-2">
                @php $allCategories = array_merge(['Semua'], $categories); @endphp
                @foreach ($allCategories as $cat)
                    @php $isActive = $activeCategory === $cat; $url = $cat === 'Semua' ? route('news.index', array_filter(['q' => $q])) : route('news.index', array_filter(['kategori' => $cat, 'q' => $q])); @endphp
                    <a href="{{ $url }}" class="inline-flex items-center rounded-full px-4 py-2 font-label text-label-lg border transition-colors duration-state-change ease-state-change {{ $isActive ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface-container-lowest text-light-on-surface-variant border-light-outline-variant hover:border-light-primary hover:text-light-primary' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
            <form action="{{ route('news.index') }}" method="GET" class="w-full lg:w-80">
                @if ($activeCategory !== 'Semua')
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                <label class="relative block">
                    <span class="sr-only">Cari berita</span>
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-light-on-surface-variant" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari berita..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-4 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-1 focus:ring-light-primary" />
                </label>
            </form>
        </div>
    </section>

    <section class="py-section bg-light-surface">
        <div class="container-page flex flex-col gap-gutter-xl">
            @if ($featured)
                <x-news-card :item="$featured" :featured="true" />
            @endif

            @if (count($news) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
                    @foreach ($news as $item)
                        <x-news-card :item="$item" />
                    @endforeach
                </div>
            @elseif (!$featured)
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl text-center">
                    <span class="material-symbols-outlined text-[40px] text-light-outline mb-3" aria-hidden="true">newspaper</span>
                    <h2 class="font-headline text-headline-md text-light-primary">Berita tidak ditemukan</h2>
                    <p class="mt-2 text-body-md text-light-on-surface-variant">Coba ubah kata kunci atau pilih kategori lain.</p>
                    <a href="{{ route('news.index') }}" class="mt-gutter-md inline-flex items-center gap-2 rounded border border-light-outline-variant px-5 py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">Reset filter</a>
                </div>
            @endif

            @if ($news->hasPages())
                <div class="mt-gutter-xl">{{ $news->links() }}</div>
            @endif
        </div>
    </section>
</x-layouts.app>
