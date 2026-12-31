@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')
@section('page_description', 'Pengelolaan konten dan data Portal Kampus Cabang')

@section('content')
    @php
        $penggunaSaatIni = auth()->user();
        $isAdmin = $penggunaSaatIni?->isAdmin() ?? false;
        $jamSekarang = (int) now()->format('H');
        $sapaan = match (true) {
            $jamSekarang < 11 => 'Selamat pagi',
            $jamSekarang < 15 => 'Selamat siang',
            $jamSekarang < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        $kartuStatistik = [
            [
                'id' => 'stat-total-berita',
                'label' => 'Total Berita',
                'nilai' => $stats['news_total'],
                'keterangan' => $stats['news_published'].' terpublikasi · '.$stats['news_draft'].' draf',
                'ikon' => 'newspaper',
            ],
            [
                'id' => 'stat-pengumuman-aktif',
                'label' => 'Pengumuman Aktif',
                'nilai' => $stats['announcements_published'],
                'keterangan' => 'Dari '.$stats['announcements_total'].' pengumuman · '.$stats['announcements_draft'].' draf',
                'ikon' => 'campaign',
            ],
            [
                'id' => 'stat-galeri-prodi',
                'label' => 'Galeri & Prodi',
                'nilai' => $stats['gallery_and_programs'],
                'keterangan' => $stats['gallery_total'].' galeri · '.$stats['programs_total'].' prodi',
                'ikon' => 'photo_library',
            ],
        ];

        if ($isAdmin) {
            $kartuStatistik[] = [
                'id' => 'stat-pengguna',
                'label' => 'Pengguna Terdaftar',
                'nilai' => $stats['users_total'] ?? 0,
                'keterangan' => 'Akun admin dan editor',
                'ikon' => 'group',
            ];
        } else {
            $kartuStatistik[] = [
                'id' => 'stat-fasilitas',
                'label' => 'Fasilitas Kampus',
                'nilai' => $stats['facilities_total'],
                'keterangan' => 'Sarana dan prasarana terdata',
                'ikon' => 'domain',
            ];
        }
    @endphp

    {{-- Sapaan dan identitas peran pengguna --}}
    <section
        aria-labelledby="judul-sapaan-dashboard"
        class="relative overflow-hidden rounded-md border border-light-primary-container bg-light-primary px-gutter-lg py-gutter-lg text-light-on-primary lg:px-gutter-xl lg:py-gutter-xl"
    >
        <div aria-hidden="true" class="pointer-events-none absolute -right-16 -top-20 h-56 w-56 rounded-full border border-light-primary-container"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 right-24 h-48 w-48 rounded-full border border-light-primary-container"></div>

        <div class="relative">
            <p class="font-label text-label-sm uppercase tracking-wider text-light-on-primary-container">
                {{ $sapaan }}, {{ $penggunaSaatIni?->name }}
            </p>
            <h2 id="judul-sapaan-dashboard" class="mt-2 text-balance font-headline text-headline-lg-mobile text-light-on-primary sm:text-headline-lg">
                Selamat datang di Dashboard Admin
            </h2>
            <p class="mt-3 max-w-2xl text-pretty font-body text-body-md text-light-on-primary-container/90">
                @if ($isAdmin)
                    Sebagai Admin, Anda memiliki akses ke seluruh modul pengelolaan, termasuk manajemen akun pengguna.
                @else
                    Sebagai Editor, Anda dapat mengelola seluruh modul konten portal. Manajemen pengguna hanya dapat diakses oleh admin.
                @endif
            </p>

            <div class="mt-5 flex flex-wrap items-center gap-gutter-sm">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-light-primary-container px-gutter-md py-gutter-xs font-label text-label-sm text-light-on-primary">
                    <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">verified_user</span>
                    <span>Peran: {{ $penggunaSaatIni?->role?->label() }}</span>
                </span>
                <a
                    href="{{ route('beranda') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-gutter-xs rounded border border-light-primary-container px-gutter-md py-gutter-xs font-label text-label-sm text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-on-primary/60"
                >
                    <span>Lihat Portal Publik</span>
                    <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">open_in_new</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Ringkasan jumlah data --}}
    <section aria-label="Ringkasan Jumlah Data" class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($kartuStatistik as $kartu)
            <article class="flex items-center justify-between gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
                <div class="flex min-w-0 flex-col gap-gutter-xs">
                    <p class="font-label text-label-md text-light-on-surface-variant">{{ $kartu['label'] }}</p>
                    <p id="{{ $kartu['id'] }}" class="font-display text-headline-lg text-light-primary tabular-nums">
                        {{ number_format((int) $kartu['nilai'], 0, ',', '.') }}
                    </p>
                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $kartu['keterangan'] }}</p>
                </div>
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-md bg-light-secondary-container text-light-on-secondary-container" aria-hidden="true">
                    <span class="material-symbols-outlined" style="font-size: 22px;">{{ $kartu['ikon'] }}</span>
                </span>
            </article>
        @endforeach
    </section>

    {{-- Daftar konten terbaru dan akses cepat --}}
    <section class="grid grid-cols-1 items-start gap-gutter-lg lg:grid-cols-12 lg:gap-gutter-xl">
        <div class="min-w-0 rounded-md border border-light-outline-variant bg-light-surface-container-lowest lg:col-span-8">
            <div class="flex flex-col gap-gutter-xs border-b border-light-outline-variant px-gutter-lg py-gutter-md sm:flex-row sm:items-center sm:justify-between sm:gap-gutter-md">
                <div>
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Berita Terbaru</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Lima berita terbaru berdasarkan tanggal publikasi.</p>
                </div>
                <span class="inline-flex items-center gap-1.5 self-start rounded-full bg-light-surface-container-low px-gutter-sm py-gutter-xs font-label text-label-sm text-light-on-surface-variant sm:self-auto">
                    <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">newspaper</span>
                    <span class="tabular-nums">{{ $stats['news_total'] }}</span>
                    <span>berita</span>
                </span>
            </div>

            @if ($latestNews->isEmpty())
                <div class="flex flex-col items-center gap-gutter-sm px-gutter-lg py-section-sm text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-light-surface-container-low text-light-on-surface-variant" aria-hidden="true">
                        <span class="material-symbols-outlined" style="font-size: 24px;">newspaper</span>
                    </span>
                    <p class="font-title text-title-md text-light-on-surface">Belum ada berita</p>
                    <p class="max-w-sm font-body text-body-sm text-light-on-surface-variant">Berita yang ditambahkan melalui panel admin akan tampil di ringkasan ini.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[600px] border-collapse text-left">
                        <thead class="border-b border-light-outline-variant bg-light-surface-container-low">
                            <tr>
                                <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Judul Berita</th>
                                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Kategori</th>
                                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Tanggal</th>
                                <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @foreach ($latestNews as $berita)
                                <tr class="transition-colors duration-state-change hover:bg-light-surface-container-low">
                                    <td class="px-gutter-lg py-gutter-md font-title text-title-sm text-light-on-surface">{{ $berita->title }}</td>
                                    <td class="whitespace-nowrap px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant">{{ $berita->category }}</td>
                                    <td class="whitespace-nowrap px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums">
                                        @if ($berita->published_at)
                                            <time datetime="{{ $berita->published_at->toDateString() }}">{{ $berita->published_at->locale('id')->translatedFormat('d M Y') }}</time>
                                        @else
                                            <span>—</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-gutter-lg py-gutter-md">
                                        @if ($berita->is_published)
                                            <span class="inline-flex items-center rounded-full bg-light-secondary-container px-gutter-sm py-gutter-xs font-label text-label-sm text-light-on-secondary-container">Terpublikasi</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-light-surface-container-high px-gutter-sm py-gutter-xs font-label text-label-sm text-light-on-surface-variant">Draf</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="flex min-w-0 flex-col gap-gutter-lg lg:col-span-4">
            <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
                <div class="border-b border-light-outline-variant px-gutter-lg py-gutter-md">
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Pengumuman Terbaru</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Empat pengumuman terbaru kampus.</p>
                </div>

                @if ($latestAnnouncements->isEmpty())
                    <div class="flex flex-col items-center gap-gutter-sm px-gutter-lg py-section-sm text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-light-surface-container-low text-light-on-surface-variant" aria-hidden="true">
                            <span class="material-symbols-outlined" style="font-size: 24px;">campaign</span>
                        </span>
                        <p class="font-title text-title-md text-light-on-surface">Belum ada pengumuman</p>
                        <p class="max-w-xs font-body text-body-sm text-light-on-surface-variant">Pengumuman terbaru kampus akan tampil di sini setelah ditambahkan.</p>
                    </div>
                @else
                    <ul class="flex flex-col gap-gutter-md px-gutter-lg py-gutter-md">
                        @foreach ($latestAnnouncements as $pengumuman)
                            <li class="flex flex-col gap-1.5 border-b border-light-outline-variant pb-gutter-md last:border-b-0 last:pb-0">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-label text-label-sm text-light-primary">{{ $pengumuman->category }}</span>
                                    @if ($pengumuman->is_published)
                                        <span class="inline-flex items-center rounded-full bg-light-secondary-container px-gutter-sm py-gutter-xs font-label text-label-sm text-light-on-secondary-container">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-light-surface-container-high px-gutter-sm py-gutter-xs font-label text-label-sm text-light-on-surface-variant">Draf</span>
                                    @endif
                                </div>
                                <p class="font-title text-title-sm text-light-on-surface">{{ $pengumuman->title }}</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                                    @if ($pengumuman->published_at)
                                        <time datetime="{{ $pengumuman->published_at->toDateString() }}">{{ $pengumuman->published_at->locale('id')->translatedFormat('j F Y') }}</time>
                                    @else
                                        <span>Tanggal belum ditentukan</span>
                                    @endif
                                </p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            @if ($isAdmin)
                <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
                    <div class="flex items-start gap-gutter-md">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-md bg-light-secondary-container text-light-on-secondary-container" aria-hidden="true">
                            <span class="material-symbols-outlined" style="font-size: 22px;">group</span>
                        </span>
                        <div class="min-w-0">
                            <h2 class="font-headline text-headline-sm text-light-on-surface">Manajemen Pengguna</h2>
                            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">
                                Kelola akun admin dan editor portal. Modul ini hanya dapat diakses oleh admin.
                            </p>
                            <a
                                href="{{ route('admin.users.index') }}"
                                class="mt-3 inline-flex items-center gap-gutter-xs rounded font-label text-label-lg text-light-primary transition-colors duration-state-change hover:text-light-primary-container hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
                            >
                                <span>Buka Manajemen Pengguna</span>
                                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </section>
            @else
                <section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
                    <div class="flex items-start gap-gutter-md">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-md bg-light-secondary-container text-light-on-secondary-container" aria-hidden="true">
                            <span class="material-symbols-outlined" style="font-size: 22px;">edit_note</span>
                        </span>
                        <div class="min-w-0">
                            <h2 class="font-headline text-headline-sm text-light-on-surface">Akses Editor</h2>
                            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">
                                Peran Editor mencakup pengelolaan profil kampus, galeri kegiatan, berita, pengumuman, program studi, dan fasilitas. Manajemen pengguna hanya tersedia untuk Admin.
                            </p>
                        </div>
                    </div>
                </section>
            @endif
        </div>
    </section>
@endsection
