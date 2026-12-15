@props(['eyebrow' => null, 'title', 'description' => null, 'breadcrumbs' => []])

<section class="bg-light-primary text-light-on-primary border-b-4 border-gold-accent">
    <div class="container-page py-10 md:py-12">
        @if (!empty($breadcrumbs))
            <nav aria-label="Breadcrumb" class="mb-gutter-md">
                <ol class="flex flex-wrap items-center gap-2 text-body-sm text-light-primary-fixed/85">
                    @foreach ($breadcrumbs as $i => $crumb)
                        @if (!$loop->last)
                            <li><a href="{{ $crumb['url'] }}" class="hover:text-light-secondary-container transition-colors duration-state-change ease-state-change">{{ $crumb['label'] }}</a></li>
                            <li aria-hidden="true" class="text-gold-accent/70">/</li>
                        @else
                            <li aria-current="page" class="text-light-secondary-container">{{ $crumb['label'] }}</li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif
        @if ($eyebrow)
            <p class="font-label text-label-md text-light-secondary-container uppercase tracking-[0.18em] mb-3">{{ $eyebrow }}</p>
        @endif
        <h1 class="font-display text-display-md-mobile md:text-display-md text-white text-balance max-w-4xl">{{ $title }}</h1>
        @if ($description)
            <p class="mt-gutter-md text-body-lg text-light-primary-fixed/90 max-w-3xl leading-7">{{ $description }}</p>
        @endif
        @if (trim($slot))
            <div class="mt-gutter-lg">{{ $slot }}</div>
        @endif
    </div>
</section>