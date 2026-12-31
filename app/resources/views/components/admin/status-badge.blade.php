@props(['variant' => 'neutral'])

@php
    $classes = match ($variant) {
        'success' => 'border-success/25 bg-success/10 text-success',
        'primary' => 'border-light-primary bg-light-primary text-light-on-primary',
        'warning' => 'border-warning/25 bg-warning/10 text-warning',
        'danger' => 'border-red-200 bg-red-50 text-red-800',
        default => 'border-light-outline-variant bg-light-surface-container text-light-on-surface-variant',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded-full border px-gutter-sm py-0.5 font-label text-label-sm {$classes}"]) }}>
    {{ $slot }}
</span>
