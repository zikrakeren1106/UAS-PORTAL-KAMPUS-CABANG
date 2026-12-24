@extends('layouts.app')

@section('title', 'Galeri Kegiatan')
@section('meta_description', 'Galeri kegiatan Kampus Cabang · Proyek 33: dokumentasi kegiatan akademik, wisuda, riset mahasiswa, dan kemahasiswaan.')

@section('content')
    <x-page-hero
        title="Galeri Kegiatan Kampus Cabang"
        description="Dokumentasi resmi kegiatan akademik, wisuda, riset terapan mahasiswa, serta aktivitas kemahasiswaan di lingkungan Kampus Cabang."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('beranda')],
            ['label' => 'Galeri Kegiatan'],
        ]"
    />

    <section class="py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg">
            <x-gallery-grid :items="$gallery" :categories="$categories" :show-filters="true" />
        </div>
    </section>
@endsection
