@props(['slides' => []])

@php
    $slideCount = count($slides);
@endphp

@if ($slideCount > 0)
<section
    x-data="heroSlider({{ $slideCount }})"
    @mouseenter="pause()"
    @mouseleave="resume()"
    @focusin="pause()"
    @focusout="if (! $el.contains($event.relatedTarget)) resume()"
    role="region"
    aria-roledescription="carousel"
    aria-label="Sorotan Kampus Cabang"
    class="relative bg-light-primary text-light-on-primary overflow-hidden"
>
    @php
        $heroHeight = 'relative flex min-h-[660px] sm:min-h-[560px] lg:min-h-[600px]';
    @endphp

    <div class="relative grid">
        @foreach ($slides as $index => $slide)
            <div
                @if ($slideCount > 1)
                    :class="active === {{ $index }} ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'"
                    :aria-hidden="(active !== {{ $index }}).toString()"
                    :inert="active !== {{ $index }}"
                    @if ($index > 0) x-cloak aria-hidden="true" inert @endif
                @endif
                role="group"
                aria-roledescription="slide"
                aria-label="Slide {{ $index + 1 }} dari {{ $slideCount }}"
                class="{{ $heroHeight }} col-start-1 row-start-1 transition-opacity duration-surface-enter ease-surface-enter motion-reduce:transition-none"
            >
                <img
                    src="{{ content_image_url($slide['image']) }}"
                    alt="{{ $slide['alt'] }}"
                    class="absolute inset-0 w-full h-full object-cover"
                    @if ($index === 0) fetchpriority="high" @endif
                >
                <div class="absolute inset-0 bg-linear-to-b from-light-primary/85 via-light-primary/85 to-light-primary/95 lg:bg-linear-to-r lg:from-light-primary/95 lg:via-light-primary/80 lg:to-light-primary/35" aria-hidden="true"></div>

                <div class="relative z-10 w-full max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg pt-gutter-xl pb-28 lg:py-section flex items-center">
                    <div class="max-w-2xl flex flex-col gap-gutter-md lg:gap-gutter-lg">
                        <div class="inline-flex items-center gap-gutter-sm self-start px-gutter-md py-gutter-xs rounded-full bg-light-primary-container border border-light-on-primary-container/30 text-light-on-primary-container">
                            <span class="w-2 h-2 rounded-full bg-accent shrink-0" aria-hidden="true"></span>
                            <span class="font-label text-label-md">{{ $slide['badge'] }}</span>
                        </div>

                        @if ($index === 0)
                            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">{{ $slide['title'] }}</h1>
                        @else
                            <h2 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">{{ $slide['title'] }}</h2>
                        @endif

                        <p class="font-body text-body-md lg:text-body-lg text-light-on-primary-container max-w-prose text-pretty">{{ $slide['description'] }}</p>

                        <div class="flex flex-wrap items-center gap-gutter-sm lg:gap-gutter-md pt-gutter-xs">
                            @if (! empty($slide['primary']))
                                <a
                                    href="{{ $slide['primary']['url'] }}"
                                    class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-secondary-container transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-on-primary focus-visible:ring-offset-2 focus-visible:ring-offset-light-primary shadow-sm"
                                >
                                    <span>{{ $slide['primary']['label'] }}</span>
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                                </a>
                            @endif

                            @if (! empty($slide['secondary']))
                                <a
                                    href="{{ $slide['secondary']['url'] }}"
                                    class="inline-flex items-center justify-center px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-light-primary/70 border border-light-on-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-on-primary focus-visible:ring-offset-2 focus-visible:ring-offset-light-primary"
                                >
                                    {{ $slide['secondary']['label'] }}
                                </a>
                            @endif

                            @if (! empty($slide['tertiary']))
                                <a
                                    href="{{ $slide['tertiary']['url'] }}"
                                    class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-[44px] rounded text-light-on-primary font-label text-label-lg hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-on-primary focus-visible:ring-offset-2 focus-visible:ring-offset-light-primary"
                                >
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">photo_library</span>
                                    <span>{{ $slide['tertiary']['label'] }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        @if ($slideCount > 1)
            <div class="absolute z-20 bottom-gutter-md left-gutter-md right-gutter-md lg:bottom-gutter-lg lg:left-auto lg:right-gutter-lg flex items-center justify-between lg:justify-end gap-gutter-md">
                <span class="font-mono text-mono-sm text-light-on-primary-container tabular-nums" aria-hidden="true">
                    <span x-text="String(active + 1).padStart(2, '0')">01</span> / {{ str_pad((string) $slideCount, 2, '0', STR_PAD_LEFT) }}
                </span>

                <div class="flex items-center gap-gutter-xs">
                    @foreach ($slides as $index => $slide)
                        <button
                            type="button"
                            @click="goTo({{ $index }})"
                            :aria-current="(active === {{ $index }}).toString()"
                            aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                            aria-label="Tampilkan slide {{ $index + 1 }}: {{ $slide['title'] }}"
                            class="h-2 rounded-full transition-all duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-on-primary focus-visible:ring-offset-2 focus-visible:ring-offset-light-primary"
                            :class="active === {{ $index }} ? 'w-6 bg-light-on-primary' : 'w-2 bg-light-on-primary/50 hover:bg-light-on-primary/80'"
                        ></button>
                    @endforeach
                </div>

                <div class="flex items-center gap-gutter-xs">
                    <button
                        type="button"
                        @click="prev()"
                        aria-label="Slide sebelumnya"
                        class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-primary-container/80 border border-light-on-primary-container/40 text-light-on-primary hover:bg-light-primary-container transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-on-primary focus-visible:ring-offset-2 focus-visible:ring-offset-light-primary"
                    >
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">chevron_left</span>
                    </button>
                    <button
                        type="button"
                        @click="next()"
                        aria-label="Slide berikutnya"
                        class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-primary-container/80 border border-light-on-primary-container/40 text-light-on-primary hover:bg-light-primary-container transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-on-primary focus-visible:ring-offset-2 focus-visible:ring-offset-light-primary"
                    >
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">chevron_right</span>
                    </button>
                </div>
            </div>
        @endif
    </div>
</section>
@endif
