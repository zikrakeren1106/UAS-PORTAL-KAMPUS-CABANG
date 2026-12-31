<?php

namespace Tests\Feature\Admin;

use App\Models\Branch;
use App\Models\GalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Admin\Concerns\AdminContentTestHelpers;
use Tests\TestCase;

class GalleryCrudTest extends TestCase
{
    use AdminContentTestHelpers, RefreshDatabase;

    public function test_editor_dapat_membuat_dokumentasi_galeri_dengan_gambar_dan_slug_otomatis(): void
    {
        Storage::fake('uploads');
        $editor = $this->makeEditor();
        $mainBranch = $this->makeMainBranch();
        $otherBranch = Branch::factory()->create();

        $response = $this->actingAs($editor)->post(route('admin.gallery.store'), $this->validGalleryPayload([
            'title' => 'Workshop Robotika Mahasiswa 2026',
            'branch_id' => $otherBranch->id,
            'author_id' => $otherBranch->id + 999,
            'is_published' => '0',
        ]));

        $response->assertRedirect(route('admin.gallery.index'));
        $response->assertSessionHas('status', 'Dokumentasi galeri berhasil ditambahkan.');
        $response->assertSessionHasNoErrors();

        $item = GalleryItem::query()->sole();

        $this->assertSame($mainBranch->id, $item->branch_id);
        $this->assertSame($editor->id, $item->author_id);
        $this->assertSame('workshop-robotika-mahasiswa-2026', $item->slug);
        $this->assertSame('Akademik', $item->category);
        $this->assertSame('2026-12-18', $item->event_date->toDateString());
        $this->assertSame('Deskripsi lengkap kegiatan workshop robotika mahasiswa.', $item->description);
        $this->assertFalse($item->is_published);
        $this->assertStringStartsWith('uploads/gallery/', $item->image);
        $this->assertStoredUploadExists($item->image);
    }

    public function test_dokumentasi_tanpa_flag_status_menggunakan_default_terbit(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        $payload = $this->validGalleryPayload();
        unset($payload['is_published']);

        $this->actingAs($admin)
            ->post(route('admin.gallery.store'), $payload)
            ->assertSessionHasNoErrors();

        $this->assertTrue(GalleryItem::query()->sole()->is_published);
    }

    public function test_validasi_galeri_menolak_data_tidak_valid(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        $this->actingAs($admin)
            ->post(route('admin.gallery.store'), [])
            ->assertSessionHasErrors([
                'title',
                'category',
                'event_date',
                'excerpt',
                'description',
                'image',
            ]);

        $this->assertSame(0, GalleryItem::query()->count());

        $response = $this->actingAs($admin)->post(route('admin.gallery.store'), $this->validGalleryPayload([
            'category' => 'Kategori Tidak Terdaftar',
            'event_date' => 'bukan-tanggal',
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]));

        $response->assertSessionHasErrors(['category', 'event_date', 'image']);
        $this->assertSame(0, GalleryItem::query()->count());

        $this->actingAs($admin)
            ->post(route('admin.gallery.store'), $this->validGalleryPayload([
                'image' => $this->fakeImage('terlalu-besar.png')->size(3000),
            ]))
            ->assertSessionHasErrors('image');

        $this->assertSame(0, GalleryItem::query()->count());
    }

