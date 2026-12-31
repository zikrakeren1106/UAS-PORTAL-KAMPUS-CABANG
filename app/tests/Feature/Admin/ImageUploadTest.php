<?php

namespace Tests\Feature\Admin;

use App\Models\Branch;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\News;
use App\Support\AdminImageStorage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\Feature\Admin\Concerns\AdminContentTestHelpers;
use Tests\TestCase;

class ImageUploadTest extends TestCase
{
    use AdminContentTestHelpers, RefreshDatabase;

    public function test_unggah_ganti_dan_hapus_gambar_hero_serta_foto_pimpinan_cabang(): void
    {
        Storage::fake('uploads');
        $editor = $this->makeEditor();

        $payload = $this->validBranchPayload([
            'name' => 'Kampus Dengan Gambar',
            'hero_image' => $this->fakeImage('hero.png'),
            'leaders' => [
                [
                    'name' => 'Dr. Pimpinan Bergambar',
                    'role' => 'Direktur Kampus Cabang',
                    'description' => 'Memimpin kampus cabang dengan dedikasi.',
                    'featured' => '1',
                    'is_placeholder' => '0',
                    'image' => $this->fakeImage('pimpinan.png'),
                ],
            ],
        ]);

        $response = $this->actingAs($editor)->post(route('admin.branches.store'), $payload);

        $response->assertRedirect(route('admin.branches.index'));
        $response->assertSessionHasNoErrors();

        $branch = Branch::query()->where('name', 'Kampus Dengan Gambar')->sole();
        $heroPertama = $branch->hero_image;
        $pimpinanPertama = $branch->leaders[0]['image'];

        $this->assertStringStartsWith('uploads/branches/hero/', $heroPertama);
        $this->assertStringStartsWith('uploads/branches/leaders/', $pimpinanPertama);
        $this->assertStoredUploadExists($heroPertama);
        $this->assertStoredUploadExists($pimpinanPertama);

        // Ganti gambar hero dan foto pimpinan sekaligus.
        $response = $this->actingAs($editor)->put(route('admin.branches.update', $branch), $this->validBranchPayload([
            'name' => 'Kampus Dengan Gambar',
            'slug' => $branch->slug,
            'hero_image' => $this->fakeImage('hero-baru.png'),
            'leaders' => [
                [
                    'name' => 'Dr. Pimpinan Baru',
                    'role' => 'Direktur Kampus Cabang',
                    'description' => 'Memimpin kampus cabang dengan dedikasi.',
                    'featured' => '1',
                    'is_placeholder' => '0',
                    'existing_image' => $pimpinanPertama,
                    'remove_image' => '0',
                    'image' => $this->fakeImage('pimpinan-baru.png'),
                ],
            ],
        ]));

        $response->assertRedirect(route('admin.branches.index'));
        $response->assertSessionHasNoErrors();

        $branch->refresh();
        $heroKedua = $branch->hero_image;
        $pimpinanKedua = $branch->leaders[0]['image'];

        $this->assertSame('Dr. Pimpinan Baru', $branch->leaders[0]['name']);
        $this->assertNotSame($heroPertama, $heroKedua);
        $this->assertNotSame($pimpinanPertama, $pimpinanKedua);
        $this->assertStoredUploadExists($heroKedua);
        $this->assertStoredUploadExists($pimpinanKedua);
        $this->assertStoredUploadMissing($heroPertama);
        $this->assertStoredUploadMissing($pimpinanPertama);

        // Hapus gambar hero dan foto pimpinan tanpa mengunggah pengganti.
        $response = $this->actingAs($editor)->put(route('admin.branches.update', $branch), $this->validBranchPayload([
            'name' => 'Kampus Dengan Gambar',
            'slug' => $branch->slug,
            'remove_hero_image' => '1',
            'leaders' => [
                [
                    'name' => 'Dr. Pimpinan Baru',
                    'role' => 'Direktur Kampus Cabang',
                    'description' => 'Memimpin kampus cabang dengan dedikasi.',
                    'featured' => '1',
                    'is_placeholder' => '0',
                    'existing_image' => $pimpinanKedua,
                    'remove_image' => '1',
                ],
            ],
        ]));

        $response->assertRedirect(route('admin.branches.index'));
        $response->assertSessionHasNoErrors();

        $branch->refresh();

        $this->assertNull($branch->hero_image);
        $this->assertNull($branch->leaders[0]['image']);
        $this->assertStoredUploadMissing($heroKedua);
        $this->assertStoredUploadMissing($pimpinanKedua);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_mengganti_gambar_bawaan_seeder_pada_cabang_tidak_menghapus_file_publik(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();

        $heroSeeder = public_path('images/hero_kampus.jpg');
        $pimpinanSeeder = public_path('images/sambutan_direktur.jpg');
        $this->assertFileExists($heroSeeder);
        $this->assertFileExists($pimpinanSeeder);

        $branch = $this->makeMainBranch([
            'hero_image' => 'images/hero_kampus.jpg',
            'leaders' => [
                [
                    'name' => 'Pimpinan Awal',
                    'role' => 'Direktur',
                    'description' => 'Deskripsi pimpinan awal.',
                    'image' => 'images/sambutan_direktur.jpg',
                    'featured' => true,
                    'is_placeholder' => false,
                ],
            ],
        ]);

        $response = $this->actingAs($admin)->put(route('admin.branches.update', $branch), $this->validBranchPayload([
            'name' => $branch->name,
            'slug' => $branch->slug,
            'hero_image' => $this->fakeImage('hero-baru.png'),
            'leaders' => [
                [
                    'name' => 'Pimpinan Baru',
                    'role' => 'Direktur',
                    'description' => 'Deskripsi pimpinan baru.',
                    'featured' => '1',
                    'is_placeholder' => '0',
                    'existing_image' => 'images/sambutan_direktur.jpg',
                    'remove_image' => '0',
                    'image' => $this->fakeImage('pimpinan-baru.png'),
                ],
            ],
        ]));

        $response->assertSessionHasNoErrors();

        $branch->refresh();

        $this->assertStringStartsWith('uploads/branches/hero/', $branch->hero_image);
        $this->assertStringStartsWith('uploads/branches/leaders/', $branch->leaders[0]['image']);
        $this->assertStoredUploadExists($branch->hero_image);
        $this->assertStoredUploadExists($branch->leaders[0]['image']);
        $this->assertFileExists($heroSeeder);
        $this->assertFileExists($pimpinanSeeder);
    }

    public function test_transaksi_gagal_saat_menyimpan_berita_baru_menghapus_file_gambar_baru(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        News::creating(function (): void {
            throw new RuntimeException('Simulasi kegagalan transaksi simpan berita.');
        });

        $this->withoutExceptionHandling();

        try {
            $this->actingAs($admin)->post(route('admin.news.store'), $this->validNewsPayload());
            $this->fail('Penyimpanan berita seharusnya gagal karena simulasi kegagalan transaksi.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulasi kegagalan transaksi simpan berita.', $exception->getMessage());
        }

        $this->assertSame(0, News::query()->count());
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_transaksi_gagal_saat_update_berita_mempertahankan_gambar_lama_dan_menghapus_gambar_baru(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();

        $oldImage = 'uploads/news/berita-lama.png';
        Storage::disk('uploads')->put('news/berita-lama.png', 'isi gambar lama');

        $news = News::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'title' => 'Judul Lama',
            'image' => $oldImage,
        ]);

        News::updating(function (): void {
            throw new RuntimeException('Simulasi kegagalan transaksi update berita.');
        });

        $this->withoutExceptionHandling();

        try {
            $this->actingAs($admin)->put(route('admin.news.update', $news), $this->validNewsPayload([
                'title' => 'Judul Baru',
                'slug' => $news->slug,
                'image' => $this->fakeImage('berita-baru.png'),
            ]));
            $this->fail('Update berita seharusnya gagal karena simulasi kegagalan transaksi.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulasi kegagalan transaksi update berita.', $exception->getMessage());
        }

        $news->refresh();

        $this->assertSame('Judul Lama', $news->title);
        $this->assertSame($oldImage, $news->image);
        $this->assertStoredUploadExists($oldImage);
        $this->assertEqualsCanonicalizing(['news/berita-lama.png'], Storage::disk('uploads')->allFiles());
    }

