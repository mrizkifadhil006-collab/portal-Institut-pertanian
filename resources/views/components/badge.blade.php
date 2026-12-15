@props(['variant' => 'navy'])

@php
    $classes = match($variant) {
        'gold' => 'bg-light-secondary-container text-light-on-secondary-container',
        'navy' => 'bg-light-primary-fixed text-light-on-primary-fixed',
        'success' => 'bg-success-container text-on-success-container',
        'warning' => 'bg-warning-container text-on-warning-container',
        'error' => 'bg-light-error-container text-light-on-error-container',
        default => 'bg-light-primary-fixed text-light-on-primary-fixed',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-3 py-1 font-label text-label-md $classes"]) }}>{{ $slot }}</span>