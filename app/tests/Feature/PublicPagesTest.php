<?php

namespace Tests\Feature;

use Database\Seeders\AnnouncementSeeder;
use Database\Seeders\BranchSeeder;
use Database\Seeders\FacilitySeeder;
use Database\Seeders\GalleryItemSeeder;
use Database\Seeders\NewsSeeder;
use Database\Seeders\StudyProgramSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Konten Tugas 8 diuji dari database tanpa UserSeeder; author_id konten
        // boleh NULL sehingga seeder konten dapat berjalan mandiri.
        $this->seed([
            BranchSeeder::class,
            GalleryItemSeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
        ]);
    }

    public function test_beranda_menampilkan_seluruh_bagian_utama(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Membangun Generasi Unggul Melalui Pendidikan Tinggi Berkualitas');
        $response->assertSee('Sambutan Pimpinan Kampus');
        $response->assertSee('Dr. Hendra Wijaya, M.Kom.');
        $response->assertSee('Visi dan Misi Kampus Cabang');
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Seminar Nasional Teknologi Terapan dan Transformasi Industri Daerah');
        $response->assertSee('Pengumuman');
        $response->assertSee('Jadwal Registrasi Ulang & Pengisian KRS Semester Genap 2026/2027');
        $response->assertSee('Galeri Kegiatan');
        $response->assertSee('Ringkasan Program Studi');
        $response->assertSee('Teknik Informatika');
        $response->assertSee('Fasilitas Penunjang Akademik dan Riset Mahasiswa');
        $response->assertSee('Semua Berita');
        $response->assertSee('id="pengumuman"', false);
        $response->assertSee('id="galeri"', false);
    }

    public function test_halaman_profil_menampilkan_identitas_visi_misi_dan_pimpinan(): void
    {
        $response = $this->get('/profil');

        $response->assertOk();
        $response->assertSee('Profil Resmi Kampus Cabang');
        $response->assertSee('Pusat Pendidikan Tinggi Vokasi dan Akademik Terapan');
        $response->assertSee('Identitas Kampus Cabang');
        $response->assertSee('Unggul (BAN-PT)');
        $response->assertSee('2008');
        $response->assertSee('Jl. Pendidikan Raya No. 33, Kota Cabang 50241');
        $response->assertSee('(024) 555-0133');
        $response->assertSee('humas@kampuscabang.ac.id');
        $response->assertSee('Visi dan Misi Kampus Cabang');
        $response->assertSee('Visi Institusi 2030');
        $response->assertSee('Jajaran Pimpinan Kampus Cabang');
        $response->assertSee('Dr. Ratna Kusuma, M.T.');
        $response->assertSee('Drs. Arif Nugroho, M.Si.');
        $response->assertSee('id="visi-misi"', false);
    }

    public function test_halaman_program_studi_menampilkan_seluruh_program_dan_penanda_contoh(): void
    {
        $response = $this->get('/program-studi');

        $response->assertOk();
        $response->assertSee('Program Studi Kampus Cabang');
        $response->assertSee('Teknik Informatika');
        $response->assertSee('Sistem Informasi');
        $response->assertSee('Manajemen');
        $response->assertSee('Teknik Elektronika');
        $response->assertSee('Akuntansi');
        $response->assertSee('Komputerisasi Akuntansi');
        $response->assertSee('data placeholder');
        $response->assertSee('id="prodi-teknik-informatika"', false);
        $response->assertSee('id="prodi-contoh-akuntansi"', false);

        $this->assertSame(12, substr_count($response->getContent(), 'Detail Program'));
    }

    public function test_halaman_fasilitas_menampilkan_daftar_fasilitas_dan_kontak(): void
    {
        $response = $this->get('/fasilitas');

        $response->assertOk();
        $response->assertSee('Fasilitas Kampus Cabang');
        $response->assertSee('Laboratorium Terpadu');
        $response->assertSee('Perpustakaan Digital');
        $response->assertSee('Auditorium Utama');
        $response->assertSee('Klinik & Layanan Konseling');
        $response->assertSee('Ruang Diskusi Kolaboratif');
        $response->assertSee('Lapangan Olahraga Terpadu');
        $response->assertSee('data placeholder');
        $response->assertSee('humas@kampuscabang.ac.id');
        $response->assertSee('id="fasilitas-laboratorium-terpadu"', false);
    }

    public function test_halaman_galeri_menampilkan_enam_dokumentasi_dan_filter_kategori(): void
    {
        $response = $this->get('/galeri');

        $response->assertOk();
        $response->assertSee('Galeri Kegiatan Kampus Cabang');
        $response->assertSee('Semua Kegiatan');
        $response->assertSee('Akademik');
        $response->assertSee('Riset & Inovasi');
        $response->assertSee('Kemahasiswaan');
        $response->assertSee('Seminar Nasional Teknologi Terapan 2026');
        $response->assertSee('Wisuda Sarjana dan Diploma Angkatan XVI');
        $response->assertSee('Pameran Inovasi dan Riset Mahasiswa');
        $response->assertSee('Pekan Olahraga dan Seni Mahasiswa');
        $response->assertSee('Praktikum Laboratorium Sistem Terpadu');
        $response->assertSee('Pengenalan Kampus Mahasiswa Baru');
        $response->assertSee('Menampilkan');
        $response->assertSee('galleryGrid(', false);

        $this->assertSame(6, substr_count($response->getContent(), 'Lihat Detail'));
    }

    public function test_daftar_berita_menampilkan_berita_terbaru_dan_pagination(): void
    {
        $firstPage = $this->get('/berita');

        $firstPage->assertOk();
        $firstPage->assertSee('Berita Kampus Cabang');
        $firstPage->assertSee('Daftar Berita');
        $firstPage->assertSee('Seminar Nasional Teknologi Terapan dan Transformasi Industri Daerah');
        $firstPage->assertSee('Tim Riset Mahasiswa Kampus Cabang Raih Hibah Inovasi Nasional');
        $firstPage->assertSee('[Contoh] Kunjungan Industri Mahasiswa Teknik Elektronika');
        $firstPage->assertSee('Menampilkan');
        $firstPage->assertSee('dari');
        $firstPage->assertSee('Pengumuman');
        $firstPage->assertSee('[Contoh] Jadwal Kegiatan Pembekalan Alumni');
        $firstPage->assertSee('?page=2', false);
        $firstPage->assertSee('Halaman berikutnya');
        $firstPage->assertDontSee('Pengenalan Kampus Mahasiswa Baru');

        $secondPage = $this->get('/berita?page=2');

        $secondPage->assertOk();
        $secondPage->assertSee('Pameran Inovasi dan Riset Mahasiswa');
        $secondPage->assertSee('Pekan Olahraga dan Seni Mahasiswa');
        $secondPage->assertSee('Praktikum Laboratorium Sistem Terpadu');
        $secondPage->assertSee('Pengenalan Kampus Mahasiswa Baru');
        $secondPage->assertSee('Halaman sebelumnya');
        $secondPage->assertDontSee('Seminar Nasional Teknologi Terapan dan Transformasi Industri Daerah');
    }

    public function test_detail_berita_menampilkan_isi_dan_berita_lainnya(): void
    {
        $response = $this->get('/berita/seminar-nasional-teknologi-terapan-2026');

        $response->assertOk();
        $response->assertSee('Seminar Nasional Teknologi Terapan dan Transformasi Industri Daerah');
        $response->assertSee('18 Desember 2026');
        $response->assertSee('Akademik');
        $response->assertSee('Informasi Data Contoh');
        $response->assertSee('placeholder');
        $response->assertSee('Kembali ke Daftar Berita');
        $response->assertSee('Berita Lainnya');
        $response->assertSee('Tim Riset Mahasiswa Kampus Cabang Raih Hibah Inovasi Nasional');
        $response->assertSee('Isi lengkap berita ini belum tersedia pada dokumen PRD maupun referensi desain.');
    }

    public function test_detail_berita_contoh_menampilkan_penanda_data_contoh(): void
    {
        $response = $this->get('/berita/contoh-kunjungan-industri-mahasiswa-teknik-elektronika');

        $response->assertOk();
        $response->assertSee('[Contoh] Kunjungan Industri Mahasiswa Teknik Elektronika');
        $response->assertSee('Contoh');
        $response->assertSee('bukan berita resmi Kampus Cabang');
    }

    public function test_slug_berita_yang_tidak_dikenal_mengembalikan_404(): void
    {
        $this->get('/berita/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_navigasi_utama_tersedia_di_setiap_halaman_publik(): void
    {
        $pages = ['/', '/profil', '/program-studi', '/fasilitas', '/galeri', '/berita'];

        foreach ($pages as $page) {
            $response = $this->get($page);

            $response->assertOk();
            $response->assertSee('href="'.route('profil').'"', false);
            $response->assertSee('href="'.route('program-studi').'"', false);
            $response->assertSee('href="'.route('galeri').'"', false);
            $response->assertSee('href="'.route('berita.index').'"', false);
            $response->assertSee('href="'.route('fasilitas').'"', false);
            $response->assertSee('Navigasi Portal');
            $response->assertSee('aria-label="Navigasi Utama"', false);
            $response->assertSee('aria-controls="mobile-nav"', false);
        }
    }

    public function test_tailwind_dan_alpine_tidak_dimuat_dari_cdn(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('cdn.tailwindcss.com');
        $response->assertDontSee('cdn.jsdelivr.net/npm/alpinejs');
        $response->assertDontSee('unpkg.com/alpinejs');
        $response->assertSee('heroSlider(', false);
        $response->assertSee('galleryGrid(', false);
    }
}