    public function test_transaksi_gagal_saat_menyimpan_galeri_baru_menghapus_file_gambar_baru(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        GalleryItem::creating(function (): void {
            throw new RuntimeException('Simulasi kegagalan transaksi simpan galeri.');
        });

        $this->withoutExceptionHandling();

        try {
            $this->actingAs($admin)->post(route('admin.gallery.store'), $this->validGalleryPayload());
            $this->fail('Penyimpanan galeri seharusnya gagal karena simulasi kegagalan transaksi.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulasi kegagalan transaksi simpan galeri.', $exception->getMessage());
        }

        $this->assertSame(0, GalleryItem::query()->count());
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_transaksi_gagal_saat_update_fasilitas_mempertahankan_gambar_lama_dan_menghapus_gambar_baru(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();

        $oldImage = 'uploads/facilities/fasilitas-lama.png';
        Storage::disk('uploads')->put('facilities/fasilitas-lama.png', 'isi gambar lama');

        $facility = Facility::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'name' => 'Fasilitas Lama',
            'image' => $oldImage,
        ]);

        Facility::updating(function (): void {
            throw new RuntimeException('Simulasi kegagalan transaksi update fasilitas.');
        });

        $this->withoutExceptionHandling();

        try {
            $this->actingAs($admin)->put(route('admin.facilities.update', $facility), $this->validFacilityPayload([
                'name' => 'Fasilitas Baru',
                'slug' => $facility->slug,
                'image' => $this->fakeImage('fasilitas-baru.png'),
                'remove_image' => '0',
            ]));
            $this->fail('Update fasilitas seharusnya gagal karena simulasi kegagalan transaksi.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulasi kegagalan transaksi update fasilitas.', $exception->getMessage());
        }

