@props(['variant' => 'category'])

@php
    $variants = [
        'category' => 'bg-light-secondary-container text-light-on-secondary-container',
        'status' => 'bg-light-secondary-container text-light-on-secondary-container',
        'sample' => 'bg-light-surface-container text-light-on-surface-variant border border-light-outline-variant',
        'accent' => 'bg-light-surface-container-lowest text-accent border border-accent/40',
    ];

    $classes = $variants[$variant] ?? $variants['category'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full font-label text-label-sm {$classes}"]) }}>
    {{ $slot }}
</span>
