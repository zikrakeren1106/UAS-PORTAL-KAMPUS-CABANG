@extends('layouts.app')

@section('title', 'Fasilitas')
@section('meta_description', 'Fasilitas kampus Kampus Cabang · Proyek 33: laboratorium, perpustakaan, auditorium, dan layanan penunjang akademik.')

@section('content')
    <x-page-hero
        title="Fasilitas Kampus Cabang"
        description="Sarana dan prasarana penunjang akademik, riset mahasiswa, dan aktivitas kemahasiswaan di lingkungan Kampus Cabang."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('beranda')],
            ['label' => 'Fasilitas'],
        ]"
        image="images/fasilitas_lab.jpg"
        image-alt="Laboratorium komputer dan teknik di Kampus Cabang"
    />

    <section class="py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-sample-notice title="Informasi Data Contoh">
                Empat fasilitas pertama mengikuti referensi desain. {{ $sampleFacilities }} fasilitas bertanda &ldquo;Contoh&rdquo; merupakan data placeholder (bukan daftar resmi) yang akan digantikan dengan data sebenarnya pada tahap pengembangan backend.
            </x-sample-notice>

            <x-section-heading
                label="Sarana & Prasarana"
                title="Fasilitas Kampus"
                :description="'Menampilkan ' . $totalFacilities . ' fasilitas penunjang akademik dan riset mahasiswa di lingkungan Kampus Cabang.'"
                :bordered="true"
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($facilities as $facility)
                    <x-facility-card :facility="$facility" variant="full" :id="'fasilitas-' . $facility['slug']" />
                @endforeach
            </div>

            <div class="bg-light-primary text-light-on-primary rounded-md p-gutter-lg sm:p-gutter-xl flex flex-col md:flex-row md:items-center justify-between gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs max-w-xl">
                    <h2 class="font-headline text-headline-sm text-light-on-primary">Butuh Informasi Fasilitas &amp; Layanan Kampus?</h2>
                    <p class="font-body text-body-md text-light-on-primary-container text-pretty">
                        Hubungi layanan humas Kampus Cabang pada hari dan jam layanan untuk pertanyaan mengenai penggunaan fasilitas kampus.
                    </p>
                </div>

                <div class="flex flex-col gap-gutter-sm shrink-0 font-body text-body-md text-light-on-primary-container">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $branch['phone']) }}" class="inline-flex items-center gap-gutter-sm hover:text-light-on-primary hover:underline">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span>
                        <span class="tabular-nums">{{ $branch['phone'] }}</span>
                    </a>
                    <a href="mailto:{{ $branch['email'] }}" class="inline-flex items-center gap-gutter-sm hover:text-light-on-primary hover:underline break-all">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">mail</span>
                        <span>{{ $branch['email'] }}</span>
                    </a>
                    <span class="inline-flex items-start gap-gutter-sm">
                        <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">schedule</span>
                        <span>{{ $branch['hours'] }}</span>
                    </span>
                </div>
            </div>
        </div>
    </section>
@endsection
