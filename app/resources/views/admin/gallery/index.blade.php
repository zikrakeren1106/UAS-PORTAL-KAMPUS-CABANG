@extends('layouts.admin')

@section('title', 'Kelola Galeri Kegiatan')
@section('page_title', 'Galeri Kegiatan')
@section('page_description', 'Kelola dokumentasi kegiatan kampus untuk cabang utama')

@section('content')
    <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="font-label text-label-sm uppercase tracking-wider text-light-primary/75">Modul Khusus Project 33</p>
            <h2 class="mt-1 font-headline text-headline-lg-mobile text-light-on-surface sm:text-headline-lg">Galeri Kegiatan</h2>
            <p class="mt-2 max-w-2xl font-body text-body-md text-light-on-surface-variant">
                Dokumentasi foto kegiatan kampus. Setiap item terikat pada cabang utama aktif dan tampil di halaman galeri publik.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm">
            <span class="inline-flex items-center gap-2 self-start rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-xs font-label text-label-md text-light-on-surface-variant">
                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">photo_library</span>
                <span>Total</span>
                <span class="font-mono text-mono-sm text-light-primary tabular-nums">{{ $gallery->total() }}</span>
                <span>dokumentasi</span>
            </span>
            @if ($mainBranch)
                <a
                    href="{{ route('admin.gallery.create') }}"
                    class="inline-flex min-h-10 items-center justify-center gap-gutter-xs rounded bg-light-primary px-gutter-md py-gutter-sm font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2"
                >
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">add</span>
                    <span>Tambah Dokumentasi</span>
                </a>
            @endif
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-2 rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-sm text-light-on-surface-variant">
        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">apartment</span>
        @if ($mainBranch)
            <span>Cabang utama aktif:</span>
            <span class="font-label text-label-md text-light-on-surface">{{ $mainBranch->name }}</span>
        @else
            <span>Belum ada profil cabang. Buat profil cabang terlebih dahulu sebelum menambahkan dokumentasi galeri.</span>
        @endif
    </div>

    <section class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
        <div class="border-b border-light-outline-variant px-gutter-lg py-gutter-md">
            <h3 class="font-headline text-headline-sm text-light-on-surface">Daftar Dokumentasi</h3>
            <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">Urut dari tanggal kegiatan terbaru.</p>
        </div>

        @if ($gallery->isEmpty())
            <x-admin.empty-state
                icon="photo_library"
                title="Belum ada dokumentasi galeri"
                description="Dokumentasi kegiatan yang ditambahkan untuk cabang utama akan tampil pada daftar ini."
            />
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[740px] border-collapse text-left">
                    <thead class="border-b border-light-outline-variant bg-light-surface-container-low">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface-variant">Dokumentasi</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Kategori</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Tanggal Kegiatan</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface-variant">Status</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm text-right font-label text-label-md text-light-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($gallery as $item)
                            <tr class="align-top transition-colors duration-state-change hover:bg-light-surface-container-low">
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex items-start gap-gutter-sm">
                                        <img src="{{ content_image_url($item->image) }}" alt="" class="h-14 w-20 shrink-0 rounded border border-light-outline-variant object-cover">
                                        <div class="flex min-w-0 flex-col gap-0.5">
                                            <span class="font-title text-title-sm text-light-on-surface">{{ $item->title }}</span>
                                            <span class="break-all font-mono text-mono-sm text-light-on-surface-variant">{{ $item->slug }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-gutter-md font-body text-body-sm text-light-on-surface-variant">{{ $item->category }}</td>
                                <td class="whitespace-nowrap px-gutter-md py-gutter-md font-body text-body-sm text-light-on-surface-variant tabular-nums">
                                    {{ $item->event_date?->locale('id')->translatedFormat('j M Y') ?? '—' }}
                                </td>
                                <td class="px-gutter-md py-gutter-md">
                                    @if ($item->is_published)
                                        <x-admin.status-badge variant="success">Terbit</x-admin.status-badge>
                                    @else
                                        <x-admin.status-badge>Draf</x-admin.status-badge>
                                    @endif
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap justify-end gap-gutter-xs">
                                        <a
                                            href="{{ route('admin.gallery.edit', $item) }}"
                                            class="inline-flex min-h-9 items-center justify-center gap-1 rounded border border-light-outline-variant px-gutter-sm py-1.5 font-label text-label-md text-light-primary transition-colors hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
                                        >
                                            <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">edit</span>
                                            <span>Edit</span>
                                        </a>
                                        <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}" onsubmit="return confirm('Hapus dokumentasi galeri ini? Tindakan tidak dapat dibatalkan.')">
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
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{ $gallery->links('admin.partials.pagination', ['label' => 'dokumentasi galeri']) }}
    </section>
@endsection
