<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    /**
     * Profil kampus cabang utama. Nilai identik dengan data hardcoded Tugas 8
     * (PublicPageController) agar kontrak tampilan publik tidak berubah.
     */
    public function run(): void
    {
        $data = [
            'slug' => 'kampus-cabang-proyek-33',
            'portal_name' => 'Portal Kampus Cabang',
            'name' => 'Kampus Cabang · Proyek 33',
            'short_name' => 'Kampus Cabang',
            'tagline' => 'Institusi Pendidikan Tinggi · Proyek 33',
            'address' => 'Jl. Pendidikan Raya No. 33, Kota Cabang 50241',
            'address_short' => 'Jl. Pendidikan Raya No. 33, Kota Cabang',
            'phone' => '(024) 555-0133',
            'email' => 'humas@kampuscabang.ac.id',
            'hours' => 'Senin–Jumat 08.00–16.00 WIB',
            'founded' => 2008,
            'accreditation' => 'Unggul (BAN-PT)',
            'hero_image' => 'images/hero_kampus.jpg',
            'summary' => 'Berlokasi di Jl. Pendidikan Raya No. 33, Kota Cabang, melayani pendidikan vokasi dan sarjana terakreditasi.',
            'history' => [
                'Kampus Cabang didirikan sebagai perpanjangan strategis institusi pendidikan tinggi induk untuk memperluas akses pembelajaran berkualitas di wilayah regional. Sejak awal berdirinya, kampus ini berfokus pada integrasi kurikulum akademik dengan kebutuhan industri, riset terapan, dan pengabdian kepada masyarakat.',
                'Didukung oleh 12 program studi terakreditasi, laboratorium terpadu, serta kemitraan aktif dengan dunia usaha dan pemerintah daerah, Kampus Cabang terus mencetak lulusan yang adaptif, berintegritas, dan siap berkarya di tingkat nasional maupun global.',
            ],
            'vision_label' => 'Visi Institusi 2030',
            'vision' => 'Menjadi kampus cabang unggulan di bidang pendidikan terapan, riset inovatif, dan pengabdian masyarakat yang berdaya saing nasional.',
            'vision_note' => 'Berlandaskan integritas akademik, kolaborasi industri, dan tata kelola perguruan tinggi yang transparan.',
            'missions' => [
                [
                    'icon' => 'menu_book',
                    'title' => 'Pendidikan Berkualitas',
                    'description' => 'Menyelenggarakan pembelajaran adaptif berbasis teknologi dan praktik industri di seluruh program studi.',
                ],
                [
                    'icon' => 'science',
                    'title' => 'Riset & Inovasi Terapan',
                    'description' => 'Mendorong penelitian dosen dan mahasiswa yang memberi solusi nyata bagi sektor industri dan masyarakat.',
                ],
                [
                    'icon' => 'handshake',
                    'title' => 'Kemitraan & Pengabdian',
                    'description' => 'Memperluas jejaring kerja sama dengan dunia usaha, lembaga riset, dan pemerintah daerah.',
                ],
                [
                    'icon' => 'verified_user',
                    'title' => 'Tata Kelola Profesional',
                    'description' => 'Mewujudkan layanan administrasi akademik yang akuntabel, responsif, dan ramah bagi seluruh sivitas.',
                ],
            ],
            'leaders' => [
                [
                    'name' => 'Dr. Hendra Wijaya, M.Kom.',
                    'role' => 'Direktur Kampus Cabang',
                    'description' => 'Memimpin pengembangan kebijakan akademik, penguatan mutu riset terapan, serta tata kelola kelembagaan Kampus Cabang.',
                    'image' => 'images/sambutan_direktur.jpg',
                    'featured' => true,
                    'is_placeholder' => false,
                ],
                [
                    'name' => 'Dr. Ratna Kusuma, M.T.',
                    'role' => 'Wakil Direktur I · Akademik',
                    'description' => 'Pengembangan kurikulum, akreditasi program studi, dan penjaminan mutu pembelajaran.',
                    'image' => null,
                    'featured' => false,
                    'is_placeholder' => false,
                ],
                [
                    'name' => 'Ir. Budi Santoso, M.M.',
                    'role' => 'Wakil Direktur II · Umum',
                    'description' => 'Pengelolaan sarana prasarana, laboratorium terpadu, serta layanan administrasi kampus.',
                    'image' => null,
                    'featured' => false,
                    'is_placeholder' => false,
                ],
                [
                    'name' => 'Drs. Arif Nugroho, M.Si.',
                    'role' => 'Wakil Direktur III · Kemahasiswaan & Kerja Sama',
                    'description' => 'Pembinaan organisasi mahasiswa, program beasiswa, dan kemitraan industri strategis.',
                    'image' => null,
                    'featured' => false,
                    'is_placeholder' => false,
                ],
            ],
            'is_main' => true,
        ];

        DB::transaction(function () use ($data): void {
            // Turunkan cabang utama lain lebih dulu agar UNIQUE index is_main
            // tidak pernah melihat dua nilai true saat re-seed.
            Branch::query()
                ->where('is_main', true)
                ->where('slug', '!=', $data['slug'])
                ->update(['is_main' => null]);

            Branch::updateOrCreate(['slug' => $data['slug']], $data);
        });
    }
}
