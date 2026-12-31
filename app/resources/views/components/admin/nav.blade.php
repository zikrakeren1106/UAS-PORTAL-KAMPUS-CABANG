@props(['mobile' => false])

@php
    $pengguna = auth()->user();
    $isAdmin = $pengguna?->isAdmin() ?? false;

    $grupNavigasi = [
        [
            'judul' => 'Utama',
            'item' => [
                [
                    'label' => 'Ringkasan Data',
                    'ikon' => 'dashboard',
                    'route' => 'admin.dashboard',
                    'aktif' => 'admin.dashboard',
                ],
                [
                    'label' => 'Profil Kampus',
                    'ikon' => 'apartment',
                    'route' => 'admin.branches.index',
                    'aktif' => 'admin.branches.*',
                ],
            ],
        ],
        [
            'judul' => 'Konten Publik',
            'item' => [
                [
                    'label' => 'Berita',
                    'ikon' => 'newspaper',
                    'route' => 'admin.news.index',
                    'aktif' => 'admin.news.*',
                ],
                [
                    'label' => 'Pengumuman',
                    'ikon' => 'campaign',
                    'route' => 'admin.announcements.index',
                    'aktif' => 'admin.announcements.*',
                ],
                [
                    'label' => 'Galeri Kegiatan',
                    'ikon' => 'photo_library',
                    'route' => 'admin.gallery.index',
                    'aktif' => 'admin.gallery.*',
                ],
            ],
        ],
        [
            'judul' => 'Akademik & Sistem',
            'item' => [
                [
                    'label' => 'Program Studi',
                    'ikon' => 'school',
                    'route' => 'admin.programs.index',
                    'aktif' => 'admin.programs.*',
                ],
                [
                    'label' => 'Fasilitas',
                    'ikon' => 'domain',
                    'route' => 'admin.facilities.index',
                    'aktif' => 'admin.facilities.*',
                ],
                [
                    'label' => 'Pengguna',
                    'ikon' => 'group',
                    'route' => 'admin.users.index',
                    'aktif' => 'admin.users.*',
                    'admin_only' => true,
                ],
            ],
        ],
    ];

    $kelasDasar = 'flex w-full items-center gap-gutter-sm rounded px-gutter-md py-gutter-sm font-label text-label-lg transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-on-primary/60';
@endphp

<nav aria-label="{{ $mobile ? 'Menu Pengelolaan Admin Mobile' : 'Menu Pengelolaan Admin' }}" class="flex flex-col gap-gutter-lg">
    @foreach ($grupNavigasi as $grup)
        @php
            $daftarItem = array_filter(
                $grup['item'],
                fn (array $item): bool => ! ($item['admin_only'] ?? false) || $isAdmin
            );
        @endphp

        @if ($daftarItem !== [])
            <div class="flex flex-col gap-gutter-xs">
                <span class="px-gutter-md font-label text-label-sm uppercase tracking-wider text-light-on-primary-container/75">{{ $grup['judul'] }}</span>

                @foreach ($daftarItem as $item)
                    @if (! empty($item['route']))
                        @php
                            $aktif = request()->routeIs($item['aktif']);
                        @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            @if ($aktif) aria-current="page" @endif
                            @if ($mobile) x-on:click="mobileNavOpen = false" @endif
                            @class([
                                $kelasDasar,
                                'bg-light-primary-container text-light-on-primary' => $aktif,
                                'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' => ! $aktif,
                            ])
                        >
                            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">{{ $item['ikon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @else
                        <span
                            aria-disabled="true"
                            title="Modul akan tersedia pada tahap berikutnya"
                            class="{{ $kelasDasar }} cursor-not-allowed text-light-on-primary-container/60"
                        >
                            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">{{ $item['ikon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                            <span class="ml-auto rounded-full bg-light-primary-container px-2 py-0.5 font-label text-[10px] uppercase tracking-wide text-light-on-primary-container">
                                Segera
                            </span>
                        </span>
                    @endif
                @endforeach
            </div>
        @endif
    @endforeach
</nav>
