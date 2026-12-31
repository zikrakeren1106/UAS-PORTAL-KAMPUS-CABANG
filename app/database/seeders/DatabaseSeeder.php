<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database aplikasi.
     *
     * UserSeeder dijalankan lebih dulu agar author_id konten terisi akun admin.
     * Seeder konten tetap dapat dijalankan sendiri tanpa UserSeeder (author_id
     * boleh NULL sesuai skema) untuk kebutuhan pengujian halaman publik.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            BranchSeeder::class,
            GalleryItemSeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
        ]);
    }
}
