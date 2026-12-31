<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Delapan berita sesuai data hardcoded Tugas 8. Hanya satu berita contoh
     * (is_sample = true) yang ditandai "Contoh" pada tampilan publik. Tabel
     * news tidak memiliki kolom is_placeholder; penanda contoh cukup is_sample.
     *
     * Dapat dijalankan tanpa UserSeeder; author_id boleh NULL.
     */
    public function run(): void
    {
        if (! Branch::query()->exists()) {
            $this->call(BranchSeeder::class);
        }

        $branch = Branch::main();

        $authorId = User::query()
            ->where('email', config('portal.seed.admin.email'))
            ->value('id');

        $placeholderParagraph = 'Isi lengkap berita ini belum tersedia pada dokumen PRD maupun referensi desain. Paragraf ini merupakan placeholder yang akan digantikan dengan isi berita resmi melalui halaman admin pada tahap pengembangan backend.';
        $closingParagraph = 'Sementara itu, ringkasan di atas dapat digunakan sebagai gambaran tampilan halaman detail berita.';

        $items = [
            [
                'slug' => 'seminar-nasional-teknologi-terapan-2026',
                'title' => 'Seminar Nasional Teknologi Terapan dan Transformasi Industri Daerah',
                'category' => 'Akademik',
                'published_at' => '2026-12-18',
                'image' => 'images/berita_seminar.jpg',
                'image_alt' => 'Peserta seminar nasional di auditorium kampus',
                'excerpt' => 'Menghadirkan pembicara dari kalangan akademisi dan praktisi industri untuk membahas inovasi digital di sektor publik.',
                'body' => [
                    'Menghadirkan pembicara dari kalangan akademisi dan praktisi industri untuk membahas inovasi digital di sektor publik.',
                    $placeholderParagraph,
                    $closingParagraph,
                ],
                'is_sample' => false,
            ],
            [
                'slug' => 'tim-riset-mahasiswa-raih-hibah-inovasi-nasional',
                'title' => 'Tim Riset Mahasiswa Kampus Cabang Raih Hibah Inovasi Nasional',
                'category' => 'Kemahasiswaan',
                'published_at' => '2026-12-14',
                'image' => 'images/berita_riset.jpg',
                'image_alt' => 'Mahasiswa berdiskusi di perpustakaan kampus',
                'excerpt' => 'Tiga tim peneliti muda berhasil lolos pendanaan riset terapan bidang energi bersih dan sistem informasi desa.',
                'body' => [
                    'Tiga tim peneliti muda berhasil lolos pendanaan riset terapan bidang energi bersih dan sistem informasi desa.',
                    $placeholderParagraph,
                    $closingParagraph,
                ],
                'is_sample' => false,
            ],
            [
                'slug' => 'contoh-kunjungan-industri-mahasiswa-teknik-elektronika',
                'title' => '[Contoh] Kunjungan Industri Mahasiswa Teknik Elektronika',
                'category' => 'Kegiatan',
                'published_at' => '2026-12-10',
                'image' => 'images/fasilitas_lab.jpg',
                'image_alt' => 'Kegiatan praktikum di laboratorium kampus',
                'excerpt' => 'Data contoh berita untuk menggambarkan kunjungan lapangan ke fasilitas otomasi manufaktur.',
                'body' => [
                    'Data contoh (placeholder) berita kunjungan industri. Konten ini bukan berita resmi kampus.',
                    $placeholderParagraph,
                    $closingParagraph,
                ],
                'is_sample' => true,
            ],
            [
                'slug' => 'wisuda-sarjana-dan-diploma-angkatan-xvi',
                'title' => 'Wisuda Sarjana dan Diploma Angkatan XVI',
                'category' => 'Akademik',
                'published_at' => '2026-12-05',
                'image' => 'images/galeri_wisuda.jpg',
                'image_alt' => 'Prosesi wisuda sarjana dan diploma Kampus Cabang',
                'excerpt' => 'Pengukuhan 340 lulusan program sarjana dan diploma Kampus Cabang dalam rapat senat terbuka yang dihadiri pimpinan universitas serta orang tua wisudawan.',
                'body' => [
                    'Pengukuhan 340 lulusan program sarjana dan diploma Kampus Cabang dalam rapat senat terbuka yang dihadiri pimpinan universitas serta orang tua wisudawan.',
                    $placeholderParagraph,
                    $closingParagraph,
                ],
                'is_sample' => false,
            ],
            [
                'slug' => 'pameran-inovasi-dan-riset-mahasiswa',
                'title' => 'Pameran Inovasi dan Riset Mahasiswa',
                'category' => 'Riset & Inovasi',
                'published_at' => '2026-11-28',
                'image' => 'images/berita_riset.jpg',
                'image_alt' => 'Pameran inovasi dan riset mahasiswa',
                'excerpt' => 'Ekspo karya prototipe perangkat lunak, sistem IoT pertanian, dan inovasi energi terbarukan hasil penelitian mahasiswa lintas program studi.',
                'body' => [
                    'Ekspo karya prototipe perangkat lunak, sistem IoT pertanian, dan inovasi energi terbarukan hasil penelitian mahasiswa lintas program studi.',
                    $placeholderParagraph,
                    $closingParagraph,
                ],
                'is_sample' => false,
            ],
            [
                'slug' => 'pekan-olahraga-dan-seni-mahasiswa',
                'title' => 'Pekan Olahraga dan Seni Mahasiswa',
                'category' => 'Kemahasiswaan',
                'published_at' => '2026-11-15',
                'image' => 'images/galeri_olahraga.jpg',
                'image_alt' => 'Kegiatan pekan olahraga dan seni mahasiswa',
                'excerpt' => 'Ajang sportivitas, kreativitas seni, dan kolaborasi antar himpunan mahasiswa.',
                'body' => [
                    'Kompetisi olahraga, bazar organisasi kemahasiswaan, dan pentas seni antar himpunan program studi di lapangan utama kampus.',
                    $placeholderParagraph,
                    $closingParagraph,
                ],
                'is_sample' => false,
            ],
            [
                'slug' => 'praktikum-laboratorium-sistem-terpadu',
                'title' => 'Praktikum Laboratorium Sistem Terpadu',
                'category' => 'Riset & Inovasi',
                'published_at' => '2026-11-02',
                'image' => 'images/fasilitas_lab.jpg',
                'image_alt' => 'Sesi praktikum mahasiswa di Laboratorium Terpadu',
                'excerpt' => 'Kegiatan praktikum komputasi dan otomasi industri mahasiswa semester ganjil.',
                'body' => [
                    'Sesi praktikum mahasiswa Teknik Informatika dan Elektronika menggunakan perangkat otomasi industri di Laboratorium Terpadu.',
                    $placeholderParagraph,
                    $closingParagraph,
                ],
                'is_sample' => false,
            ],
            [
                'slug' => 'pengenalan-kampus-mahasiswa-baru',
                'title' => 'Pengenalan Kampus Mahasiswa Baru',
                'category' => 'Kemahasiswaan',
                'published_at' => '2026-09-14',
                'image' => 'images/hero_kampus.jpg',
                'image_alt' => 'Kegiatan pengenalan kampus mahasiswa baru di gedung utama',
                'excerpt' => 'Penyambutan mahasiswa baru tahun akademik 2026/2027 di gedung utama.',
                'body' => [
                    'Penyambutan mahasiswa baru angkatan 2026/2027 di halaman gedung utama Kampus Cabang dengan pengenalan layanan akademik dan fasilitas.',
                    $placeholderParagraph,
                    $closingParagraph,
                ],
                'is_sample' => false,
            ],
        ];

        foreach ($items as $item) {
            News::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'branch_id' => $branch->id,
                    'author_id' => $authorId,
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'excerpt' => $item['excerpt'],
                    'body' => $item['body'],
                    'image' => $item['image'],
                    'image_alt' => $item['image_alt'],
                    'published_at' => $item['published_at'],
                    'is_published' => true,
                    'is_sample' => $item['is_sample'],
                ]
            );
        }
    }
}
