@props(['item', 'featured' => false])

@if ($featured)
    <a href="{{ route('news.show', $item['slug']) }}" class="group grid grid-cols-1 lg:grid-cols-12 bg-light-surface-container-lowest rounded-lg border border-light-outline-variant overflow-hidden hover:shadow-md hover:border-light-primary transition-all duration-state-change ease-state-change">
        <div class="lg:col-span-7 aspect-[16/10] lg:aspect-auto overflow-hidden bg-light-surface-container">
            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-surface-enter ease-surface-enter" loading="lazy">
        </div>
        <div class="lg:col-span-5 p-gutter-lg lg:p-gutter-xl flex flex-col justify-center">
            <div class="flex flex-wrap items-center gap-3 mb-gutter-md">
                <x-badge variant="gold">Berita Utama</x-badge>
                <span class="font-label text-label-md text-light-secondary uppercase tracking-wide">{{ $item['category'] }}</span>
            </div>
            <h2 class="font-headline text-headline-lg text-light-primary group-hover:underline text-balance">{{ $item['title'] }}</h2>
            <p class="mt-gutter-md text-body-md text-light-on-surface-variant leading-7">{{ $item['excerpt'] }}</p>
            <div class="mt-gutter-lg flex items-center justify-between gap-4 text-body-sm text-light-on-surface-variant">
                <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_today</span><span class="tabular-nums">{{ $item['date'] }}</span></span>
                <span class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary">Baca selengkapnya <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span></span>
            </div>
        </div>
    </a>
@else
    <a href="{{ route('news.show', $item['slug']) }}" class="group bg-light-surface-container-lowest rounded-md border border-light-outline-variant overflow-hidden flex flex-col hover:shadow-md hover:border-light-primary transition-all duration-state-change ease-state-change">
        <div class="aspect-video overflow-hidden bg-light-surface-container">
            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-surface-enter ease-surface-enter" loading="lazy">
        </div>
        <div class="p-gutter-lg flex flex-col gap-3 flex-1">
            <div class="flex flex-wrap items-center gap-3">
                <span class="font-label text-label-md text-light-secondary uppercase tracking-wide">{{ $item['category'] }}</span>
                <span class="text-light-outline-variant" aria-hidden="true">?</span>
                <span class="text-body-sm text-light-on-surface-variant tabular-nums">{{ $item['date'] }}</span>
            </div>
            <h3 class="font-title text-title-lg text-light-primary group-hover:underline text-balance">{{ $item['title'] }}</h3>
            <p class="text-body-md text-light-on-surface-variant leading-7">{{ $item['excerpt'] }}</p>
            <span class="mt-auto pt-2 inline-flex items-center gap-1 font-label text-label-lg text-light-primary">Baca selengkapnya <span class="material-symbols-outlined text-[18px] transition-transform duration-state-change ease-state-change group-hover:translate-x-1" aria-hidden="true">arrow_forward</span></span>
        </div>
    </a>
@endif
