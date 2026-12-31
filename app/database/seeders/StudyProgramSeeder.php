<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    /**
     * Dua belas program studi sesuai data hardcoded Tugas 8: empat program
     * pertama resmi, delapan sisanya data contoh (is_placeholder = true).
     * sort_order mempertahankan urutan tampil pada halaman publik.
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
                'slug' => 'teknik-informatika',
                'name' => 'Teknik Informatika',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Rekayasa perangkat lunak, kecerdasan buatan, dan arsitektur sistem terdistribusi.',
                'is_placeholder' => false,
            ],
            [
                'slug' => 'sistem-informasi',
                'name' => 'Sistem Informasi',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Analisis proses bisnis, tata kelola teknologi informasi, dan analitik data organisasi.',
                'is_placeholder' => false,
            ],
            [
                'slug' => 'manajemen',
                'name' => 'Manajemen',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Pengembangan kewirausahaan, manajemen operasional, dan strategi bisnis berkelanjutan.',
                'is_placeholder' => false,
            ],
            [
                'slug' => 'teknik-elektronika',
                'name' => 'Teknik Elektronika',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'description' => 'Otomasi industri, instrumentasi kendali, dan pemeliharaan sistem kelistrikan terapan.',
                'is_placeholder' => false,
            ],
            [
                'slug' => 'contoh-akuntansi',
                'name' => 'Akuntansi',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: pelaporan keuangan, audit, dan akuntansi manajemen.',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-teknik-sipil',
                'name' => 'Teknik Sipil',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: struktur bangunan, transportasi, dan manajemen konstruksi.',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-ilmu-komunikasi',
                'name' => 'Ilmu Komunikasi',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: komunikasi organisasi, media digital, dan hubungan masyarakat.',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-desain-komunikasi-visual',
                'name' => 'Desain Komunikasi Visual',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: desain grafis, ilustrasi, dan komunikasi visual digital.',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-administrasi-publik',
                'name' => 'Administrasi Publik',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: kebijakan publik, tata kelola pemerintahan, dan pelayanan publik.',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-administrasi-bisnis',
                'name' => 'Administrasi Bisnis',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: administrasi perkantoran, pemasaran, dan operasional bisnis.',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-teknik-mesin',
                'name' => 'Teknik Mesin',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: gambar teknik, proses manufaktur, dan perawatan mesin industri.',
                'is_placeholder' => true,
            ],
            [
                'slug' => 'contoh-komputerisasi-akuntansi',
                'name' => 'Komputerisasi Akuntansi',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'description' => 'Data contoh program studi: sistem informasi akuntansi dan pengolahan data keuangan.',
                'is_placeholder' => true,
            ],
        ];

        foreach ($items as $index => $item) {
            StudyProgram::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'branch_id' => $branch->id,
                    'author_id' => $authorId,
                    'name' => $item['name'],
                    'degree' => $item['degree'],
                    'accreditation' => $item['accreditation'],
                    'description' => $item['description'],
                    'sort_order' => $index + 1,
                    'is_published' => true,
                    'is_placeholder' => $item['is_placeholder'],
                ]
            );
        }
    }
}
