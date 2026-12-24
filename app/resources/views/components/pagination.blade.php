@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman daftar berita" class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md pt-gutter-sm border-t border-light-outline-variant">
        <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
            Menampilkan
            <span class="font-label text-label-md text-light-on-surface">{{ $paginator->firstItem() }}</span>–<span class="font-label text-label-md text-light-on-surface">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-label text-label-md text-light-on-surface">{{ $paginator->total() }}</span>
            berita
        </p>

        <ul class="flex flex-wrap items-center gap-gutter-xs">
            <li>
                @if ($paginator->onFirstPage())
                    <span
                        class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant opacity-50 cursor-not-allowed"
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
                        class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-primary hover:bg-light-secondary-container transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                    </a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li>
                        <span class="inline-flex items-center justify-center w-10 h-10 font-body text-body-md text-light-on-surface-variant" aria-hidden="true">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span
                                    aria-current="page"
                                    class="inline-flex items-center justify-center min-w-[40px] h-10 px-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg tabular-nums"
                                >
                                    {{ $page }}
                                </span>
                            @else
                                <a
                                    href="{{ $url }}"
                                    aria-label="Halaman {{ $page }}"
                                    class="inline-flex items-center justify-center min-w-[40px] h-10 px-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label text-label-lg tabular-nums hover:bg-light-secondary-container transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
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
                        class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-primary hover:bg-light-secondary-container transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                    </a>
                @else
                    <span
                        class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant opacity-50 cursor-not-allowed"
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
