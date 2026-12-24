@props(['announcement'])

@php
    use Illuminate\Support\Carbon;
    use Illuminate\Support\Str;

    $publishedLong = Carbon::parse($announcement['published_at'])->locale('id')->translatedFormat('j F Y');
    $publishedShort = Carbon::parse($announcement['published_at'])->locale('id')->translatedFormat('d M Y');
    $isSample = $announcement['is_placeholder'] ?? false;
    $panelId = 'pengumuman-' . Str::slug($announcement['slug']);

    $detailParagraphs = $announcement['body'] ?? [];
    if (($detailParagraphs[0] ?? null) === $announcement['excerpt']) {
        array_shift($detailParagraphs);
    }
@endphp

<article
    x-data="{ open: false }"
    id="{{ $panelId }}"
    class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md hover:border-light-primary transition-colors duration-150 flex flex-col gap-gutter-xs scroll-mt-28"
>
    <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
        <span class="inline-flex flex-wrap items-center gap-gutter-xs">
            <x-badge>{{ $announcement['category'] }}</x-badge>
            @if ($isSample)
                <x-badge variant="sample">Contoh</x-badge>
            @endif
        </span>
        <time datetime="{{ $announcement['published_at'] }}" class="font-body text-body-sm text-light-on-surface-variant tabular-nums" title="{{ $publishedLong }}">
            {{ $publishedShort }}
        </time>
    </div>

    <h3 class="font-title text-title-md text-light-primary">{{ $announcement['title'] }}</h3>
    <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">{{ $announcement['excerpt'] }}</p>

    @if (count($detailParagraphs) > 0)
        <div id="{{ $panelId }}-detail" x-show="open" x-cloak x-transition.origin.top class="mt-gutter-xs pt-gutter-sm border-t border-light-outline-variant flex flex-col gap-gutter-xs">
            @foreach ($detailParagraphs as $paragraph)
                <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">{{ $paragraph }}</p>
            @endforeach
        </div>

        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-expanded="false"
            aria-controls="{{ $panelId }}-detail"
            class="inline-flex items-center gap-gutter-xs self-start font-label text-label-md text-light-primary hover:underline pt-gutter-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 rounded-sm"
        >
            <span x-text="open ? 'Tutup Detail' : 'Baca Detail'">Baca Detail</span>
            <span class="material-symbols-outlined text-[18px] transition-transform duration-150" :class="open ? 'rotate-180' : ''" aria-hidden="true">expand_more</span>
        </button>
    @endif
</article>
