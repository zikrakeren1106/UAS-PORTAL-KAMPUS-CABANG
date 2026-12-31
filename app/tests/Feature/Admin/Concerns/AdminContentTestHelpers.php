<?php

namespace Tests\Feature\Admin\Concerns;

use App\Enums\UserRole;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait AdminContentTestHelpers
{
    protected function makeAdmin(array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role' => UserRole::Admin], $attributes));
    }

    protected function makeEditor(array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role' => UserRole::Editor], $attributes));
    }

    protected function makeMainBranch(array $attributes = []): Branch
    {
        return Branch::factory()->main()->create($attributes);
    }

    protected function fakeImage(string $name = 'gambar.png'): UploadedFile
    {
        return UploadedFile::fake()->image($name, 640, 480);
    }

    protected function uploadRelativePath(?string $storedPath): string
    {
        return Str::after((string) $storedPath, 'uploads/');
    }

    protected function assertStoredUploadExists(?string $storedPath): void
    {
        $this->assertIsString($storedPath);
        $this->assertStringStartsWith('uploads/', $storedPath);
        Storage::disk('uploads')->assertExists($this->uploadRelativePath($storedPath));
    }

    protected function assertStoredUploadMissing(?string $storedPath): void
    {
        $this->assertIsString($storedPath);
        $this->assertStringStartsWith('uploads/', $storedPath);
        Storage::disk('uploads')->assertMissing($this->uploadRelativePath($storedPath));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function validBranchPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Kampus Cabang Unggulan',
            'short_name' => 'Kampus Unggulan',
            'portal_name' => 'Portal Kampus Unggulan',
            'tagline' => 'Institusi Pendidikan Tinggi',
            'address' => 'Jl. Pendidikan Raya No. 33, Semarang',
            'address_short' => 'Jl. Pendidikan Raya No. 33',
            'phone' => '(024) 555-0133',
            'email' => 'info@kampusunggulan.ac.id',
            'hours' => 'Senin–Jumat 08.00–16.00 WIB',
            'founded' => 2010,
            'accreditation' => 'Unggul (BAN-PT)',
            'summary' => 'Ringkasan profil kampus cabang unggulan.',
            'history' => [
                'Paragraf pertama sejarah kampus.',
                'Paragraf kedua sejarah kampus.',
            ],
            'vision_label' => 'Visi Institusi 2030',
            'vision' => 'Menjadi kampus cabang unggulan.',
            'vision_note' => 'Berlandaskan integritas akademik.',
            'missions' => [
                [
                    'icon' => 'menu_book',
                    'title' => 'Pendidikan Berkualitas',
                    'description' => 'Menyelenggarakan pembelajaran adaptif.',
                ],
            ],
            'leaders' => [
                [
                    'name' => 'Dr. Pimpinan Kampus',
                    'role' => 'Direktur Kampus Cabang',
                    'description' => 'Memimpin pengembangan kampus cabang.',
                    'featured' => '1',
                    'is_placeholder' => '0',
                ],
            ],
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function validNewsPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Seminar Nasional Teknologi Terapan',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan berita seminar nasional teknologi terapan.',
            'body' => [
                'Paragraf pertama berita seminar.',
                'Paragraf kedua berita seminar.',
            ],
            'image' => $this->fakeImage('berita.png'),
            'image_alt' => 'Peserta seminar di aula kampus',
            'published_at' => '2026-12-20',
            'is_published' => '1',
            'is_sample' => '0',
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function validAnnouncementPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Pembukaan Pendaftaran Beasiswa Semester Genap',
            'category' => 'Beasiswa',
            'excerpt' => 'Ringkasan pengumuman pendaftaran beasiswa.',
            'body' => [
                'Paragraf pertama pengumuman beasiswa.',
                'Paragraf kedua pengumuman beasiswa.',
            ],
            'published_at' => '2026-12-21',
            'is_published' => '1',
            'is_placeholder' => '0',
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function validGalleryPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Workshop Robotika Mahasiswa',
            'category' => 'Akademik',
            'event_date' => '2026-12-18',
            'excerpt' => 'Ringkasan dokumentasi workshop robotika.',
            'description' => 'Deskripsi lengkap kegiatan workshop robotika mahasiswa.',
            'image' => $this->fakeImage('galeri.png'),
            'image_alt' => 'Mahasiswa merakit robot di laboratorium',
            'is_published' => '1',
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function validProgramPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Teknik Informatika',
            'degree' => 'S1',
            'accreditation' => 'Unggul',
            'description' => 'Program studi teknik informatika berfokus pada rekayasa perangkat lunak.',
            'sort_order' => 2,
            'is_published' => '1',
            'is_placeholder' => '0',
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function validFacilityPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Laboratorium Komputer',
            'icon' => 'computer',
            'description' => 'Laboratorium komputer dengan perangkat terkini.',
            'image_alt' => 'Deretan komputer di laboratorium',
            'sort_order' => 3,
            'is_published' => '1',
            'is_placeholder' => '0',
        ], $overrides);
    }
}
