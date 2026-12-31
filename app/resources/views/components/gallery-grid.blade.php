@props(['items' => [], 'categories' => [], 'showFilters' => true, 'compact' => false])

@php
    use Illuminate\Support\Carbon;

    $cards = collect($items)->map(function (array $item) {
        $date = Carbon::parse($item['published_at'])->locale('id');

        return [
            'slug' => $item['slug'],
            'category' => $item['category'],
            'title' => $item['title'],
            'excerpt' => $item['excerpt'] ?? '',
            'description' => $item['description'] ?? ($item['excerpt'] ?? ''),
            'date_long' => $date->translatedFormat('j F Y'),
            'date_short' => $date->translatedFormat('d M Y'),
            'image' => content_image_url($item['image']),
            'alt' => $item['image_alt'] ?? $item['title'],
        ];
    })->values();

    $filters = collect($categories)->prepend('Semua')->unique()->values()->all();
    $hasFilters = $showFilters && count($filters) > 1;
@endphp

<div
    x-data="galleryGrid({{ Js::from($cards->pluck('category')->values()) }})"
    @keydown.escape.window="if (lightboxOpen) close()"
    class="flex flex-col gap-gutter-xl"
>
    @if ($hasFilters)
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md pb-gutter-md border-b border-light-outline-variant">
            <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter kategori galeri">
                @foreach ($filters as $filter)
                    <button
                        type="button"
                        @click="setFilter({{ Js::from($filter) }})"
                        :aria-pressed="(filter === {{ Js::from($filter) }}).toString()"
                        aria-pressed="{{ $filter === 'Semua' ? 'true' : 'false' }}"
                        class="px-gutter-md py-gutter-xs min-h-[36px] rounded-full font-label text-label-md border transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
                        :class="filter === {{ Js::from($filter) }} ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface-container-lowest border-light-outline-variant text-light-on-surface-variant hover:text-light-primary'"
                    >
                        {{ $filter === 'Semua' ? 'Semua Kegiatan' : $filter }}
                    </button>
                @endforeach
            </div>

            <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums" aria-live="polite">
                Menampilkan <span x-text="count">{{ $cards->count() }}</span> dokumentasi
            </span>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
        @foreach ($cards as $card)
            <article
                x-show="isVisible({{ Js::from($card['category']) }})"
                class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full"
            >
                <div class="aspect-[4/3] w-full overflow-hidden bg-light-surface-container shrink-0">
                    <img src="{{ $card['image'] }}" alt="{{ $card['alt'] }}" class="w-full h-full object-cover" loading="lazy">
                </div>

                <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        @if ($compact)
                            <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $card['date_long'] }}</span>
                        @else
                            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                <x-badge>{{ $card['category'] }}</x-badge>
                                <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $card['date_short'] }}</span>
                            </div>
                        @endif

                        <h3 class="font-title text-title-md text-light-on-surface text-balance {{ $compact ? '' : 'pt-gutter-xs' }}">{{ $card['title'] }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $card['excerpt'] }}</p>
                    </div>

                    <button
                        type="button"
                        @click="open({{ Js::from($card) }}, $event)"
                        class="inline-flex items-center gap-gutter-xs text-light-primary font-label text-label-lg hover:underline self-start focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 rounded-sm"
                        aria-label="Lihat detail dokumentasi: {{ $card['title'] }}"
                    >
                        <span>Lihat Detail</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">zoom_in</span>
                    </button>
                </div>
            </article>
        @endforeach
    </div>

    <div
        x-show="lightboxOpen"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center p-gutter-md bg-light-primary/80"
        @click.self="close()"
    >
        <div
            x-ref="dialog"
            role="dialog"
            aria-modal="true"
            aria-labelledby="lightbox-title"
            class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md max-w-2xl w-full shadow-md max-h-[90vh] overflow-y-auto"
        >
            <template x-if="selected">
                <div>
                    <div class="aspect-[16/10] w-full bg-light-surface-container overflow-hidden">
                        <img :src="selected.image" :alt="selected.alt" class="w-full h-full object-cover">
                    </div>

                    <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                            <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm" x-text="selected.category"></span>
                            <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums" x-text="selected.date_short"></span>
                        </div>

                        <h2 id="lightbox-title" class="font-headline text-headline-sm text-light-on-surface" x-text="selected.title"></h2>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty" x-text="selected.description"></p>

                        <div class="pt-gutter-sm flex justify-end">
                            <button
                                type="button"
                                x-ref="closeButton"
                                data-autofocus
                                @click="close()"
                                class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-[40px] rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
                            >
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                                <span>Tutup Pratinjau</span>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
