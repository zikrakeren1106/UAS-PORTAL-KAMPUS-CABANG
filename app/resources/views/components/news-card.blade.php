@props(['news'])

@php
    use Illuminate\Support\Carbon;

    $isSample = $news['is_sample'] ?? false;
    $publishedLong = Carbon::parse($news['published_at'])->locale('id')->translatedFormat('j F Y');
    $publishedShort = Carbon::parse($news['published_at'])->locale('id')->translatedFormat('d M Y');
    $detailUrl = route('berita.show', $news['slug']);
@endphp

<article {{ $attributes->merge(['class' => 'bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm flex flex-col h-full']) }}>
    <a href="{{ $detailUrl }}" class="block w-full h-48 overflow-hidden bg-light-surface-container shrink-0" tabindex="-1" aria-hidden="true">
        <img
            src="{{ content_image_url($news['image']) }}"
            alt="{{ $news['image_alt'] ?? $news['title'] }}"
            class="w-full h-48 object-cover"
            loading="lazy"
        >
    </a>

    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1 justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <span class="inline-flex items-center gap-gutter-xs">
                    <span class="font-label text-label-md text-light-primary">{{ $news['category'] }}</span>
                    @if ($isSample)
                        <x-badge variant="sample">Contoh</x-badge>
                    @endif
                </span>
                <time datetime="{{ $news['published_at'] }}" class="font-body text-body-sm text-light-on-surface-variant tabular-nums" title="{{ $publishedLong }}">
                    {{ $publishedLong }}
                </time>
            </div>

            <h3 class="font-title text-title-lg text-light-on-surface text-balance">
                <a href="{{ $detailUrl }}" class="hover:text-light-primary hover:underline decoration-1 underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 rounded-sm">
                    {{ $news['title'] }}
                </a>
            </h3>

            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $news['excerpt'] }}</p>
        </div>

        <a href="{{ $detailUrl }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline pt-gutter-sm self-start focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 rounded-sm" aria-label="Baca selengkapnya: {{ $news['title'] }}">
            <span>Baca Selengkapnya</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
        </a>
    </div>
</article>
