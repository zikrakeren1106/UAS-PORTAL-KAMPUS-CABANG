<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Admin — Portal Kampus Cabang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=PT+Mono&family=PT+Sans:wght@400;700&family=PT+Serif:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-light-surface font-body text-light-on-surface antialiased">
    <main class="grid min-h-screen lg:grid-cols-12">
        {{-- Panel identitas institusi (desktop) --}}
        <section aria-label="Identitas Portal Kampus Cabang" class="relative hidden overflow-hidden bg-light-primary px-10 py-12 text-light-on-primary lg:col-span-5 lg:flex lg:flex-col lg:justify-between xl:px-14">
            <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full border border-light-primary-container"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 -left-20 h-80 w-80 rounded-full border border-light-primary-container"></div>
            <div aria-hidden="true" class="pointer-events-none absolute right-12 top-1/3 h-px w-28 bg-light-primary-container"></div>

            <div class="relative flex items-center gap-gutter-sm">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded bg-light-surface-container-lowest text-light-primary">
                    <span class="material-symbols-outlined" style="font-size: 24px;" aria-hidden="true">account_balance</span>
                </span>
                <span class="flex flex-col">
                    <span class="font-title text-title-md text-light-on-primary">Portal Kampus Cabang</span>
                    <span class="font-body text-body-sm text-light-on-primary-container">Panel Admin · Proyek 33</span>
                </span>
            </div>

            <div class="relative max-w-lg py-12">
                <p class="font-label text-label-md uppercase tracking-wider text-light-on-primary-container">Sistem Pengelolaan Konten</p>
                <h1 class="mt-4 text-balance font-display text-headline-lg leading-tight text-light-on-primary xl:text-display-lg">
                    Mengelola Informasi Kampus dengan Tertib.
                </h1>
                <p class="mt-5 text-pretty font-body text-body-lg text-light-on-primary-container/90">
                    Masuk untuk mengelola profil kampus cabang, galeri kegiatan, berita, pengumuman, program studi, serta fasilitas kampus.
                </p>

                <ul class="mt-8 flex flex-col gap-4">
                    <li class="flex items-start gap-gutter-sm">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-light-primary-container text-light-on-primary-container">
                            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">apartment</span>
                        </span>
                        <span class="font-body text-body-md text-light-on-primary-container">
                            Profil Kampus Cabang dan Galeri Kegiatan terkelola dalam satu portal.
                        </span>
                    </li>
                    <li class="flex items-start gap-gutter-sm">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-light-primary-container text-light-on-primary-container">
                            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">edit_note</span>
                        </span>
                        <span class="font-body text-body-md text-light-on-primary-container">
                            Konten publik diperbarui langsung dari panel admin.
                        </span>
                    </li>
                    <li class="flex items-start gap-gutter-sm">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-light-primary-container text-light-on-primary-container">
                            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">verified_user</span>
                        </span>
                        <span class="font-body text-body-md text-light-on-primary-container">
                            Akses diatur sesuai peran admin dan editor.
                        </span>
                    </li>
                </ul>
            </div>

            <div class="relative flex items-center justify-between gap-gutter-md border-t border-light-primary-container pt-6">
                <span class="font-body text-body-sm text-light-on-primary-container">© 2026 Kampus Cabang · Proyek 33</span>
                <span class="font-label text-label-sm uppercase tracking-wider text-light-on-primary-container/80">Portal Resmi</span>
            </div>
        </section>

        {{-- Area formulir login --}}
        <section aria-label="Formulir masuk admin" class="flex min-h-screen flex-col bg-light-surface lg:col-span-7">
            <div class="flex items-center justify-between px-gutter-lg pt-6 lg:hidden">
                <div class="flex items-center gap-gutter-sm">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-light-primary text-light-on-primary">
                        <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">account_balance</span>
                    </span>
                    <span class="flex flex-col">
                        <span class="font-title text-title-sm text-light-on-surface">Portal Kampus Cabang</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Panel Admin · Proyek 33</span>
                    </span>
                </div>
            </div>

            <div class="flex flex-1 items-center justify-center px-gutter-lg py-10 sm:px-10">
                <div class="w-full max-w-md">
                    <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-6 shadow-sm sm:p-8">
                        <div class="flex items-start gap-gutter-md">
                            <span class="hidden h-11 w-11 shrink-0 items-center justify-center rounded bg-light-primary-container text-light-on-primary-container sm:flex">
                                <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">lock</span>
                            </span>
                            <div>
                                <p class="font-label text-label-sm uppercase tracking-wider text-light-primary/75">Akses Terbatas</p>
                                <h2 class="mt-1 font-display text-headline-md text-light-on-surface sm:text-headline-lg">Masuk ke Panel Admin</h2>
                            </div>
                        </div>

                        <p class="mt-4 font-body text-body-md text-light-on-surface-variant">
                            Gunakan email dan password akun admin atau editor Anda untuk melanjutkan.
                        </p>

                        @if (session('status'))
                            <div role="status" class="mt-6 flex items-start gap-gutter-sm rounded border border-success/25 bg-success/10 px-gutter-md py-gutter-sm text-body-md text-success">
                                <span class="material-symbols-outlined mt-0.5 shrink-0" style="font-size: 20px;" aria-hidden="true">check_circle</span>
                                <span>{{ session('status') }}</span>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div role="alert" class="mt-6 flex items-start gap-gutter-sm rounded border border-light-error/30 bg-light-error-container px-gutter-md py-gutter-sm text-light-on-error-container">
                                <span class="material-symbols-outlined mt-0.5 shrink-0 text-light-error" style="font-size: 20px;" aria-hidden="true">error</span>
                                <div>
                                    <p class="font-label text-label-md">Masuk belum berhasil</p>
                                    <p class="mt-1 font-body text-body-sm">Periksa kembali data yang Anda masukkan.</p>
                                </div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.store') }}" class="mt-6 flex flex-col gap-gutter-lg" novalidate>
                            @csrf

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="email" class="font-label text-label-lg text-light-on-surface">Email</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined pointer-events-none absolute left-gutter-md top-1/2 -translate-y-1/2 text-light-on-surface-variant" style="font-size: 20px;" aria-hidden="true">mail</span>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        value="{{ old('email') }}"
                                        required
                                        autofocus
                                        autocomplete="username"
                                        inputmode="email"
                                        placeholder="nama@kampuscabang.ac.id"
                                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                        @error('email') aria-describedby="email-error" @enderror
                                        class="w-full rounded border bg-light-surface-container-lowest py-3 pl-11 pr-gutter-md font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/60 transition-colors duration-state-change focus:outline-none focus:ring-2 {{ $errors->has('email') ? 'border-light-error focus:border-light-error focus:ring-light-error/20' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary/20' }}"
                                    >
                                </div>
                                @error('email')
                                    <p id="email-error" class="font-body text-body-sm text-light-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-gutter-xs" x-data="{ showPassword: false }">
                                <label for="password" class="font-label text-label-lg text-light-on-surface">Password</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined pointer-events-none absolute left-gutter-md top-1/2 -translate-y-1/2 text-light-on-surface-variant" style="font-size: 20px;" aria-hidden="true">lock</span>
                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        x-bind:type="showPassword ? 'text' : 'password'"
                                        required
                                        autocomplete="current-password"
                                        placeholder="Masukkan password Anda"
                                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                        @error('password') aria-describedby="password-error" @enderror
                                        class="w-full rounded border bg-light-surface-container-lowest py-3 pl-11 pr-12 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/60 transition-colors duration-state-change focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-light-error focus:border-light-error focus:ring-light-error/20' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary/20' }}"
                                    >
                                    <button
                                        type="button"
                                        x-on:click="showPassword = ! showPassword"
                                        x-bind:aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                        aria-label="Tampilkan password"
                                        class="absolute right-2 top-1/2 inline-flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded text-light-on-surface-variant transition-colors duration-state-change hover:bg-light-surface-container hover:text-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30"
                                    >
                                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true" x-show="! showPassword">visibility</span>
                                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true" x-show="showPassword" x-cloak>visibility_off</span>
                                    </button>
                                </div>
                                @error('password')
                                    <p id="password-error" class="font-body text-body-sm text-light-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center gap-gutter-sm rounded bg-light-primary px-gutter-lg py-3 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/40 focus-visible:ring-offset-2"
                            >
                                <span>Masuk ke Dashboard</span>
                                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">login</span>
                            </button>
                        </form>

                        <div class="mt-6 flex items-center justify-between gap-gutter-md border-t border-light-surface-container-high pt-gutter-md">
                            <a href="{{ route('beranda') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary transition-colors duration-state-change hover:text-light-primary-container hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary/30">
                                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_back</span>
                                <span>Kembali ke Portal Publik</span>
                            </a>
                            <span class="hidden font-body text-body-sm text-light-on-surface-variant sm:inline">Akses karyawan kampus</span>
                        </div>
                    </div>

                    <p class="mt-6 text-center font-body text-body-sm text-light-on-surface-variant">
                        Halaman ini hanya untuk pengelola konten Kampus Cabang.
                    </p>
                </div>
            </div>

            <footer class="px-gutter-lg pb-6 text-center font-body text-body-sm text-light-on-surface-variant lg:hidden">
                © 2026 Kampus Cabang · Proyek 33
            </footer>
        </section>
    </main>
</body>
</html>
