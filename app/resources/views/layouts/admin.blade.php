<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard Admin') — Admin Portal Kampus Cabang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=PT+Mono&family=PT+Sans:wght@400;700&family=PT+Serif:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $penggunaAdmin = auth()->user();
    $namaPengguna = $penggunaAdmin?->name ?? 'Pengguna';
    $inisialPengguna = \Illuminate\Support\Str::of($namaPengguna)
        ->explode(' ')
        ->filter()
        ->take(2)
        ->map(fn (string $bagian): string => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($bagian, 0, 1)))
        ->implode('');
    $inisialPengguna = $inisialPengguna !== '' ? $inisialPengguna : 'AD';
    $labelPeran = $penggunaAdmin?->role?->label() ?? 'Pengguna';
@endphp
<body
    class="min-h-full bg-light-surface font-body text-light-on-surface antialiased"
    x-data="{ mobileNavOpen: false }"
    x-bind:class="{ 'overflow-hidden': mobileNavOpen }"
    x-on:keydown.escape.window="mobileNavOpen = false"
>
    <a
        href="#konten-admin"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded focus:bg-light-primary focus:px-gutter-md focus:py-gutter-sm focus:font-label focus:text-label-lg focus:text-light-on-primary"
    >
        Lewati ke konten utama
    </a>

    <div class="flex min-h-screen">
        {{-- Sidebar Navigasi Admin (Desktop) --}}
        <aside
            aria-label="Navigasi Admin"
            class="sticky top-0 hidden h-screen w-64 shrink-0 flex-col justify-between overflow-y-auto border-r border-light-primary-container bg-light-primary text-light-on-primary lg:flex"
        >
            <div class="flex flex-col">
                <div class="flex h-20 items-center gap-gutter-sm border-b border-light-primary-container px-gutter-lg">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-light-surface-container-lowest text-light-primary" aria-hidden="true">
                        <span class="material-symbols-outlined" style="font-size: 20px;">account_balance</span>
                    </span>
                    <span class="flex min-w-0 flex-col">
                        <span class="font-title text-title-sm leading-tight text-light-on-primary">Admin Kampus</span>
                        <span class="font-body text-body-sm text-light-on-primary-container">Portal Cabang 33</span>
                    </span>
                </div>

                <div class="p-gutter-md">
                    <x-admin.nav />
                </div>
            </div>

            <div class="border-t border-light-primary-container p-gutter-md">
                <a
                    href="{{ route('beranda') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center gap-gutter-sm rounded px-gutter-md py-gutter-sm font-label text-label-md text-light-on-primary-container transition-colors duration-state-change hover:bg-light-primary-container hover:text-light-on-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-on-primary/60"
                >
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">open_in_new</span>
                    <span>Lihat Portal Publik</span>
                    <span class="sr-only">(membuka tab baru)</span>
                </a>
            </div>
        </aside>

        {{-- Drawer Navigasi Mobile (360px - 1023px) --}}
        <div
            id="mobile-admin-nav"
            class="fixed inset-0 z-50 lg:hidden"
            x-show="mobileNavOpen"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-label="Navigasi Admin Mobile"
        >
            <div class="fixed inset-0 bg-light-primary/60" x-on:click="mobileNavOpen = false" aria-hidden="true"></div>

            <aside class="relative z-10 flex h-full w-72 max-w-[85vw] flex-col justify-between overflow-y-auto bg-light-primary text-light-on-primary shadow-md">
                <div class="flex flex-col">
                    <div class="flex h-16 items-center justify-between border-b border-light-primary-container px-gutter-md">
                        <div class="flex items-center gap-gutter-sm">
                            <span class="flex h-8 w-8 items-center justify-center rounded bg-light-surface-container-lowest text-light-primary" aria-hidden="true">
                                <span class="material-symbols-outlined" style="font-size: 18px;">account_balance</span>
                            </span>
                            <span class="font-title text-title-sm text-light-on-primary">Admin Kampus</span>
                        </div>
                        <button
                            type="button"
                            x-on:click="mobileNavOpen = false"
                            aria-label="Tutup menu admin"
                            class="flex h-9 w-9 items-center justify-center rounded text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-on-primary/60"
                        >
                            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">close</span>
                        </button>
                    </div>

                    <div class="p-gutter-md">
                        <x-admin.nav :mobile="true" />
                    </div>
                </div>

                <div class="border-t border-light-primary-container p-gutter-md">
                    <a
                        href="{{ route('beranda') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        x-on:click="mobileNavOpen = false"
                        class="flex items-center gap-gutter-sm rounded px-gutter-md py-gutter-sm font-label text-label-md text-light-on-primary-container transition-colors duration-state-change hover:bg-light-primary-container hover:text-light-on-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-on-primary/60"
                    >
                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">open_in_new</span>
                        <span>Lihat Portal Publik</span>
                        <span class="sr-only">(membuka tab baru)</span>
                    </a>
                </div>
            </aside>
        </div>

        {{-- Kolom Konten Utama --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex min-h-20 items-center justify-between gap-gutter-md border-b border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-md lg:px-gutter-xl">
                <div class="flex min-w-0 items-center gap-gutter-sm">
                    <button
                        type="button"
                        x-on:click="mobileNavOpen = true"
                        aria-label="Buka menu navigasi admin"
                        aria-controls="mobile-admin-nav"
                        x-bind:aria-expanded="mobileNavOpen ? 'true' : 'false'"
                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded border border-light-outline-variant text-light-primary transition-colors duration-state-change hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30 lg:hidden"
                    >
                        <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">menu</span>
                    </button>

                    <div class="min-w-0">
                        <h1 class="truncate font-headline text-headline-sm text-light-on-surface sm:text-headline-md">@yield('page_title', 'Dashboard Admin')</h1>
                        <p class="truncate font-body text-body-sm text-light-on-surface-variant">@yield('page_description', 'Pengelolaan konten dan data Portal Kampus Cabang')</p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-gutter-sm">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-light-outline-variant bg-light-secondary-container font-label text-label-md text-light-on-secondary-container" aria-hidden="true">
                        {{ $inisialPengguna }}
                    </span>
                    <div class="hidden flex-col text-right md:flex">
                        <span class="font-title text-title-sm leading-tight text-light-on-surface">{{ $namaPengguna }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $labelPeran }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="ml-1">
                        @csrf
                        <button
                            type="submit"
                            aria-label="Keluar dari panel admin"
                            title="Keluar dari panel admin"
                            class="inline-flex h-10 items-center justify-center gap-gutter-xs rounded border border-light-outline-variant px-gutter-sm font-label text-label-md text-light-primary transition-colors duration-state-change hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30 sm:px-gutter-md"
                        >
                            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">logout</span>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main id="konten-admin" tabindex="-1" class="flex flex-1 flex-col gap-gutter-lg p-gutter-md focus:outline-none lg:gap-gutter-xl lg:p-gutter-xl">
                @if (session('status'))
                    <div role="status" class="flex items-start gap-gutter-sm rounded-md border border-success/25 bg-success/10 px-gutter-md py-gutter-sm font-body text-body-md text-success">
                        <span class="material-symbols-outlined mt-0.5 shrink-0" style="font-size: 20px;" aria-hidden="true">check_circle</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="flex items-start gap-gutter-sm rounded-md border border-red-200 bg-red-50 px-gutter-md py-gutter-sm font-body text-body-md text-red-800">
                        <span class="material-symbols-outlined mt-0.5 shrink-0" style="font-size: 20px;" aria-hidden="true">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
