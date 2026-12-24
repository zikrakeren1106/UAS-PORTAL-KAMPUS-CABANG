@extends('layouts.app')

@section('title', 'Program Studi')
@section('meta_description', 'Daftar program studi sarjana dan diploma di Kampus Cabang · Proyek 33.')

@section('content')
    <x-page-hero
        title="Program Studi Kampus Cabang"
        description="Pilihan program sarjana dan diploma yang dirancang sesuai kebutuhan kompetensi industri dan pengembangan wilayah."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('beranda')],
            ['label' => 'Program Studi'],
        ]"
        image="images/hero_kampus.jpg"
        image-alt="Gedung utama Kampus Cabang"
    />

    <section class="py-section-sm lg:py-section bg-light-surface">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-sample-notice title="Informasi Data Contoh">
                Empat program studi pertama mengikuti referensi desain. {{ $samplePrograms }} program studi bertanda &ldquo;Contoh&rdquo; merupakan data placeholder (bukan daftar resmi) yang akan digantikan dengan data sebenarnya pada tahap pengembangan backend.
            </x-sample-notice>

            <x-section-heading
                label="Akademik"
                title="Daftar Program Studi"
                :description="'Menampilkan ' . $totalPrograms . ' program studi jenjang sarjana (S1) dan diploma (D3) Kampus Cabang.'"
                :bordered="true"
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($programs as $program)
                    <x-program-card :program="$program" :id="'prodi-' . $program['slug']" />
                @endforeach
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-lg py-gutter-md">
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                    Ingin mengenal lingkungan belajar dan fasilitas pendukung program studi?
                </p>
                <a
                    href="{{ route('fasilitas') }}"
                    class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-[40px] rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-secondary-container hover:text-light-on-secondary-container transition-colors duration-150 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
                >
                    <span>Lihat Fasilitas Kampus</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
@endsection
