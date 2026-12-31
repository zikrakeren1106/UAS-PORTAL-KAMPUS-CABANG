@php
    $labelHalaman = $label ?? 'data';
@endphp

@if ($paginator->hasPages())
    <nav
        role="navigation"
        aria-label="Navigasi halaman daftar {{ $labelHalaman }}"
        class="flex flex-col items-stretch justify-between gap-gutter-md border-t border-light-outline-variant px-gutter-lg py-gutter-md sm:flex-row sm:items-center"
    >
        <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
            Menampilkan
            <span class="font-label text-label-md text-light-on-surface">{{ $paginator->firstItem() }}</span>–<span class="font-label text-label-md text-light-on-surface">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-label text-label-md text-light-on-surface">{{ $paginator->total() }}</span>
            {{ $labelHalaman }}
        </p>

        <ul class="flex flex-wrap items-center gap-gutter-xs">
            <li>
                @if ($paginator->onFirstPage())
                    <span
                        class="inline-flex h-10 w-10 cursor-not-allowed items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant opacity-50"
                        aria-disabled="true"
                        aria-label="Halaman sebelumnya"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                    </span>
                @else
                    <a
                        href="{{ $paginator->previousPageUrl() }}"
                        rel="prev"
                        aria-label="Halaman sebelumnya"
                        class="inline-flex h-10 w-10 items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary transition-colors duration-state-change hover:bg-light-secondary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                    </a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li>
                        <span class="inline-flex h-10 w-10 items-center justify-center font-body text-body-md text-light-on-surface-variant" aria-hidden="true">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span
                                    aria-current="page"
                                    class="inline-flex h-10 min-w-[40px] items-center justify-center rounded bg-light-primary px-gutter-sm font-label text-label-lg text-light-on-primary tabular-nums"
                                >
                                    {{ $page }}
                                </span>
                            @else
                                <a
                                    href="{{ $url }}"
                                    aria-label="Halaman {{ $page }}"
                                    class="inline-flex h-10 min-w-[40px] items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-sm font-label text-label-lg text-light-primary tabular-nums transition-colors duration-state-change hover:bg-light-secondary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
                                >
                                    {{ $page }}
                                </a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a
                        href="{{ $paginator->nextPageUrl() }}"
                        rel="next"
                        aria-label="Halaman berikutnya"
                        class="inline-flex h-10 w-10 items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary transition-colors duration-state-change hover:bg-light-secondary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                    </a>
                @else
                    <span
                        class="inline-flex h-10 w-10 cursor-not-allowed items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant opacity-50"
                        aria-disabled="true"
                        aria-label="Halaman berikutnya"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
