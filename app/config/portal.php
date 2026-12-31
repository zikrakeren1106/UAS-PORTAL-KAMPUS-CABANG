<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Kategori Konten Portal
    |--------------------------------------------------------------------------
    |
    | Daftar kategori berikut menjadi sumber tunggal untuk validasi Form
    | Request, filter di halaman admin, serta filter kategori di halaman
    | publik. Nilai harus selaras dengan konten yang sudah tampil di
    | frontend Tugas 8.
    |
    */

    'gallery_categories' => [
        'Akademik',
        'Riset & Inovasi',
        'Kemahasiswaan',
    ],

    'news_categories' => [
        'Akademik',
        'Kemahasiswaan',
        'Kegiatan',
        'Riset & Inovasi',
    ],

    'announcement_categories' => [
        'Akademik',
        'Beasiswa',
        'Kampus',
        'Kemahasiswaan',
    ],

    /*
    |--------------------------------------------------------------------------
    | Jenjang Program Studi
    |--------------------------------------------------------------------------
    */

    'degrees' => [
        'D3',
        'D4',
        'S1',
        'S2',
    ],

    /*
    |--------------------------------------------------------------------------
    | Paginasi
    |--------------------------------------------------------------------------
    |
    | Halaman publik berita mempertahankan 4 item per halaman seperti pada
    | frontend Tugas 8, sedangkan daftar data di halaman admin memakai 10.
    |
    */

    'pagination' => [
        'public_news' => 4,
        'admin' => 10,
    ],

    /*
    |--------------------------------------------------------------------------
    | Penyimpanan Gambar Upload Admin
    |--------------------------------------------------------------------------
    |
    | Disk default lokal adalah "uploads" (public/uploads). Untuk mode online,
    | gunakan "supabase" melalui environment tanpa mengubah kode aplikasi.
    | Path di database selalu berbentuk "uploads/{folder}/{nama}.{ext}".
    |
    */

    'uploads' => [
        'disk' => env('PORTAL_UPLOAD_DISK') ?: 'uploads',
    ],

    /*
    |--------------------------------------------------------------------------
    | Akun Demo Seeder
    |--------------------------------------------------------------------------
    |
    | Password akun demo WAJIB berasal dari .env lokal. Tidak ada nilai
    | default password di repository ini; UserSeeder akan gagal cepat bila
    | environment variable password kosong.
    |
    */

    'seed' => [
        'admin' => [
            'name' => 'Administrator Kampus',
            'email' => env('SEED_ADMIN_EMAIL', 'admin@kampuscabang.ac.id'),
            'password' => env('SEED_ADMIN_PASSWORD'),
        ],
        'editor' => [
            'name' => 'Editor Kampus',
            'email' => env('SEED_EDITOR_EMAIL', 'editor@kampuscabang.ac.id'),
            'password' => env('SEED_EDITOR_PASSWORD'),
        ],
    ],

];
