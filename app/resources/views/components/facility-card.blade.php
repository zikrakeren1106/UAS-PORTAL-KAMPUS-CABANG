@props(['facility', 'variant' => 'compact'])

@php
    $isSample = $facility['is_placeholder'] ?? false;
@endphp

@if ($variant === 'full')
    <article {{ $attributes->merge(['class' => 'bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col h-full scroll-mt-28']) }}>
        @if (! empty($facility['image']))
            <div class="aspect-[4/3] w-full overflow-hidden bg-light-surface-container shrink-0">
                <img
                    src="{{ content_image_url($facility['image']) }}"
                    alt="{{ $facility['image_alt'] ?? $facility['name'] }}"
                    class="w-full h-full object-cover"
                    loading="lazy"
                >
            </div>
        @else
            <div class="aspect-[4/3] w-full bg-light-surface-container flex items-center justify-center text-light-primary shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-[56px]">{{ $facility['icon'] }}</span>
            </div>
        @endif

        <div class="p-gutter-lg flex flex-col gap-gutter-xs flex-1">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $facility['icon'] }}</span>
                    <span>Sarana &amp; Prasarana</span>
                </span>
                @if ($isSample)
                    <x-badge variant="sample">Contoh</x-badge>
                @endif
            </div>
            <h3 class="font-title text-title-lg text-light-on-surface">{{ $facility['name'] }}</h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $facility['description'] }}</p>
        </div>
    </article>
@else
    <div {{ $attributes->merge(['class' => 'bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-start gap-gutter-sm']) }}>
        <span class="material-symbols-outlined text-light-primary text-[22px] shrink-0" aria-hidden="true">{{ $facility['icon'] }}</span>
        <div class="flex flex-col gap-gutter-xs">
            <h3 class="font-title text-title-sm text-light-on-surface">
                {{ $facility['name'] }}
                @if ($isSample)
                    <span class="font-label text-label-sm text-light-on-surface-variant">(Contoh)</span>
                @endif
            </h3>
            <p class="font-body text-body-sm text-light-on-surface-variant text-balance">{{ $facility['description'] }}</p>
        </div>
    </div>
@endif
