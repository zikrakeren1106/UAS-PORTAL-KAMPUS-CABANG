@extends('layouts.app')

@section('title', 'Berita')
@section('meta_description', 'Berita kampus Kampus Cabang · Proyek 33: kegiatan akademik, riset terapan, kemahasiswaan, dan kerja sama.')

@section('content')
    <x-page-hero
        title="Berita Kampus Cabang"
        description="Warta terbaru seputar kegiatan akademik, riset terapan, kemahasiswaan, dan kerja sama Kampus Cabang."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('beranda')],
            ['label' => 'Berita'],
        ]"
        image="images/berita_seminar.jpg"
        image-alt="Dokumentasi kegiatan seminar di Kampus Cabang"
    />

    <section id="daftar-berita" class="scroll-mt-24 py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <x-section-heading label="Warta Kampus" title="Daftar Berita" :bordered="true" />

                <x-sample-notice title="Informasi Data Contoh">
                    Judul dan ringkasan berita mengikuti referensi desain, sedangkan berita bertanda &ldquo;Contoh&rdquo; adalah data placeholder. Seluruh isi lengkap berita masih berupa teks contoh yang akan digantikan dengan berita resmi pada tahap pengembangan backend.
                </x-sample-notice>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    @foreach ($news as $item)
                        <x-news-card :news="$item" />
                    @endforeach
                </div>

                {{ $news->links('components.pagination') }}
            </div>

            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <x-section-heading label="Informasi Resmi" title="Pengumuman" :bordered="true" />

                <div class="flex flex-col gap-gutter-md">
                    @foreach ($announcements as $announcement)
                        <x-announcement-card :announcement="$announcement" />
                    @endforeach
                </div>

                <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">
                    Catatan: pengumuman bertanda &ldquo;Contoh&rdquo; merupakan data placeholder (bukan pengumuman resmi).
                </p>
            </aside>
        </div>
    </section>
@endsection