        $facility->refresh();

        $this->assertSame('Fasilitas Lama', $facility->name);
        $this->assertSame($oldImage, $facility->image);
        $this->assertStoredUploadExists($oldImage);
        $this->assertEqualsCanonicalizing(['facilities/fasilitas-lama.png'], Storage::disk('uploads')->allFiles());
    }

    public function test_transaksi_gagal_saat_menyimpan_cabang_baru_menghapus_semua_file_gambar_baru(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        Branch::creating(function (): void {
            throw new RuntimeException('Simulasi kegagalan transaksi simpan cabang.');
        });

        $this->withoutExceptionHandling();

        try {
            $this->actingAs($admin)->post(route('admin.branches.store'), $this->validBranchPayload([
                'name' => 'Kampus Gagal Disimpan',
                'hero_image' => $this->fakeImage('hero-gagal.png'),
                'leaders' => [
                    [
                        'name' => 'Pimpinan Gagal',
                        'role' => 'Direktur',
                        'description' => 'Deskripsi pimpinan.',
                        'featured' => '1',
                        'is_placeholder' => '0',
                        'image' => $this->fakeImage('pimpinan-gagal.png'),
                    ],
                ],
            ]));
            $this->fail('Penyimpanan cabang seharusnya gagal karena simulasi kegagalan transaksi.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulasi kegagalan transaksi simpan cabang.', $exception->getMessage());
        }

        $this->assertDatabaseMissing('branches', ['name' => 'Kampus Gagal Disimpan']);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_transaksi_gagal_saat_update_cabang_mempertahankan_semua_gambar_lama_dan_menghapus_gambar_baru(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();

        $oldHero = 'uploads/branches/hero/hero-lama.png';
        $oldLeader = 'uploads/branches/leaders/pimpinan-lama.png';
        Storage::disk('uploads')->put('branches/hero/hero-lama.png', 'hero lama');
        Storage::disk('uploads')->put('branches/leaders/pimpinan-lama.png', 'pimpinan lama');

        $branch = $this->makeMainBranch([
            'name' => 'Kampus Lama',
            'hero_image' => $oldHero,
            'leaders' => [
                [
                    'name' => 'Pimpinan Lama',
                    'role' => 'Direktur',
                    'description' => 'Deskripsi pimpinan lama.',
                    'image' => $oldLeader,
                    'featured' => true,
                    'is_placeholder' => false,
                ],
            ],
        ]);

        Branch::updating(function (): void {
            throw new RuntimeException('Simulasi kegagalan transaksi update cabang.');
        });

        $this->withoutExceptionHandling();

        try {
            $this->actingAs($admin)->put(route('admin.branches.update', $branch), $this->validBranchPayload([
                'name' => 'Kampus Baru Gagal',
                'slug' => $branch->slug,
                'hero_image' => $this->fakeImage('hero-baru.png'),
                'leaders' => [
                    [
                        'name' => 'Pimpinan Baru Gagal',
                        'role' => 'Direktur',
                        'description' => 'Deskripsi pimpinan baru.',
                        'featured' => '1',
                        'is_placeholder' => '0',
                        'existing_image' => $oldLeader,
                        'remove_image' => '0',
                        'image' => $this->fakeImage('pimpinan-baru.png'),
                    ],
                ],
            ]));
            $this->fail('Update cabang seharusnya gagal karena simulasi kegagalan transaksi.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulasi kegagalan transaksi update cabang.', $exception->getMessage());
        }

        $branch->refresh();

        $this->assertSame('Kampus Lama', $branch->name);
        $this->assertSame($oldHero, $branch->hero_image);
        $this->assertSame('Pimpinan Lama', $branch->leaders[0]['name']);
        $this->assertSame($oldLeader, $branch->leaders[0]['image']);
        $this->assertStoredUploadExists($oldHero);
        $this->assertStoredUploadExists($oldLeader);
        $this->assertEqualsCanonicalizing(
            ['branches/hero/hero-lama.png', 'branches/leaders/pimpinan-lama.png'],
            Storage::disk('uploads')->allFiles()
        );
    }

    public function test_layanan_gambar_hanya_menghapus_path_uploads_yang_valid(): void
    {
        $storage = $this->app->make(AdminImageStorage::class);

        $this->assertTrue($storage->isManagedPath('uploads/news/berita.png'));
        $this->assertFalse($storage->isManagedPath('images/berita_seminar.jpg'));
        $this->assertFalse($storage->isManagedPath('uploads/../rahasia.png'));
        $this->assertFalse($storage->isManagedPath('/uploads/news/berita.png'));
        $this->assertFalse($storage->isManagedPath(null));

        $seederPath = public_path('images/berita_seminar.jpg');
        $this->assertFileExists($seederPath);

        $storage->delete('images/berita_seminar.jpg');
        $storage->delete('uploads/../.env');
        $storage->delete(null);

        $this->assertFileExists($seederPath);
    }
}