    public function test_slug_galeri_manual_divalidasi_unik_dan_slug_kosong_dibuat_unik_otomatis(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        $this->actingAs($admin)->post(route('admin.gallery.store'), $this->validGalleryPayload([
            'title' => 'Pekan Olahraga',
            'slug' => 'Pekan Olahraga',
        ]))->assertSessionHasNoErrors();

        $pertama = GalleryItem::query()->sole();
        $this->assertSame('pekan-olahraga', $pertama->slug);

        $this->actingAs($admin)->post(route('admin.gallery.store'), $this->validGalleryPayload([
            'title' => 'Pekan Olahraga',
            'slug' => '',
        ]))->assertSessionHasNoErrors();

        $kedua = GalleryItem::query()->where('slug', 'pekan-olahraga-2')->sole();
        $this->assertSame('Pekan Olahraga', $kedua->title);

        $this->actingAs($admin)
            ->post(route('admin.gallery.store'), $this->validGalleryPayload([
                'title' => 'Kegiatan Lain',
                'slug' => 'pekan-olahraga',
            ]))
            ->assertSessionHasErrors('slug');

        $this->assertSame(2, GalleryItem::query()->count());

        $this->actingAs($admin)
            ->put(route('admin.gallery.update', $pertama), $this->validGalleryPayload([
                'title' => 'Pekan Olahraga Diperbarui',
                'slug' => 'pekan-olahraga',
            ]))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->put(route('admin.gallery.update', $pertama), $this->validGalleryPayload([
                'title' => 'Pekan Olahraga Diperbarui',
                'slug' => 'pekan-olahraga-2',
            ]))
            ->assertSessionHasErrors('slug');

        $this->assertSame('pekan-olahraga', $pertama->fresh()->slug);
    }

