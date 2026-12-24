# PRODUCT REQUIREMENTS DOCUMENT (PRD)

## PORTAL KAMPUS CABANG

### 1. Informasi Project

- **Nama Project:** Portal Kampus Cabang
- **Nomor Project:** 33
- **Nama Mahasiswa:** Muhammad Zikra
- **NIM:** C030325140
- **Mata Kuliah:** Praktik Web
- **Framework:** Laravel 13
- **Database:** MySQL dan PostgreSQL
- **Frontend:** Blade, Tailwind CSS, dan Alpine.js

### 2. Latar Belakang

Portal Kampus Cabang merupakan website informasi yang dikembangkan untuk menyediakan informasi mengenai profil, kegiatan, dan berbagai layanan kampus cabang secara online. Website ini bertujuan memudahkan mahasiswa, calon mahasiswa, dan masyarakat dalam memperoleh informasi mengenai kampus.

### 3. Tujuan Project

1. Menyediakan informasi profil kampus cabang secara online.
2. Memudahkan pengunjung memperoleh informasi kegiatan kampus.
3. Menyediakan media publikasi berita dan pengumuman.
4. Mempermudah pengelolaan konten melalui halaman admin.
5. Menyediakan galeri dokumentasi kegiatan kampus.

### 4. Fitur Halaman Publik

#### 4.1 Beranda

- Menampilkan hero section sebagai tampilan utama.
- Menampilkan sambutan pimpinan kampus.
- Menampilkan berita terbaru.
- Menampilkan pengumuman.
- Menampilkan visi dan misi.
- Menampilkan program studi.
- Menampilkan fasilitas kampus.
- Menampilkan informasi singkat kampus cabang.
- Menampilkan footer berisi informasi kontak.

#### 4.2 Profil Kampus Cabang

- Menampilkan nama kampus cabang.
- Menampilkan alamat kampus.
- Menampilkan deskripsi kampus.
- Menampilkan informasi kontak.
- Menampilkan informasi pendukung mengenai kampus cabang.

#### 4.3 Galeri Kegiatan

- Menampilkan dokumentasi foto kegiatan kampus.
- Menampilkan judul kegiatan.
- Menampilkan deskripsi kegiatan.
- Menampilkan tanggal kegiatan.
- Menampilkan detail dokumentasi kegiatan.

#### 4.4 Berita

- Menampilkan daftar berita kampus.
- Menampilkan judul dan gambar berita.
- Menampilkan isi berita.
- Menampilkan detail berita berdasarkan slug.

#### 4.5 Pengumuman

- Menampilkan informasi pengumuman kampus.
- Menampilkan judul dan isi pengumuman.
- Menampilkan tanggal publikasi.

#### 4.6 Visi dan Misi

- Menampilkan visi kampus.
- Menampilkan misi kampus.

#### 4.7 Program Studi

- Menampilkan daftar program studi.
- Menampilkan nama dan deskripsi program studi.

#### 4.8 Fasilitas

- Menampilkan daftar fasilitas kampus.
- Menampilkan gambar dan deskripsi fasilitas.

### 5. Fitur Halaman Admin

1. Login dan logout.
2. Dashboard admin.
3. Mengelola profil kampus cabang.
4. Mengelola galeri kegiatan.
5. Mengelola berita.
6. Mengelola pengumuman.
7. Mengelola visi dan misi.
8. Mengelola program studi.
9. Mengelola fasilitas.
10. Mengelola akun pengguna khusus admin.

### 6. Hak Akses Pengguna

#### 6.1 Admin

- Memiliki akses ke seluruh modul.
- Dapat menambah, melihat, mengubah, dan menghapus data.
- Dapat mengelola akun pengguna.
- Dapat mengelola profil kampus cabang dan galeri kegiatan.

#### 6.2 Editor

- Dapat mengelola konten yang ditentukan dalam sistem.
- Dapat menambah, melihat, mengubah, dan menghapus konten sesuai hak akses.
- Tidak memiliki akses ke manajemen pengguna.
- Tidak dapat mengakses fitur khusus admin yang tidak diberikan kepadanya.

### 7. Struktur Database

Database menggunakan tabel utama berikut:

| No | Nama Tabel | Fungsi |
|---|---|---|
| 1 | users | Menyimpan akun pengguna dan role |
| 2 | branches | Menyimpan profil kampus cabang |
| 3 | gallery_items | Menyimpan data galeri kegiatan |
| 4 | news | Menyimpan berita kampus |
| 5 | announcements | Menyimpan pengumuman |
| 6 | study_programs | Menyimpan program studi |
| 7 | facilities | Menyimpan fasilitas kampus |

### 8. Kebutuhan Teknis

1. Menggunakan Laravel 13 sebagai framework backend.
2. Menggunakan Blade sebagai template halaman.
3. Menggunakan Tailwind CSS untuk tampilan website.
4. Menggunakan Alpine.js untuk interaksi halaman.
5. Menggunakan MySQL untuk database lokal.
6. Menggunakan PostgreSQL melalui Supabase untuk database online.
7. Menggunakan Supabase Storage untuk penyimpanan gambar.
8. Menggunakan GitHub untuk pengelolaan repository.
9. Menggunakan Vercel untuk deployment.
10. Menerapkan validasi data pada sisi server.
11. Menerapkan pagination pada daftar konten.
12. Menggunakan slug unik pada konten publik.

### 9. Kriteria Selesai

Project dinyatakan selesai apabila:

1. Halaman publik dapat diakses tanpa login.
2. Seluruh fitur dasar portal dapat berjalan.
3. Modul profil kampus cabang dapat ditampilkan dan dikelola.
4. Modul galeri kegiatan dapat ditampilkan dan dikelola.
5. Login admin dan editor berjalan dengan baik.
6. Hak akses admin dan editor diterapkan sesuai ketentuan.
7. CRUD dapat berjalan dengan baik.
8. Validasi server berjalan.
9. Pagination dan slug unik diterapkan.
10. Minimal lima feature test berhasil dijalankan, termasuk pengujian penolakan akses editor ke manajemen pengguna dengan status 403.
11. Website responsif pada ukuran layar 360 px dan 1366 px.
12. Database online menggunakan PostgreSQL Supabase.
13. Gambar dapat disimpan melalui Supabase Storage.
14. Website berhasil di-deploy dan dapat diakses melalui internet.

### 10. Penutup

Dokumen PRD ini menjadi pedoman pengembangan Portal Kampus Cabang mulai dari tahap perancangan desain, pembangunan frontend, pengembangan backend, pengelolaan database, hingga deployment website secara online.