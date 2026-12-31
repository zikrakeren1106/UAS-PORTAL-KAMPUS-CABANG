@props(['leader', 'featured' => false])

@php
    $isSample = $leader['is_placeholder'] ?? false;
@endphp

@if ($featured)
    <article {{ $attributes->merge(['class' => 'bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg flex flex-col sm:flex-row items-start gap-gutter-lg h-full']) }}>
        @if (! empty($leader['image']))
            <img
                src="{{ content_image_url($leader['image']) }}"
                alt="{{ $leader['name'] }}, {{ $leader['role'] }}"
                class="w-28 h-28 rounded-md object-cover border border-light-outline-variant shrink-0"
                loading="lazy"
            >
        @endif
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm uppercase tracking-wider text-light-primary">{{ $leader['role'] }}</span>
            <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $leader['name'] }}</h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $leader['description'] }}</p>
            @if ($isSample)
                <x-badge variant="sample" class="self-start">Contoh</x-badge>
            @endif
        </div>
    </article>
@else
    <article {{ $attributes->merge(['class' => 'bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs h-full']) }}>
        <span class="font-label text-label-sm text-light-primary">{{ $leader['role'] }}</span>
        <h3 class="font-title text-title-md text-light-on-surface">{{ $leader['name'] }}</h3>
        <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">{{ $leader['description'] }}</p>
        @if ($isSample)
            <x-badge variant="sample" class="self-start">Contoh</x-badge>
        @endif
    </article>
@endif
