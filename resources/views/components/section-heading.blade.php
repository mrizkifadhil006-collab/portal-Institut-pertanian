@props(['eyebrow' => null, 'title', 'description' => null, 'align' => 'left', 'dark' => false])

@php
    $alignClass = $align === 'center' ? 'text-center items-center' : 'text-left items-start';
    $titleColor = $dark ? 'text-white' : 'text-light-primary';
    $descColor = $dark ? 'text-light-primary-fixed/90' : 'text-light-on-surface-variant';
    $eyebrowColor = $dark ? 'text-light-secondary-container' : 'text-light-secondary';
@endphp

<div class="flex flex-col gap-3 {{ $alignClass }}">
    @if ($eyebrow)
        <p class="font-label text-label-md {{ $eyebrowColor }} uppercase tracking-[0.18em]">{{ $eyebrow }}</p>
    @endif
    <h2 class="font-headline text-headline-lg {{ $titleColor }} text-balance">{{ $title }}</h2>
    @if ($description)
        <p class="text-body-md {{ $descColor }} max-w-2xl leading-7 {{ $align === 'center' ? 'mx-auto' : '' }}">{{ $description }}</p>
    @endif
    @if (trim($slot))
        <div class="mt-2">{{ $slot }}</div>
    @endif
</div>