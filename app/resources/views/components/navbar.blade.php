@props(['branch'])

@php
    $navItems = [
        [
            'label' => 'Beranda',
            'url' => route('beranda'),
            'active' => request()->routeIs('beranda'),
        ],
        [
            'label' => 'Profil Kampus',
            'url' => route('profil'),
            'active' => request()->routeIs('profil'),
        ],
        [
            'label' => 'Program Studi',
            'url' => route('program-studi'),
            'active' => request()->routeIs('program-studi'),
        ],
        [
            'label' => 'Galeri Kegiatan',
            'url' => route('galeri'),
            'active' => request()->routeIs('galeri'),
        ],
        [
            'label' => 'Berita',
            'url' => route('berita.index'),
            'active' => request()->routeIs('berita.*'),
        ],
        [
            'label' => 'Pengumuman',
            'url' => route('beranda') . '#pengumuman',
            'active' => false,
        ],
        [
            'label' => 'Fasilitas',
            'url' => route('fasilitas'),
            'active' => request()->routeIs('fasilitas'),
        ],
    ];
@endphp

<header
    x-data="{ mobileMenuOpen: false }"
    @keydown.escape.window="mobileMenuOpen = false"
    class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant"
>
    <div class="max-w-[1240px] mx-auto px-gutter-md lg:px-gutter-lg h-16 lg:h-20 flex items-center justify-between gap-gutter-sm lg:gap-gutter-lg">
        <a href="{{ route('beranda') }}" class="flex items-center gap-gutter-sm lg:gap-gutter-md min-w-0">
            <div class="w-9 h-9 lg:w-11 lg:h-11 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px] lg:text-[24px]" aria-hidden="true">account_balance</span>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-title text-title-sm lg:text-title-md text-light-primary leading-tight truncate">{{ $branch['portal_name'] }}</span>
                <span class="hidden sm:block font-body text-body-sm text-light-on-surface-variant truncate">{{ $branch['tagline'] }}</span>
            </div>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-md xl:gap-gutter-lg">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['url'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="{{ $item['active']
                        ? 'font-label text-label-lg text-light-primary bg-light-secondary-container/60 px-gutter-sm py-gutter-xs rounded'
                        : 'font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change px-gutter-xs py-gutter-xs' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-gutter-sm shrink-0">
            <a
                href="{{ route('login') }}"
                class="hidden xl:inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-[40px] rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                <span>Portal Admin</span>
            </a>

            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                :aria-expanded="mobileMenuOpen.toString()"
                aria-expanded="false"
                aria-controls="mobile-nav"
                aria-label="Buka menu navigasi"
                class="xl:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant hover:bg-light-surface-container transition-colors duration-state-change"
            >
                <span class="material-symbols-outlined text-[22px]" x-show="!mobileMenuOpen" aria-hidden="true">menu</span>
                <span class="material-symbols-outlined text-[22px]" x-show="mobileMenuOpen" x-cloak aria-hidden="true">close</span>
            </button>
        </div>
    </div>

    <nav
        id="mobile-nav"
        x-show="mobileMenuOpen"
        x-cloak
        x-transition.origin.top
        aria-label="Navigasi Mobile"
        class="xl:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-md"
    >
        <ul class="flex flex-col gap-gutter-xs">
            @foreach ($navItems as $item)
                <li>
                    <a
                        href="{{ $item['url'] }}"
                        @click="mobileMenuOpen = false"
                        @if ($item['active']) aria-current="page" @endif
                        class="block px-gutter-sm py-gutter-sm rounded font-label text-label-lg transition-colors duration-state-change {{ $item['active']
                            ? 'bg-light-secondary-container/60 text-light-primary'
                            : 'text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-primary' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
            <li>
                <a
                    href="{{ route('login') }}"
                    class="block px-gutter-sm py-gutter-sm rounded font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-primary transition-colors duration-state-change"
                >
                    Portal Admin
                </a>
            </li>
        </ul>
    </nav>
</header>