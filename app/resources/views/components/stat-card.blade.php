@props(['value', 'label', 'size' => 'md', 'tone' => 'white'])

@php
    $valueSize = match ($size) {
        'sm' => 'text-headline-md',
        'compact' => 'text-headline-lg-mobile',
        default => 'text-headline-lg',
    };

    $boxTone = match ($tone) {
        'low' => 'bg-light-surface-container-low',
        'dark' => 'bg-light-primary-container',
        default => 'bg-light-surface-container-lowest',
    };

    $valueTone = $tone === 'dark' ? 'text-light-on-primary' : 'text-light-primary';
    $labelTone = $tone === 'dark' ? 'text-light-on-primary-container' : 'text-light-on-surface-variant';
@endphp

<div {{ $attributes->merge(['class' => "border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs {$boxTone}"]) }}>
    <span class="font-display {{ $valueSize }} {{ $valueTone }} tabular-nums">{{ $value }}</span>
    <span class="font-body text-body-sm {{ $labelTone }}">{{ $label }}</span>
</div>
