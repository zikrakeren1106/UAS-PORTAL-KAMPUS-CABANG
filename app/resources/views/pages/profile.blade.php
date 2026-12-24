@extends('layouts.app')

@section('title', 'Profil Kampus Cabang')
@section('meta_description', 'Profil resmi Kampus Cabang · Proyek 33: identitas institusi, sejarah, visi dan misi, serta jajaran pimpinan.')

@section('content')
    <x-page-hero
        title="Profil Resmi Kampus Cabang"
        description="Mengenal identitas institusi, sejarah pengembangan, visi dan misi, serta jajaran pimpinan yang mengelola layanan pendidikan tinggi di Kampus Cabang."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('beranda')],
            ['label' => 'Profil Kampus Cabang'],
        ]"
        image="images/hero_kampus.jpg"
        image-alt="Gedung utama Kampus Cabang"
    />

    {{-- Identitas Institusi & Sejarah Singkat --}}
    <section class="py-section-sm lg:py-section bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-md uppercase tracking-wider text-light-primary">Tentang Institusi</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Pusat Pendidikan Tinggi Vokasi dan Akademik Terapan</h2>
                </div>

                <div class="flex flex-col gap-gutter-md font-body text-body-lg text-light-on-surface-variant max-w-prose">
                    @foreach ($branch['history'] as $paragraph)
                        <p class="text-pretty">{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-sm sm:gap-gutter-md pt-gutter-sm">
                    @foreach ($stats as $stat)
                        <x-stat-card :value="$stat['value']" :label="$stat['label']" size="sm" tone="low" />
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm pb-gutter-md border-b border-light-outline-variant">
                    <div class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">badge</span>
                    </div>
                    <div>
                        <h3 class="font-headline text-headline-sm text-light-on-surface">Identitas Kampus Cabang</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Data administratif institusi</p>
                    </div>
                </div>

                <dl class="flex flex-col divide-y divide-light-outline-variant">
                    <div class="py-gutter-sm flex flex-col sm:flex-row sm:justify-between gap-gutter-xs">
                        <dt class="font-label text-label-md text-light-on-surface-variant">Nama Resmi</dt>
                        <dd class="font-title text-title-sm text-light-on-surface sm:text-right">{{ $branch['name'] }}</dd>
                    </div>
                    <div class="py-gutter-sm flex flex-col sm:flex-row sm:justify-between sm:items-center gap-gutter-xs">
                        <dt class="font-label text-label-md text-light-on-surface-variant">Status Akreditasi</dt>
                        <dd class="sm:text-right">
                            <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm">{{ $branch['accreditation'] }}</span>
                        </dd>
                    </div>
                    <div class="py-gutter-sm flex flex-col sm:flex-row sm:justify-between gap-gutter-xs">
                        <dt class="font-label text-label-md text-light-on-surface-variant">Tahun Berdiri</dt>
                        <dd class="font-body text-body-md text-light-on-surface sm:text-right tabular-nums">{{ $branch['founded'] }}</dd>
                    </div>
                    <div class="py-gutter-sm flex flex-col sm:flex-row sm:justify-between gap-gutter-xs">
                        <dt class="font-label text-label-md text-light-on-surface-variant">Alamat Kampus</dt>
                        <dd class="font-body text-body-md text-light-on-surface sm:text-right">{{ $branch['address'] }}</dd>
                    </div>
                    <div class="py-gutter-sm flex flex-col sm:flex-row sm:justify-between gap-gutter-xs">
                        <dt class="font-label text-label-md text-light-on-surface-variant">Telepon Resmi</dt>
                        <dd class="font-body text-body-md text-light-on-surface sm:text-right tabular-nums">{{ $branch['phone'] }}</dd>
                    </div>
                    <div class="py-gutter-sm flex flex-col sm:flex-row sm:justify-between gap-gutter-xs">
                        <dt class="font-label text-label-md text-light-on-surface-variant">Surel Humas</dt>
                        <dd class="font-body text-body-md text-light-on-surface sm:text-right break-all">{{ $branch['email'] }}</dd>
                    </div>
                    <div class="py-gutter-sm flex flex-col sm:flex-row sm:justify-between gap-gutter-xs">
                        <dt class="font-label text-label-md text-light-on-surface-variant">Jam Layanan</dt>
                        <dd class="font-body text-body-md text-light-on-surface sm:text-right">{{ $branch['hours'] }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <x-vision-mission :branch="$branch" />

    {{-- Pimpinan & Struktur Pengelola Kampus --}}
    <section class="py-section-sm lg:py-section bg-light-surface-container-lowest">
        <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md uppercase tracking-wider text-light-primary">Struktur Pimpinan</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">Jajaran Pimpinan Kampus Cabang</h2>
                </div>

                <a
                    href="{{ route('galeri') }}"
                    class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-[40px] rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150 self-start sm:self-auto focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
                >
                    <span>Lihat Galeri Kegiatan</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @php
                $featuredLeader = collect($leaders)->firstWhere('featured', true);
                $otherLeaders = collect($leaders)->where('featured', false)->values();
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-lg">
                @if ($featuredLeader)
                    <x-leader-card :leader="$featuredLeader" :featured="true" class="md:col-span-6" />
                @endif

                <div class="md:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($otherLeaders as $leader)
                        <x-leader-card
                            :leader="$leader"
                            class="{{ $loop->last && $otherLeaders->count() % 2 === 1 ? 'sm:col-span-2' : '' }}"
                        />
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
