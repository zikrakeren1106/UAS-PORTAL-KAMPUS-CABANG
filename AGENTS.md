# AGENTS.md

## 1. Informasi Project

Nama Project: Portal Kampus Cabang  
Nomor Project: 33  
Nama Mahasiswa: Muhammad Zikra  
NIM: C030325140  

Project ini merupakan website portal informasi kampus cabang yang dikembangkan untuk memenuhi tugas Ujian Akhir Semester mata kuliah Praktik Web.

## 2. Teknologi yang Digunakan

Gunakan teknologi berikut selama pengembangan project:

- Laravel 13 sebagai framework backend.
- Blade sebagai template engine.
- Tailwind CSS untuk styling.
- Alpine.js untuk interaksi frontend.
- MySQL sebagai database lokal.
- PostgreSQL melalui Supabase sebagai database online.
- Supabase Storage untuk penyimpanan gambar.
- Google Stitch untuk desain antarmuka.
- Antigravity IDE sebagai lingkungan pengembangan.
- OpenCode sebagai AI coding agent.
- Git dan GitHub untuk version control.
- Vercel untuk deployment.

Jangan mengganti teknologi utama tanpa alasan dan persetujuan.

## 3. Struktur dan Fitur Website

Website memiliki fitur dasar portal institusi, yaitu:

1. Hero section.
2. Sambutan pimpinan kampus.
3. Berita.
4. Pengumuman.
5. Visi dan misi.
6. Program studi.
7. Fasilitas.
8. Footer.

Modul khusus project:

1. Profil Kampus Cabang.
2. Galeri Kegiatan Kampus.

Kedua modul khusus wajib tersedia pada halaman publik dan halaman CRUD admin.

## 4. Aturan Pengembangan Frontend

- Gunakan Blade untuk seluruh halaman.
- Gunakan Tailwind CSS untuk desain.
- Gunakan Alpine.js untuk interaksi sederhana.
- Buat tampilan modern, rapi, dan mudah digunakan.
- Pastikan tampilan responsif pada ukuran layar 360 px dan 1366 px.
- Sesuaikan tampilan dengan desain Google Stitch.
- Gunakan komponen dan layout yang dapat digunakan kembali.
- Pastikan navigasi website berfungsi dengan baik.

## 5. Aturan Pengembangan Backend

- Gunakan pola pengembangan Laravel yang sesuai.
- Pisahkan tanggung jawab Model, Controller, Middleware, dan View.
- Gunakan migration untuk struktur database.
- Gunakan Eloquent ORM untuk pengelolaan data.
- Terapkan validasi pada sisi server.
- Terapkan pagination pada daftar data.
- Gunakan slug unik untuk konten publik.
- Terapkan autentikasi login dan logout.
- Pastikan setiap fitur CRUD dapat berjalan dengan baik.
- Hindari kode duplikat yang tidak diperlukan.

## 6. Hak Akses Pengguna

Terdapat dua role pengguna:

### Admin

- Memiliki akses ke seluruh modul.
- Dapat mengelola seluruh data.
- Dapat menambah, melihat, mengubah, dan menghapus data.
- Dapat mengelola akun pengguna.

### Editor

- Hanya dapat mengelola konten yang ditentukan dalam PRD.
- Tidak boleh mengakses manajemen pengguna.
- Harus mendapatkan respons HTTP 403 ketika mencoba mengakses manajemen pengguna.

Pastikan pembatasan hak akses diterapkan pada backend, bukan hanya menyembunyikan tombol pada frontend.

## 7. Struktur Database

Gunakan tabel utama berikut:

- users
- branches
- gallery_items
- news
- announcements
- study_programs
- facilities

Tabel branches digunakan untuk menyimpan profil kampus cabang.

Tabel gallery_items digunakan untuk menyimpan dokumentasi kegiatan kampus.

Pastikan relasi, tipe data, validasi, dan migration disusun dengan benar.

## 8. Aturan Keamanan

- Jangan menyimpan password dalam bentuk teks biasa.
- Gunakan autentikasi Laravel.
- Terapkan otorisasi pada setiap fitur admin.
- Jangan menampilkan informasi sensitif.
- Jangan mengunggah file .env, API key, atau password ke GitHub.
- Validasi seluruh input pengguna.
- Lindungi proses upload gambar.

## 9. Aturan Pengujian

- Buat minimal lima feature test.
- Uji autentikasi pengguna.
- Uji hak akses admin dan editor.
- Uji CRUD modul utama.
- Pastikan editor ditolak dengan HTTP 403 saat mengakses manajemen pengguna.
- Jalankan pengujian menggunakan:

```bash
php artisan test
```

Perbaiki kesalahan yang ditemukan sebelum melanjutkan pengembangan.

## 10. Aturan Penggunaan AI Coding Agent

- Pahami isi PRD.md sebelum mengembangkan fitur.
- Ikuti aturan dalam AGENTS.md.
- Jangan membuat fitur di luar kebutuhan project tanpa alasan.
- Jangan menghapus kode yang sudah berfungsi tanpa pemeriksaan.
- Jangan mengganti struktur project secara sembarangan.
- Jelaskan perubahan kode yang dilakukan.
- Periksa hasil implementasi setelah setiap tahap.
- Jika menemukan error, analisis penyebabnya sebelum melakukan perbaikan.
- Jangan mengklaim fitur berhasil sebelum diuji.

## 11. Dokumentasi Project

Simpan dokumentasi dan bukti pengerjaan di folder docs/.

Dokumentasi mencakup:

- PRD.md
- prompt-desain.md
- prompt-frontend.md
- prompt-backend.md
- revisi-desain.md
- screenshots/

Simpan hasil desain Google Stitch pada folder design/.

## 12. Tujuan Akhir

Project harus menghasilkan Portal Kampus Cabang yang:

1. Memiliki halaman publik dan admin.
2. Memiliki fitur profil kampus cabang.
3. Memiliki fitur galeri kegiatan.
4. Memiliki autentikasi dan dua role pengguna.
5. Memiliki database MySQL lokal dan PostgreSQL online.
6. Menggunakan Supabase Storage untuk gambar.
7. Memiliki minimal lima feature test.
8. Responsif pada desktop dan mobile.
9. Dapat diakses secara online melalui Vercel.

Seluruh pengembangan harus mengikuti PRD dan ketentuan Ujian Akhir Semester mata kuliah Praktik Web.