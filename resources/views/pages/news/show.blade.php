<x-layouts.app :title="$article['title']" :metaDescription="$article['excerpt']">
    <section class="bg-light-surface border-b border-light-outline-variant">
        <div class="container-page py-8 md:py-10">
            <nav aria-label="Breadcrumb" class="mb-gutter-md">
                <ol class="flex flex-wrap items-center gap-2 text-body-sm text-light-on-surface-variant">
                    <li><a href="{{ route('home') }}" class="hover:text-light-primary transition-colors duration-state-change ease-state-change">Beranda</a></li>
                    <li aria-hidden="true" class="text-light-outline">/</li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-light-primary transition-colors duration-state-change ease-state-change">Berita</a></li>
                    <li aria-hidden="true" class="text-light-outline">/</li>
                    <li aria-current="page" class="text-light-primary font-label">{{ $article['category'] }}</li>
                </ol>
            </nav>
            <div class="max-w-4xl">
                <div class="flex flex-wrap items-center gap-3 mb-gutter-md">
                    <x-badge variant="gold">{{ $article['category'] }}</x-badge>
                    <span class="inline-flex items-center gap-2 text-body-sm text-light-on-surface-variant">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_today</span>
                        <span class="tabular-nums">{{ $article['date'] }}</span>
                    </span>
                    <span class="inline-flex items-center gap-2 text-body-sm text-light-on-surface-variant">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">person</span>
                        <span>{{ $article['author'] }}</span>
                    </span>
                </div>
                <h1 class="font-display text-display-md-mobile md:text-display-md text-light-primary text-balance">{{ $article['title'] }}</h1>
                <p class="mt-gutter-md text-body-lg text-light-on-surface-variant leading-8 max-w-3xl">{{ $article['excerpt'] }}</p>
            </div>
        </div>
    </section>

    <section class="py-section bg-light-surface">
        <div class="container-page">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <article class="lg:col-span-8">
                    <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container mb-gutter-xl">
                        <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" class="w-full h-full object-cover aspect-[16/9]">
                    </div>
                    <div class="space-y-6 text-body-lg text-light-on-surface leading-8">
                        @foreach ($article['body'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                    <div class="mt-gutter-xl pt-gutter-lg border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-light-primary text-light-secondary-container flex items-center justify-center font-label text-label-lg">HU</div>
                            <div>
                                <p class="font-title text-title-md text-light-primary">{{ $article['author'] }}</p>
                                <p class="text-body-sm text-light-on-surface-variant">Universitas Republik Indonesia</p>
                            </div>
                        </div>
                        <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change ease-state-change">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke daftar berita</span>
                        </a>
                    </div>
                </article>

                <aside class="lg:col-span-4">
                    <div class="bg-light-surface-container-lowest rounded-md border border-light-outline-variant p-gutter-lg sticky top-24">
                        <h2 class="font-headline text-headline-md text-light-primary border-b border-light-outline-variant pb-gutter-sm mb-gutter-md">Berita Terkait</h2>
                        <div class="flex flex-col gap-gutter-md">
                            @foreach ($related as $item)
                                <a href="{{ route('news.show', $item['slug']) }}" class="group flex gap-4">
                                    <div class="w-24 h-20 rounded overflow-hidden border border-light-outline-variant bg-light-surface-container shrink-0">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover" loading="lazy">
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-label text-label-md text-light-secondary uppercase tracking-wide mb-1">{{ $item['category'] }}</p>
                                        <h3 class="font-title text-title-md text-light-primary group-hover:underline leading-6 line-clamp-3">{{ $item['title'] }}</h3>
                                        <p class="mt-1 text-body-sm text-light-on-surface-variant tabular-nums">{{ $item['date'] }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <a href="{{ route('news.index') }}" class="mt-gutter-lg inline-flex items-center gap-2 font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change ease-state-change">
                            <span>Lihat semua berita</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.app>
