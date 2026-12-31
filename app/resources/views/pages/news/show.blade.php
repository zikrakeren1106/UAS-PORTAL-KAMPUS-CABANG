@extends('layouts.app')

@section('title', $news['title'])
@section('meta_description', $news['excerpt'])

@php
    $publishedLong = \Illuminate\Support\Carbon::parse($news['published_at'])->locale('id')->translatedFormat('j F Y');
    $publishedIso = \Illuminate\Support\Carbon::parse($news['published_at'])->toDateString();

    $bodyParagraphs = $news['body'];
    if (($bodyParagraphs[0] ?? null) === $news['excerpt']) {
        array_shift($bodyParagraphs);
    }
@endphp

@section('content')
    <article>
        <header class="bg-light-primary text-light-on-primary">
            <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg py-section-sm lg:py-section flex flex-col gap-gutter-md">
                <nav aria-label="Breadcrumb">
                    <ol class="flex flex-wrap items-center gap-gutter-xs font-label text-label-md text-light-on-primary-container">
                        <li class="inline-flex items-center gap-gutter-xs">
                            <a href="{{ route('beranda') }}" class="hover:text-light-on-primary hover:underline">Beranda</a>
                            <span aria-hidden="true">/</span>
                        </li>
                        <li class="inline-flex items-center gap-gutter-xs">
                            <a href="{{ route('berita.index') }}" class="hover:text-light-on-primary hover:underline">Berita</a>
                            <span aria-hidden="true">/</span>
                        </li>
                        <li class="min-w-0">
                            <span class="text-light-on-primary" aria-current="page">{{ \Illuminate\Support\Str::limit($news['title'], 48) }}</span>
                        </li>
                    </ol>
                </nav>

                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">{{ $news['category'] }}</span>
                    @if ($news['is_sample'] ?? false)
                        <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full border border-light-on-primary-container/40 text-light-on-primary-container font-label text-label-sm">Contoh</span>
                    @endif
                    <time datetime="{{ $publishedIso }}" class="font-body text-body-sm text-light-on-primary-container tabular-nums">{{ $publishedLong }}</time>
                </div>

                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance max-w-4xl">{{ $news['title'] }}</h1>

                <p class="font-body text-body-md md:text-body-lg text-light-on-primary-container max-w-3xl text-pretty">{{ $news['excerpt'] }}</p>
            </div>
        </header>

        <div class="py-section-sm lg:py-section bg-light-surface">
            <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
                <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                    <figure class="rounded-lg overflow-hidden border border-light-outline-variant shadow-sm bg-light-surface-container">
                        <img
                            src="{{ content_image_url($news['image']) }}"
                            alt="{{ $news['image_alt'] ?? $news['title'] }}"
                            class="w-full aspect-[16/9] object-cover"
                        >
                    </figure>

                    <x-sample-notice title="Informasi Data Contoh">
                        @if ($news['is_sample'] ?? false)
                            Judul, ringkasan, dan isi berita ini merupakan data contoh (placeholder), bukan berita resmi Kampus Cabang. Konten akan digantikan dengan berita sebenarnya pada tahap pengembangan backend.
                        @else
                            Judul dan ringkasan berita mengikuti referensi desain. Isi lengkap berita ini masih berupa teks contoh (placeholder) yang akan digantikan dengan berita resmi pada tahap pengembangan backend.
                        @endif
                    </x-sample-notice>

                    <div class="flex flex-col gap-gutter-md font-body text-body-lg text-light-on-surface-variant">
                        @foreach ($bodyParagraphs as $paragraph)
                            <p class="text-pretty">{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="pt-gutter-md flex flex-wrap items-center gap-gutter-md border-t border-light-outline-variant">
                        <a
                            href="{{ route('berita.index') }}"
                            class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
                        >
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke Daftar Berita</span>
                        </a>
                        <a
                            href="#berita-lainnya"
                            class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-[44px] rounded font-label text-label-lg text-light-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
                        >
                            <span>Lihat Berita Lainnya</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_downward</span>
                        </a>
                    </div>
                </div>

                <aside id="berita-lainnya" class="scroll-mt-24 lg:col-span-4 flex flex-col gap-gutter-lg">
                    <x-section-heading label="Warta Lainnya" title="Berita Lainnya" :bordered="true" />

                    <div class="flex flex-col gap-gutter-md">
                        @foreach ($related as $item)
                            <a
                                href="{{ route('berita.show', $item['slug']) }}"
                                class="group bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-sm flex gap-gutter-sm hover:border-light-primary transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
                            >
                                <img
                                    src="{{ content_image_url($item['image']) }}"
                                    alt="{{ $item['image_alt'] ?? $item['title'] }}"
                                    class="w-24 h-20 rounded-sm object-cover shrink-0"
                                    loading="lazy"
                                >
                                <div class="flex flex-col gap-gutter-xs min-w-0">
                                    <span class="font-label text-label-sm text-light-primary">{{ $item['category'] }}</span>
                                    <h3 class="font-title text-title-sm text-light-on-surface group-hover:underline text-balance">{{ $item['title'] }}</h3>
                                    <time datetime="{{ $item['published_at'] }}" class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                                        {{ \Illuminate\Support\Carbon::parse($item['published_at'])->locale('id')->translatedFormat('d M Y') }}
                                    </time>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </aside>
            </div>
        </div>
    </article>
@endsection
