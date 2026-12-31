<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\GalleryItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class GalleryItemSeeder extends Seeder
{
    /**
     * Enam dokumentasi kegiatan sesuai data hardcoded Tugas 8.
     *
     * Galeri tidak memiliki flag placeholder. Seeder ini dapat dijalankan
     * tanpa UserSeeder; bila akun admin belum ada, author_id berisi NULL.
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

        $items = [
            [
                'slug' => 'seminar-nasional-teknologi-terapan-2026',
                'category' => 'Akademik',
                'title' => 'Seminar Nasional Teknologi Terapan 2026',
                'event_date' => '2026-12-18',
                'image' => 'images/berita_seminar.jpg',
                'image_alt' => 'Seminar Nasional Teknologi Terapan 2026',
                'excerpt' => 'Forum ilmiah tahunan bersama praktisi industri dan dosen di Auditorium Utama.',
                'description' => 'Forum ilmiah tahunan yang menghadirkan pembicara industri dan akademisi membahas transformasi digital serta kecerdasan buatan terapan di Auditorium Utama.',
            ],
            [
                'slug' => 'wisuda-sarjana-dan-diploma-angkatan-xvi',
                'category' => 'Akademik',
                'title' => 'Wisuda Sarjana dan Diploma Angkatan XVI',
                'event_date' => '2026-12-05',
                'image' => 'images/galeri_wisuda.jpg',
                'image_alt' => 'Wisuda Sarjana dan Diploma Angkatan XVI',
                'excerpt' => 'Pengukuhan 340 lulusan terbaik Kampus Cabang dalam rapat senat terbuka.',
                'description' => 'Pengukuhan 340 lulusan program sarjana dan diploma Kampus Cabang dalam rapat senat terbuka yang dihadiri pimpinan universitas serta orang tua wisudawan.',
            ],
            [
                'slug' => 'pameran-inovasi-dan-riset-mahasiswa',
                'category' => 'Riset & Inovasi',
                'title' => 'Pameran Inovasi dan Riset Mahasiswa',
                'event_date' => '2026-11-28',
                'image' => 'images/berita_riset.jpg',
                'image_alt' => 'Pameran Inovasi dan Riset Mahasiswa',
                'excerpt' => 'Pameran prototipe teknologi tepat guna dan hasil riset terapan mahasiswa.',
                'description' => 'Ekspo karya prototipe perangkat lunak, sistem IoT pertanian, dan inovasi energi terbarukan hasil penelitian mahasiswa lintas program studi.',
            ],
            [
                'slug' => 'pekan-olahraga-dan-seni-mahasiswa',
                'category' => 'Kemahasiswaan',
                'title' => 'Pekan Olahraga dan Seni Mahasiswa',
                'event_date' => '2026-11-15',
                'image' => 'images/galeri_olahraga.jpg',
                'image_alt' => 'Pekan Olahraga dan Seni Mahasiswa',
                'excerpt' => 'Ajang sportivitas, kreativitas seni, dan kolaborasi antar himpunan mahasiswa.',
                'description' => 'Kompetisi olahraga, bazar organisasi kemahasiswaan, dan pentas seni antar himpunan program studi di lapangan utama kampus.',
            ],
            [
                'slug' => 'praktikum-laboratorium-sistem-terpadu',
                'category' => 'Riset & Inovasi',
                'title' => 'Praktikum Laboratorium Sistem Terpadu',
                'event_date' => '2026-11-02',
                'image' => 'images/fasilitas_lab.jpg',
                'image_alt' => 'Praktikum Laboratorium Sistem Terpadu',
                'excerpt' => 'Kegiatan praktikum komputasi dan otomasi industri mahasiswa semester ganjil.',
                'description' => 'Sesi praktikum mahasiswa Teknik Informatika dan Elektronika menggunakan perangkat otomasi industri di Laboratorium Terpadu.',
            ],
            [
                'slug' => 'pengenalan-kampus-mahasiswa-baru',
                'category' => 'Kemahasiswaan',
                'title' => 'Pengenalan Kampus Mahasiswa Baru',
                'event_date' => '2026-09-14',
                'image' => 'images/hero_kampus.jpg',
                'image_alt' => 'Pengenalan Kampus Mahasiswa Baru',
                'excerpt' => 'Penyambutan mahasiswa baru tahun akademik 2026/2027 di gedung utama.',
                'description' => 'Penyambutan mahasiswa baru angkatan 2026/2027 di halaman gedung utama Kampus Cabang dengan pengenalan layanan akademik dan fasilitas.',
            ],
        ];

        foreach ($items as $item) {
            GalleryItem::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'branch_id' => $branch->id,
                    'author_id' => $authorId,
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'event_date' => $item['event_date'],
                    'excerpt' => $item['excerpt'],
                    'description' => $item['description'],
                    'image' => $item['image'],
                    'image_alt' => $item['image_alt'],
                    'is_published' => true,
                ]
            );
        }
    }
}
