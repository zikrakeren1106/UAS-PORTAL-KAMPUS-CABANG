<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Lima pengumuman sesuai data hardcoded Tugas 8: tiga pengumuman resmi dan
     * dua data contoh bertanda is_placeholder.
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
                'slug' => 'jadwal-registrasi-ulang-krs-semester-genap-2026-2027',
                'category' => 'Akademik',
                'published_at' => '2026-12-20',
                'title' => 'Jadwal Registrasi Ulang & Pengisian KRS Semester Genap 2026/2027',
                'excerpt' => 'Berlaku bagi seluruh mahasiswa aktif program sarjana dan diploma mulai 4 Januari 2027.',
                'body' => [
                    'Berlaku bagi seluruh mahasiswa aktif program sarjana dan diploma mulai 4 Januari 2027.',
                    'Mahasiswa diimbau menyiapkan dokumen administrasi dan memantau kanal informasi resmi kampus untuk petunjuk teknis pengisian KRS.',
                ],
                'is_placeholder' => false,
            ],
            [
                'slug' => 'pembukaan-pendaftaran-beasiswa-prestasi-akademik-semester-genap',
                'category' => 'Beasiswa',
                'published_at' => '2026-12-16',
                'title' => 'Pembukaan Pendaftaran Beasiswa Prestasi Akademik Semester Genap',
                'excerpt' => 'Berkas pengajuan diterima melalui bagian kemahasiswaan paling lambat 15 Januari 2027.',
                'body' => [
                    'Berkas pengajuan diterima melalui bagian kemahasiswaan paling lambat 15 Januari 2027.',
                    'Informasi persyaratan lengkap akan disampaikan melalui kanal resmi kampus.',
                ],
                'is_placeholder' => false,
            ],
            [
                'slug' => 'penyesuaian-jam-layanan-perpustakaan-libur-akhir-tahun',
                'category' => 'Kampus',
                'published_at' => '2026-12-11',
                'title' => 'Penyesuaian Jam Layanan Perpustakaan Selama Libur Akhir Tahun',
                'excerpt' => 'Layanan peminjaman fisik tutup sementara pada 25 Desember 2026 hingga 1 Januari 2027.',
                'body' => [
                    'Layanan peminjaman fisik tutup sementara pada 25 Desember 2026 hingga 1 Januari 2027.',
                    'Informasi lebih lanjut mengenai layanan perpustakaan dapat ditanyakan ke layanan humas kampus.',
                ],
                'is_placeholder' => false,
            ],
            [
                'slug' => 'contoh-layanan-administrasi-akademik-masa-ujian-akhir',
                'category' => 'Kampus',
                'published_at' => '2026-12-08',
                'title' => '[Contoh] Layanan Administrasi Akademik Selama Masa Ujian Akhir Semester',
                'excerpt' => 'Data contoh (placeholder) untuk menggambarkan tampilan pengumuman layanan administrasi akademik.',
                'body' => [
                    'Data contoh (placeholder) untuk menggambarkan tampilan pengumuman layanan administrasi akademik.',
                    'Konten ini bukan pengumuman resmi dan akan digantikan dengan informasi sebenarnya pada tahap pengembangan backend.',
                ],
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-jadwal-kegiatan-pembekalan-alumni',
                'category' => 'Kemahasiswaan',
                'published_at' => '2026-12-02',
                'title' => '[Contoh] Jadwal Kegiatan Pembekalan Alumni',
                'excerpt' => 'Data contoh (placeholder) untuk menggambarkan tampilan pengumuman kegiatan kemahasiswaan.',
                'body' => [
                    'Data contoh (placeholder) untuk menggambarkan tampilan pengumuman kegiatan kemahasiswaan.',
                    'Konten ini bukan pengumuman resmi dan akan digantikan dengan informasi sebenarnya pada tahap pengembangan backend.',
                ],
                'is_placeholder' => true,
            ],
        ];

        foreach ($items as $item) {
            Announcement::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'branch_id' => $branch->id,
                    'author_id' => $authorId,
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'excerpt' => $item['excerpt'],
                    'body' => $item['body'],
                    'published_at' => $item['published_at'],
                    'is_published' => true,
                    'is_placeholder' => $item['is_placeholder'],
                ]
            );
        }
    }
}
