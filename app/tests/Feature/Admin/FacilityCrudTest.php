<?php

namespace Tests\Feature\Admin;

use App\Models\Branch;
use App\Models\Facility;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Admin\Concerns\AdminContentTestHelpers;
use Tests\TestCase;

class FacilityCrudTest extends TestCase
{
    use AdminContentTestHelpers, RefreshDatabase;

    public function test_editor_dapat_membuat_fasilitas_dengan_gambar_dan_slug_otomatis(): void
    {
        Storage::fake('uploads');
        $editor = $this->makeEditor();
        $mainBranch = $this->makeMainBranch();
        $otherBranch = Branch::factory()->create();

        $response = $this->actingAs($editor)->post(route('admin.facilities.store'), $this->validFacilityPayload([
            'name' => 'Laboratorium Komputer Terpadu',
            'branch_id' => $otherBranch->id,
            'author_id' => $otherBranch->id + 999,
            'is_published' => '0',
            'is_placeholder' => '1',
            'image' => $this->fakeImage('fasilitas.png'),
        ]));

        $response->assertRedirect(route('admin.facilities.index'));
        $response->assertSessionHas('status', 'Fasilitas berhasil ditambahkan.');
        $response->assertSessionHasNoErrors();

        $facility = Facility::query()->sole();

        $this->assertSame($mainBranch->id, $facility->branch_id);
        $this->assertSame($editor->id, $facility->author_id);
        $this->assertSame('laboratorium-komputer-terpadu', $facility->slug);
        $this->assertSame('computer', $facility->icon);
        $this->assertSame(3, $facility->sort_order);
        $this->assertFalse($facility->is_published);
        $this->assertTrue($facility->is_placeholder);
        $this->assertStringStartsWith('uploads/facilities/', $facility->image);
        $this->assertStoredUploadExists($facility->image);
    }

