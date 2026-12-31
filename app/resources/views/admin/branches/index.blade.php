@extends('layouts.admin')

@section('title', 'Profil Kampus Cabang')
@section('page_title', 'Profil Kampus Cabang')
@section('page_description', 'Kelola profil cabang dan tentukan cabang utama portal')

@section('content')
    <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="font-label text-label-sm uppercase tracking-wider text-light-primary/75">Modul Khusus Project 33</p>
            <h2 class="mt-1 font-headline text-headline-lg-mobile text-light-on-surface sm:text-headline-lg">Profil Kampus Cabang</h2>
            <p class="mt-2 max-w-2xl font-body text-body-md text-light-on-surface-variant">
                Setiap cabang memiliki profil lengkap. Cabang utama menjadi sumber profil dan seluruh konten publik portal.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm">
            <span class="inline-flex items-center gap-2 self-start rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-xs font-label text-label-md text-light-on-surface-variant">
                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">apartment</span>
                <span>Total</span>
                <span class="font-mono text-mono-sm text-light-primary tabular-nums">{{ $branches->total() }}</span>
                <span>cabang</span>
            </span>
            <a
                href="{{ route('admin.branches.create') }}"
                class="inline-flex min-h-10 items-center justify-center gap-gutter-xs rounded bg-light-primary px-gutter-md py-gutter-sm font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
            >
                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">add</span>
                <span>Tambah Cabang</span>
            </a>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-2 rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-sm text-light-on-surface-variant">
        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">info</span>
        <span>
            Cabang pertama yang dibuat otomatis menjadi cabang utama. Untuk memindahkan peran cabang utama, gunakan aksi
            <span class="font-label text-label-md text-light-on-surface">Jadikan Utama</span>. Konten yang sudah ada tidak dipindahkan antar cabang.
        </span>
    </div>

    <section class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
        <div class="border-b border-light-outline-variant px-gutter-lg py-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Daftar Cabang</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Cabang utama ditampilkan lebih dahulu, lalu cabang lain berdasarkan nama.</p>
        </div>

        @if ($branches->isEmpty())
            <x-admin.empty-state
                icon="apartment"
                title="Belum ada profil cabang"
                description="Tambahkan profil cabang pertama. Cabang pertama akan otomatis menjadi cabang utama portal."
            />
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] border-collapse text-left">
                    <thead class="border-b border-light-outline-variant bg-light-surface-container-low">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Cabang</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Kontak</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Konten Terkait</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Status</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm text-right font-label text-label-md text-light-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($branches as $cabang)
                            @php
                                $jumlahKonten = $cabang->news_count + $cabang->announcements_count + $cabang->gallery_items_count + $cabang->study_programs_count + $cabang->facilities_count;
                                $rincianKonten = [
                                    'Berita' => $cabang->news_count,
                                    'Pengumuman' => $cabang->announcements_count,
                                    'Galeri' => $cabang->gallery_items_count,
                                    'Prodi' => $cabang->study_programs_count,
                                    'Fasilitas' => $cabang->facilities_count,
                                ];
                            @endphp
                            <tr class="align-top transition-colors duration-state-change hover:bg-light-surface-container-low">
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex items-start gap-gutter-sm">
                                        @if ($cabang->hero_image)
                                            <img src="{{ content_image_url($cabang->hero_image) }}" alt="" class="h-14 w-20 shrink-0 rounded border border-light-outline-variant object-cover">
                                        @else
                                            <span class="flex h-14 w-20 shrink-0 items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant" aria-hidden="true">
                                                <span class="material-symbols-outlined" style="font-size: 22px;">apartment</span>
                                            </span>
                                        @endif
                                        <div class="flex min-w-0 flex-col gap-0.5">
                                            <span class="font-title text-title-sm text-light-on-surface">{{ $cabang->name }}</span>
                                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $cabang->short_name }} · {{ $cabang->portal_name }}</span>
                                            <span class="break-all font-mono text-mono-sm text-light-on-surface-variant">{{ $cabang->slug }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-gutter-md">
                                    <div class="flex flex-col gap-0.5 font-body text-body-sm text-light-on-surface-variant">
                                        <span class="text-light-on-surface">{{ $cabang->email }}</span>
                                        <span>{{ $cabang->phone }}</span>
                                        <span class="max-w-[220px]">{{ $cabang->address_short ?: $cabang->address }}</span>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-gutter-md">
                                    <div class="flex flex-col gap-1 font-body text-body-sm text-light-on-surface-variant">
                                        <span class="font-label text-label-md {{ $jumlahKonten > 0 ? 'text-light-on-surface' : '' }}">
                                            {{ $jumlahKonten }} data
                                        </span>
                                        <ul class="flex flex-wrap gap-1">
                                            @foreach ($rincianKonten as $label => $jumlah)
                                                @if ($jumlah > 0)
                                                    <li class="inline-flex items-center rounded-full border border-light-outline-variant bg-light-surface-container-low px-2 py-0.5 font-label text-label-sm">
                                                        {{ $label }}: {{ $jumlah }}
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-gutter-md">
                                    <div class="flex flex-col items-start gap-1.5">
                                        @if ($cabang->isMain())
                                            <x-admin.status-badge variant="primary">
                                                <span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">star</span>
                                                Cabang Utama
                                            </x-admin.status-badge>
                                        @else
                                            <x-admin.status-badge>Cabang Pendukung</x-admin.status-badge>
                                        @endif
                                        @if ($cabang->founded)
                                            <span class="font-body text-body-sm text-light-on-surface-variant">Berdiri {{ $cabang->founded }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-col items-end gap-gutter-xs">
                                        <div class="flex flex-wrap justify-end gap-gutter-xs">
                                            <a
                                                href="{{ route('admin.branches.edit', $cabang) }}"
                                                class="inline-flex min-h-9 items-center justify-center gap-1 rounded border border-light-outline-variant px-gutter-sm py-1.5 font-label text-label-md text-light-primary transition-colors hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
                                            >
                                                <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">edit</span>
                                                <span>Edit</span>
                                            </a>

                                            @if (! $cabang->isMain())
                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.branches.promote', $cabang) }}"
                                                    onsubmit="return confirm('Jadikan {{ addslashes($cabang->name) }} sebagai cabang utama? Konten yang sudah ada tidak dipindahkan; halaman publik akan menampilkan profil dan konten cabang ini.')"
                                                >
                                                    @csrf
                                                    <button
                                                        type="submit"
                                                        class="inline-flex min-h-9 items-center justify-center gap-1 rounded border border-light-primary/30 bg-light-secondary-container px-gutter-sm py-1.5 font-label text-label-md text-light-on-secondary-container transition-colors hover:bg-light-primary hover:text-light-on-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
                                                    >
                                                        <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">star</span>
                                                        <span>Jadikan Utama</span>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                        @if (! $cabang->isMain())
                                            @if ($jumlahKonten > 0)
                                                <p class="max-w-[240px] text-right font-body text-body-sm text-light-on-surface-variant">
                                                    Tidak dapat dihapus: masih memiliki {{ $jumlahKonten }} data konten terkait. Tangani atau hapus seluruh konten cabang ini terlebih dahulu.
                                                </p>
                                            @else
                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.branches.destroy', $cabang) }}"
                                                    onsubmit="return confirm('Hapus cabang {{ addslashes($cabang->name) }}? Tindakan tidak dapat dibatalkan.')"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="inline-flex min-h-9 items-center justify-center gap-1 rounded border border-red-200 px-gutter-sm py-1.5 font-label text-label-md text-red-700 transition-colors hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-300"
                                                    >
                                                        <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">delete</span>
                                                        <span>Hapus</span>
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{ $branches->links('admin.partials.pagination', ['label' => 'cabang']) }}
    </section>
@endsection
