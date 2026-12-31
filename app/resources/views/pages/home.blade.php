@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Portal resmi Kampus Cabang · Proyek 33. Informasi profil kampus, program studi, fasilitas, berita, pengumuman, dan galeri kegiatan.')

@section('content')
    <x-hero-slider :slides="$heroSlides" />

    {{-- Sambutan Pimpinan & Ringkasan Profil Kampus Cabang --}}
    <section id="profil" class="scroll-mt-24 py-section-sm lg:py-section bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-stretch">
            <div class="lg:col-span-7 flex flex-col sm:flex-row gap-gutter-lg lg:gap-gutter-xl items-start bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg lg:p-gutter-xl">
                <div class="flex flex-col items-center sm:items-start gap-gutter-sm shrink-0">
                    <img
                        src="{{ content_image_url($directorGreeting['image']) }}"
                        alt="{{ $directorGreeting['name'] }}, {{ $directorGreeting['role'] }}"
                        class="w-36 h-36 rounded-md object-cover border border-light-outline-variant shadow-sm"
                    >
                    <div class="text-center sm:text-left">
                        <p class="font-title text-title-sm text-light-on-surface">{{ $directorGreeting['name'] }}</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $directorGreeting['role'] }}</p>
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-md justify-between h-full">
                    <div class="flex flex-col gap-gutter-sm">
                        <div class="flex items-center gap-gutter-xs text-light-primary">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">format_quote</span>
                            <span class="font-label text-label-md">{{ $directorGreeting['label'] }}</span>
                        </div>
                        <h2 class="font-headline text-headline-md text-light-on-surface text-balance">{{ $directorGreeting['title'] }}</h2>
                        @foreach ($directorGreeting['paragraphs'] as $paragraph)
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div>
                        <a
                            href="{{ route('profil') }}"
                            class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 rounded-sm"
                        >
                            <span>Baca Profil Lengkap Kampus</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 flex flex-col justify-between gap-gutter-md bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg lg:p-gutter-xl">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-primary">Profil Kampus Cabang</span>
                    <h2 class="font-headline text-headline-md text-light-on-surface">Identitas &amp; Capaian Kampus</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">{{ $branch['summary'] }}</p>
                </div>

                <div class="grid grid-cols-2 gap-gutter-sm sm:gap-gutter-md">
                    @foreach ($stats as $stat)
                        <x-stat-card :value="$stat['value']" :label="$stat['label']" />
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <x-vision-mission :branch="$branch" />

    {{-- Berita Terbaru & Pengumuman --}}
    <section id="berita" class="scroll-mt-24 py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <x-section-heading
                    label="Warta Kampus"
                    title="Berita Terbaru"
                    action-label="Semua Berita"
                    :action-url="route('berita.index')"
                    :bordered="true"
                />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    @foreach ($news as $item)
                        <x-news-card :news="$item" />
                    @endforeach
                </div>
            </div>

            <aside id="pengumuman" class="scroll-mt-24 lg:col-span-4 flex flex-col gap-gutter-lg">
                <x-section-heading label="Informasi Resmi" title="Pengumuman" :bordered="true" />

                <div class="flex flex-col gap-gutter-md">
                    @foreach ($announcements as $announcement)
                        <x-announcement-card :announcement="$announcement" />
                    @endforeach
                </div>
            </aside>
        </div>
    </section>

    {{-- Galeri Kegiatan Kampus --}}
    <section id="galeri" class="scroll-mt-24 py-section-sm lg:py-section bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-section-heading
                label="Dokumentasi Kampus"
                title="Galeri Kegiatan"
                description="Dokumentasi kegiatan akademik, seminar nasional, riset mahasiswa, dan aktivitas sivitas di lingkungan Kampus Cabang."
                action-label="Lihat Semua Galeri"
                :action-url="route('galeri')"
            />

            <x-gallery-grid :items="$gallery" :show-filters="false" :compact="true" />
        </div>
    </section>

    {{-- Ringkasan Program Studi --}}
    <section id="prodi" class="scroll-mt-24 py-section-sm lg:py-section bg-light-surface-container-lowest border-t border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-section-heading
                label="Akademik"
                title="Ringkasan Program Studi"
                description="Pilihan program sarjana dan diploma yang dirancang sesuai kebutuhan kompetensi industri dan pengembangan wilayah."
                action-label="Lihat Semua Program Studi"
                :action-url="route('program-studi')"
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                @foreach ($programs as $program)
                    <x-program-card :program="$program" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Informasi Fasilitas Kampus --}}
    <section id="fasilitas" class="scroll-mt-24 py-section-sm lg:py-section bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-6">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant shadow-sm">
                    <img
                        src="{{ asset('images/fasilitas_lab.jpg') }}"
                        alt="Laboratorium komputer dan teknik modern di Kampus Cabang"
                        class="w-full aspect-[4/3] object-cover"
                        loading="lazy"
                    >
                </div>
            </div>

            <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-primary">Sarana &amp; Prasarana</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Fasilitas Penunjang Akademik dan Riset Mahasiswa</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-prose text-pretty">
                        Lingkungan belajar dirancang untuk mendukung praktikum, kolaborasi lintas disiplin, dan aktivitas kemahasiswaan yang produktif.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($facilities as $facility)
                        <x-facility-card :facility="$facility" />
                    @endforeach
                </div>

                <div>
                    <a
                        href="{{ route('fasilitas') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[40px] rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
                    >
                        <span>Jelajahi Fasilitas Kampus</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