    public function test_fasilitas_tanpa_gambar_dan_tanpa_flag_status_tetap_dapat_dibuat(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        $payload = $this->validFacilityPayload();
        unset($payload['is_published'], $payload['is_placeholder']);

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), $payload)
            ->assertSessionHasNoErrors();

        $facility = Facility::query()->sole();

        $this->assertNull($facility->image);
        $this->assertNull($facility->image_alt);
        $this->assertTrue($facility->is_published);
        $this->assertFalse($facility->is_placeholder);
    }

    public function test_validasi_fasilitas_menolak_data_tidak_valid(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [])
            ->assertSessionHasErrors([
                'name',
                'icon',
                'description',
                'sort_order',
            ]);

        $this->assertSame(0, Facility::query()->count());

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), $this->validFacilityPayload([
                'icon' => 'Ikon Tidak Valid!',
                'sort_order' => -1,
                'description' => '',
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ]))
            ->assertSessionHasErrors(['icon', 'sort_order', 'description', 'image']);

        $this->assertSame(0, Facility::query()->count());

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), $this->validFacilityPayload([
                'image' => $this->fakeImage('terlalu-besar.png')->size(3000),
            ]))
            ->assertSessionHasErrors('image');

        $this->assertSame(0, Facility::query()->count());
    }

    public function test_slug_fasilitas_manual_divalidasi_unik_dan_slug_kosong_dibuat_unik_otomatis(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        $this->actingAs($admin)->post(route('admin.facilities.store'), $this->validFacilityPayload([
            'name' => 'Perpustakaan Pusat',
            'slug' => 'Perpustakaan Pusat',
        ]))->assertSessionHasNoErrors();

        $pertama = Facility::query()->sole();
        $this->assertSame('perpustakaan-pusat', $pertama->slug);

        $this->actingAs($admin)->post(route('admin.facilities.store'), $this->validFacilityPayload([
            'name' => 'Perpustakaan Pusat',
            'slug' => '',
        ]))->assertSessionHasNoErrors();

        $kedua = Facility::query()->where('slug', 'perpustakaan-pusat-2')->sole();
        $this->assertSame('Perpustakaan Pusat', $kedua->name);

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), $this->validFacilityPayload([
                'name' => 'Fasilitas Lain',
                'slug' => 'perpustakaan-pusat',
            ]))
            ->assertSessionHasErrors('slug');

        $this->assertSame(2, Facility::query()->count());

        $this->actingAs($admin)
            ->put(route('admin.facilities.update', $pertama), $this->validFacilityPayload([
                'name' => 'Perpustakaan Pusat Diperbarui',
                'slug' => 'perpustakaan-pusat',
            ]))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->put(route('admin.facilities.update', $pertama), $this->validFacilityPayload([
                'name' => 'Perpustakaan Pusat Diperbarui',
                'slug' => 'perpustakaan-pusat-2',
            ]))
            ->assertSessionHasErrors('slug');

        $this->assertSame('perpustakaan-pusat', $pertama->fresh()->slug);
    }

    public function test_update_fasilitas_mengganti_gambar_dan_menghapus_gambar_saat_remove_image_dicentang(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();

        $oldImage = 'uploads/facilities/fasilitas-lama.png';
        Storage::disk('uploads')->put('facilities/fasilitas-lama.png', 'isi gambar lama');

        $facility = Facility::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'name' => 'Fasilitas Awal',
            'slug' => 'fasilitas-awal',
            'image' => $oldImage,
            'image_alt' => 'Gambar fasilitas lama',
            'is_published' => true,
            'is_placeholder' => false,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.facilities.update', $facility), $this->validFacilityPayload([
            'name' => 'Fasilitas Baru',
            'slug' => 'fasilitas-awal',
            'icon' => 'science',
            'description' => 'Deskripsi fasilitas baru.',
            'image_alt' => 'Gambar fasilitas baru',
            'sort_order' => 7,
            'is_published' => '0',
            'is_placeholder' => '1',
            'image' => $this->fakeImage('fasilitas-baru.png'),
            'remove_image' => '0',
        ]));

        $response->assertRedirect(route('admin.facilities.index'));
        $response->assertSessionHas('status', 'Fasilitas berhasil diperbarui.');
        $response->assertSessionHasNoErrors();

        $facility->refresh();

        $this->assertSame('Fasilitas Baru', $facility->name);
        $this->assertSame('fasilitas-awal', $facility->slug);
        $this->assertSame('science', $facility->icon);
        $this->assertSame('Deskripsi fasilitas baru.', $facility->description);
        $this->assertSame('Gambar fasilitas baru', $facility->image_alt);
        $this->assertSame(7, $facility->sort_order);
        $this->assertFalse($facility->is_published);
        $this->assertTrue($facility->is_placeholder);
        $this->assertStringStartsWith('uploads/facilities/', $facility->image);
        $this->assertNotSame($oldImage, $facility->image);
        $this->assertStoredUploadExists($facility->image);
        $this->assertStoredUploadMissing($oldImage);

        // Update tanpa gambar baru dan tanpa remove_image mempertahankan gambar.
        $gambarSaatIni = $facility->image;
        $payloadTanpaGambar = $this->validFacilityPayload([
            'name' => 'Fasilitas Baru',
            'slug' => 'fasilitas-awal',
        ]);
        unset($payloadTanpaGambar['image']);

        $this->actingAs($admin)
            ->put(route('admin.facilities.update', $facility), $payloadTanpaGambar)
            ->assertSessionHasNoErrors();

        $this->assertSame($gambarSaatIni, $facility->fresh()->image);
        $this->assertStoredUploadExists($gambarSaatIni);

        // Mencentang remove_image tanpa unggahan baru mengosongkan gambar dan
        // menghapus file unggahan lama setelah transaksi berhasil.
        $this->actingAs($admin)
            ->put(route('admin.facilities.update', $facility), array_merge($payloadTanpaGambar, [
                'remove_image' => '1',
            ]))
            ->assertSessionHasNoErrors();

        $this->assertNull($facility->fresh()->image);
        $this->assertStoredUploadMissing($gambarSaatIni);
    }

    public function test_remove_image_pada_gambar_bawaan_seeder_tidak_menghapus_file_publik(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();
        $seederPath = public_path('images/berita_seminar.jpg');
        $this->assertFileExists($seederPath);

        $facility = Facility::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'image' => 'images/berita_seminar.jpg',
        ]);

        $payload = $this->validFacilityPayload([
            'name' => $facility->name,
            'slug' => $facility->slug,
            'remove_image' => '1',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.facilities.update', $facility), $payload)
            ->assertSessionHasNoErrors();

        $this->assertNull($facility->fresh()->image);
        $this->assertFileExists($seederPath);
    }

    public function test_hapus_fasilitas_menghapus_gambar_unggahan_tetapi_mempertahankan_gambar_bawaan_seeder(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();

        $uploadedPath = 'uploads/facilities/fasilitas-akan-dihapus.png';
        Storage::disk('uploads')->put('facilities/fasilitas-akan-dihapus.png', 'isi gambar');

        $fasilitasUnggahan = Facility::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'image' => $uploadedPath,
        ]);
        $fasilitasSeeder = Facility::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'image' => 'images/berita_seminar.jpg',
        ]);

        $seederPath = public_path('images/berita_seminar.jpg');

        $this->actingAs($admin)
            ->delete(route('admin.facilities.destroy', $fasilitasUnggahan))
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('status', 'Fasilitas berhasil dihapus.');

        $this->assertDatabaseMissing('facilities', ['id' => $fasilitasUnggahan->id]);
        $this->assertStoredUploadMissing($uploadedPath);

        $this->actingAs($admin)
            ->delete(route('admin.facilities.destroy', $fasilitasSeeder))
            ->assertRedirect(route('admin.facilities.index'));

        $this->assertDatabaseMissing('facilities', ['id' => $fasilitasSeeder->id]);
        $this->assertFileExists($seederPath);
    }

    public function test_hanya_fasilitas_cabang_utama_yang_tampil_dan_fasilitas_cabang_lain_404(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch(['name' => 'Kampus Utama']);
        $otherBranch = Branch::factory()->create(['name' => 'Kampus Lain']);

        $fasilitasUtama = Facility::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'name' => 'Fasilitas Cabang Utama',
        ]);
        $fasilitasLain = Facility::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $admin->id,
            'name' => 'Fasilitas Cabang Lain',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.facilities.index'))
            ->assertOk()
            ->assertSee('Fasilitas Cabang Utama')
            ->assertSee('Cabang utama aktif:')
            ->assertSee('Kampus Utama')
            ->assertDontSee('Fasilitas Cabang Lain');

        $this->actingAs($admin)
            ->get(route('admin.facilities.edit', $fasilitasUtama))
            ->assertOk()
            ->assertSee('Fasilitas Cabang Utama');

        $this->actingAs($admin)->get(route('admin.facilities.edit', $fasilitasLain))->assertNotFound();
        $this->actingAs($admin)->put(route('admin.facilities.update', $fasilitasLain), $this->validFacilityPayload())->assertNotFound();
        $this->actingAs($admin)->delete(route('admin.facilities.destroy', $fasilitasLain))->assertNotFound();

        $this->assertDatabaseHas('facilities', ['id' => $fasilitasLain->id, 'name' => 'Fasilitas Cabang Lain']);
    }

    public function test_daftar_fasilitas_dipaginasi_sepuluh_per_halaman_dan_menampilkan_penanda_status(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();
        $otherBranch = Branch::factory()->create();

        foreach (range(1, 11) as $nomor) {
            Facility::factory()->create([
                'branch_id' => $mainBranch->id,
                'author_id' => $admin->id,
                'name' => sprintf('Fasilitas Uji %02d', $nomor),
                'sort_order' => $nomor,
                'is_published' => $nomor !== 10,
                'is_placeholder' => $nomor === 9,
            ]);
        }

        Facility::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $admin->id,
            'name' => 'Fasilitas Cabang Lain',
            'sort_order' => 0,
        ]);

        $halamanPertama = $this->actingAs($admin)->get(route('admin.facilities.index'));

        $halamanPertama->assertOk();
        $halamanPertama->assertSee('Fasilitas Uji 01');
        $halamanPertama->assertSee('Fasilitas Uji 10');
        $halamanPertama->assertDontSee('Fasilitas Uji 11');
        $halamanPertama->assertDontSee('Fasilitas Cabang Lain');
        $halamanPertama->assertSee('Draf');
        $halamanPertama->assertSee('Terbit');
        $halamanPertama->assertSee('Contoh');
        $halamanPertama->assertSee('Navigasi halaman daftar fasilitas');

        $halamanKedua = $this->actingAs($admin)->get(route('admin.facilities.index', ['page' => 2]));

        $halamanKedua->assertOk();
        $halamanKedua->assertSee('Fasilitas Uji 11');
        $halamanKedua->assertDontSee('Fasilitas Uji 01');
        $halamanKedua->assertDontSee('Fasilitas Cabang Lain');
    }
}