    public function test_update_galeri_mengganti_gambar_dan_mempertahankan_gambar_lama_bila_tidak_ada_unggahan_baru(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();

        $oldImage = 'uploads/gallery/galeri-lama.png';
        Storage::disk('uploads')->put('gallery/galeri-lama.png', 'isi gambar lama');

        $item = GalleryItem::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'title' => 'Judul Galeri Awal',
            'slug' => 'galeri-awal',
            'image' => $oldImage,
            'is_published' => true,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.gallery.update', $item), $this->validGalleryPayload([
            'title' => 'Judul Galeri Baru',
            'slug' => 'galeri-awal',
            'category' => 'Kemahasiswaan',
            'event_date' => '2026-12-24',
            'excerpt' => 'Ringkasan galeri baru.',
            'description' => 'Deskripsi galeri baru.',
            'is_published' => '0',
            'image' => $this->fakeImage('galeri-baru.png'),
        ]));

        $response->assertRedirect(route('admin.gallery.index'));
        $response->assertSessionHas('status', 'Dokumentasi galeri berhasil diperbarui.');
        $response->assertSessionHasNoErrors();

        $item->refresh();

        $this->assertSame('Judul Galeri Baru', $item->title);
        $this->assertSame('galeri-awal', $item->slug);
        $this->assertSame('Kemahasiswaan', $item->category);
        $this->assertSame('2026-12-24', $item->event_date->toDateString());
        $this->assertFalse($item->is_published);
        $this->assertStringStartsWith('uploads/gallery/', $item->image);
        $this->assertNotSame($oldImage, $item->image);
        $this->assertStoredUploadExists($item->image);
        $this->assertStoredUploadMissing($oldImage);

        $gambarSaatIni = $item->image;
        $payloadTanpaGambar = $this->validGalleryPayload([
            'title' => 'Judul Galeri Baru Lagi',
            'slug' => 'galeri-awal',
        ]);
        unset($payloadTanpaGambar['image']);

        $this->actingAs($admin)
            ->put(route('admin.gallery.update', $item), $payloadTanpaGambar)
            ->assertSessionHasNoErrors();

        $this->assertSame('Judul Galeri Baru Lagi', $item->fresh()->title);
        $this->assertSame($gambarSaatIni, $item->fresh()->image);
        $this->assertStoredUploadExists($gambarSaatIni);
    }

    public function test_hapus_galeri_menghapus_gambar_unggahan_tetapi_mempertahankan_gambar_bawaan_seeder(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();

        $uploadedPath = 'uploads/gallery/galeri-akan-dihapus.png';
        Storage::disk('uploads')->put('gallery/galeri-akan-dihapus.png', 'isi gambar');

        $itemUnggahan = GalleryItem::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'image' => $uploadedPath,
        ]);
        $itemSeeder = GalleryItem::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'image' => 'images/berita_seminar.jpg',
        ]);

        $seederPath = public_path('images/berita_seminar.jpg');
        $this->assertFileExists($seederPath);

        $this->actingAs($admin)
            ->delete(route('admin.gallery.destroy', $itemUnggahan))
            ->assertRedirect(route('admin.gallery.index'))
            ->assertSessionHas('status', 'Dokumentasi galeri berhasil dihapus.');

        $this->assertDatabaseMissing('gallery_items', ['id' => $itemUnggahan->id]);
        $this->assertStoredUploadMissing($uploadedPath);

        $this->actingAs($admin)
            ->delete(route('admin.gallery.destroy', $itemSeeder))
            ->assertRedirect(route('admin.gallery.index'));

        $this->assertDatabaseMissing('gallery_items', ['id' => $itemSeeder->id]);
        $this->assertFileExists($seederPath);
    }

    public function test_hanya_galeri_cabang_utama_yang_tampil_dan_galeri_cabang_lain_404(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch(['name' => 'Kampus Utama']);
        $otherBranch = Branch::factory()->create(['name' => 'Kampus Lain']);

        $galeriUtama = GalleryItem::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'title' => 'Galeri Cabang Utama',
        ]);
        $galeriLain = GalleryItem::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $admin->id,
            'title' => 'Galeri Cabang Lain',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.gallery.index'))
            ->assertOk()
            ->assertSee('Galeri Cabang Utama')
            ->assertSee('Cabang utama aktif:')
            ->assertSee('Kampus Utama')
            ->assertDontSee('Galeri Cabang Lain');

        $this->actingAs($admin)
            ->get(route('admin.gallery.edit', $galeriUtama))
            ->assertOk()
            ->assertSee('Galeri Cabang Utama');

        $this->actingAs($admin)->get(route('admin.gallery.edit', $galeriLain))->assertNotFound();
        $this->actingAs($admin)->put(route('admin.gallery.update', $galeriLain), $this->validGalleryPayload())->assertNotFound();
        $this->actingAs($admin)->delete(route('admin.gallery.destroy', $galeriLain))->assertNotFound();

        $this->assertDatabaseHas('gallery_items', ['id' => $galeriLain->id, 'title' => 'Galeri Cabang Lain']);
    }

    public function test_daftar_galeri_dipaginasi_sepuluh_per_halaman_dan_menampilkan_penanda_status(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();
        $otherBranch = Branch::factory()->create();

        foreach (range(1, 11) as $nomor) {
            GalleryItem::factory()->create([
                'branch_id' => $mainBranch->id,
                'author_id' => $admin->id,
                'title' => sprintf('Galeri Uji %02d', $nomor),
                'event_date' => sprintf('2026-03-%02d', $nomor),
                'is_published' => $nomor !== 11,
            ]);
        }

        GalleryItem::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $admin->id,
            'title' => 'Galeri Cabang Lain',
        ]);

        $halamanPertama = $this->actingAs($admin)->get(route('admin.gallery.index'));

        $halamanPertama->assertOk();
        $halamanPertama->assertSee('Galeri Uji 11');
        $halamanPertama->assertSee('Galeri Uji 10');
        $halamanPertama->assertSee('Galeri Uji 02');
        $halamanPertama->assertDontSee('Galeri Uji 01');
        $halamanPertama->assertDontSee('Galeri Cabang Lain');
        $halamanPertama->assertSee('Draf');
        $halamanPertama->assertSee('Terbit');
        $halamanPertama->assertSee('Navigasi halaman daftar dokumentasi galeri');

        $halamanKedua = $this->actingAs($admin)->get(route('admin.gallery.index', ['page' => 2]));

        $halamanKedua->assertOk();
        $halamanKedua->assertSee('Galeri Uji 01');
        $halamanKedua->assertDontSee('Galeri Uji 11');
        $halamanKedua->assertDontSee('Galeri Cabang Lain');
    }
}
