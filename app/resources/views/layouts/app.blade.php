<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') — {{ $branch['portal_name'] ?? 'Portal Kampus Cabang' }}</title>
    <meta name="description" content="@yield('meta_description', 'Portal informasi resmi Kampus Cabang untuk profil kampus, program studi, fasilitas, berita, pengumuman, dan galeri kegiatan.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=PT+Mono&family=PT+Sans:wght@400;700&family=PT+Serif:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-gutter-md focus:left-gutter-md focus:z-50 focus:px-gutter-md focus:py-gutter-sm focus:rounded focus:bg-light-primary focus:text-light-on-primary focus:font-label focus:text-label-lg">
        Lewati ke konten utama
    </a>

    <div class="min-h-screen flex flex-col">
        <x-navbar :branch="$branch" />

        <main id="konten-utama" class="flex-1">
            @yield('content')
        </main>

        <x-footer :branch="$branch" />
    </div>

    @stack('scripts')
</body>
</html>
