<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Enam fasilitas sesuai data hardcoded Tugas 8: empat fasilitas resmi dan
     * dua data contoh (is_placeholder = true). sort_order mempertahankan urutan
     * tampil pada halaman publik.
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

        $items = [
            [
                'slug' => 'laboratorium-terpadu',
                'name' => 'Laboratorium Terpadu',
                'icon' => 'computer',
                'description' => 'Komputasi, jaringan, dan elektronika industri.',
                'image' => 'images/fasilitas_lab.jpg',
                'image_alt' => 'Laboratorium komputer dan teknik modern di Kampus Cabang',
                'is_placeholder' => false,
            ],
            [
                'slug' => 'perpustakaan-digital',
                'name' => 'Perpustakaan Digital',
                'icon' => 'local_library',
                'description' => 'Akses jurnal ilmiah dan ruang baca tenang.',
                'image' => 'images/berita_riset.jpg',
                'image_alt' => 'Suasana belajar dan diskusi mahasiswa di perpustakaan kampus',
                'is_placeholder' => false,
            ],
            [
                'slug' => 'auditorium-utama',
                'name' => 'Auditorium Utama',
                'icon' => 'stadium',
                'description' => 'Kapasitas 600 kursi untuk seminar dan wisuda.',
                'image' => 'images/berita_seminar.jpg',
                'image_alt' => 'Kegiatan seminar di Auditorium Utama Kampus Cabang',
                'is_placeholder' => false,
            ],
            [
                'slug' => 'klinik-layanan-konseling',
                'name' => 'Klinik & Layanan Konseling',
                'icon' => 'medical_services',
                'description' => 'Layanan kesehatan sivitas akademika.',
                'image' => null,
                'image_alt' => null,
                'is_placeholder' => false,
            ],
            [
                'slug' => 'contoh-ruang-diskusi-kolaboratif',
                'name' => 'Ruang Diskusi Kolaboratif',
                'icon' => 'groups',
                'description' => 'Data contoh fasilitas: ruang diskusi kelompok dan belajar bersama mahasiswa.',
                'image' => 'images/berita_riset.jpg',
                'image_alt' => 'Data contoh suasana diskusi kelompok mahasiswa',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-lapangan-olahraga',
                'name' => 'Lapangan Olahraga Terpadu',
                'icon' => 'sports_soccer',
                'description' => 'Data contoh fasilitas: lapangan untuk kegiatan olahraga dan seni mahasiswa.',
                'image' => 'images/galeri_olahraga.jpg',
                'image_alt' => 'Data contoh kegiatan olahraga mahasiswa di lapangan kampus',
                'is_placeholder' => true,
            ],
        ];

        foreach ($items as $index => $item) {
            Facility::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'branch_id' => $branch->id,
                    'author_id' => $authorId,
                    'name' => $item['name'],
                    'icon' => $item['icon'],
                    'description' => $item['description'],
                    'image' => $item['image'],
                    'image_alt' => $item['image_alt'],
                    'sort_order' => $index + 1,
                    'is_published' => true,
                    'is_placeholder' => $item['is_placeholder'],
                ]
            );
        }
    }
}
