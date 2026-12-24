@props(['program'])

@php
    $isSample = $program['is_placeholder'] ?? false;
@endphp

<article {{ $attributes->merge(['class' => 'bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full scroll-mt-28']) }}>
    <header class="flex flex-col gap-gutter-xs">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <span class="font-mono text-mono-sm text-light-primary uppercase">{{ $program['degree'] }} · {{ $program['accreditation'] }}</span>
            @if ($isSample)
                <x-badge variant="sample">Contoh</x-badge>
            @endif
        </div>
        <h3 class="font-title text-title-lg text-light-on-surface">{{ $program['name'] }}</h3>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $program['description'] }}</p>
    </header>

    <footer class="pt-gutter-sm border-t border-light-outline-variant">
        <a
            href="{{ route('program-studi') }}#prodi-{{ $program['slug'] }}"
            class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 rounded-sm"
            aria-label="Detail program studi {{ $program['name'] }}"
        >
            <span>Detail Program</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
        </a>
    </footer>
</article>
