<?php

namespace Tests\Feature\Admin;

use App\Models\Branch;
use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Admin\Concerns\AdminContentTestHelpers;
use Tests\TestCase;

class NewsCrudTest extends TestCase
{
    use AdminContentTestHelpers, RefreshDatabase;

    public function test_editor_dapat_membuat_berita_dengan_gambar_dan_slug_otomatis(): void
    {
        Storage::fake('uploads');
        $editor = $this->makeEditor();
        $mainBranch = $this->makeMainBranch();
        $otherBranch = Branch::factory()->create();

        $payload = $this->validNewsPayload([
            'title' => 'Seminar Nasional Teknologi Terapan 2026',
            'branch_id' => $otherBranch->id,
            'author_id' => $otherBranch->id + 999,
            'is_published' => '0',
            'is_sample' => '1',
        ]);

        $response = $this->actingAs($editor)->post(route('admin.news.store'), $payload);

        $response->assertRedirect(route('admin.news.index'));
        $response->assertSessionHas('status', 'Berita berhasil ditambahkan.');
        $response->assertSessionHasNoErrors();

        $news = News::query()->sole();

        $this->assertSame($mainBranch->id, $news->branch_id);
        $this->assertSame($editor->id, $news->author_id);
        $this->assertSame('seminar-nasional-teknologi-terapan-2026', $news->slug);
        $this->assertSame([
            'Paragraf pertama berita seminar.',
            'Paragraf kedua berita seminar.',
        ], $news->body);
        $this->assertSame('Akademik', $news->category);
        $this->assertFalse($news->is_published);
        $this->assertTrue($news->is_sample);
        $this->assertSame('2026-12-20', $news->published_at->toDateString());
        $this->assertStringStartsWith('uploads/news/', $news->image);
        $this->assertStoredUploadExists($news->image);
    }

    public function test_berita_tanpa_flag_status_menggunakan_default_terbit_dan_bukan_contoh(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();

        $payload = $this->validNewsPayload();
        unset($payload['is_published'], $payload['is_sample']);

        $this->actingAs($admin)
            ->post(route('admin.news.store'), $payload)
            ->assertSessionHasNoErrors();

        $news = News::query()->sole();
        $this->assertTrue($news->is_published);
        $this->assertFalse($news->is_sample);
        $this->assertSame($mainBranch->id, $news->branch_id);
    }

    public function test_validasi_berita_menolak_data_tidak_valid(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        $this->actingAs($admin)
            ->post(route('admin.news.store'), [])
            ->assertSessionHasErrors([
                'title',
                'category',
                'excerpt',
                'body',
                'image',
                'published_at',
            ]);

        $this->assertSame(0, News::query()->count());

        $response = $this->actingAs($admin)->post(route('admin.news.store'), $this->validNewsPayload([
            'category' => 'Kategori Tidak Terdaftar',
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            'body' => ['', '   '],
        ]));

        $response->assertSessionHasErrors(['category', 'image', 'body']);
        $this->assertSame(0, News::query()->count());

        $response = $this->actingAs($admin)->post(route('admin.news.store'), $this->validNewsPayload([
            'image' => $this->fakeImage('terlalu-besar.png')->size(3000),
        ]));

        $response->assertSessionHasErrors('image');
        $this->assertSame(0, News::query()->count());
    }

    public function test_slug_berita_manual_divalidasi_unik_dan_slug_kosong_dibuat_unik_otomatis(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        $this->actingAs($admin)->post(route('admin.news.store'), $this->validNewsPayload([
            'title' => 'Seminar Nasional',
            'slug' => 'Seminar Nasional',
        ]))->assertSessionHasNoErrors();

        $pertama = News::query()->sole();
        $this->assertSame('seminar-nasional', $pertama->slug);

        $this->actingAs($admin)->post(route('admin.news.store'), $this->validNewsPayload([
            'title' => 'Seminar Nasional',
            'slug' => '',
        ]))->assertSessionHasNoErrors();

        $kedua = News::query()->where('slug', 'seminar-nasional-2')->sole();
        $this->assertSame('Seminar Nasional', $kedua->title);

        $this->actingAs($admin)
            ->post(route('admin.news.store'), $this->validNewsPayload([
                'title' => 'Judul Lain',
                'slug' => 'seminar-nasional',
            ]))
            ->assertSessionHasErrors('slug');

        $this->assertSame(2, News::query()->count());

        // Slug milik sendiri boleh dipertahankan, slug milik berita lain ditolak.
        $this->actingAs($admin)
            ->put(route('admin.news.update', $pertama), $this->validNewsPayload([
                'title' => 'Seminar Nasional Diperbarui',
                'slug' => 'seminar-nasional',
            ]))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->put(route('admin.news.update', $pertama), $this->validNewsPayload([
                'title' => 'Seminar Nasional Diperbarui',
                'slug' => 'seminar-nasional-2',
            ]))
            ->assertSessionHasErrors('slug');

        $this->assertSame('seminar-nasional', $pertama->fresh()->slug);
    }

    public function test_update_berita_mengganti_gambar_dan_mempertahankan_gambar_lama_bila_tidak_ada_unggahan_baru(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();

        $oldImage = 'uploads/news/gambar-lama.png';
        Storage::disk('uploads')->put('news/gambar-lama.png', 'isi gambar lama');

        $news = News::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'title' => 'Judul Awal',
            'slug' => 'berita-awal',
            'image' => $oldImage,
            'published_at' => '2026-12-01',
            'is_published' => true,
            'is_sample' => false,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.news.update', $news), $this->validNewsPayload([
            'title' => 'Judul Berubah',
            'slug' => 'berita-awal',
            'category' => 'Kegiatan',
            'excerpt' => 'Ringkasan berita yang sudah diperbarui.',
            'body' => ['Paragraf baru berita.'],
            'published_at' => '2026-12-22',
            'is_published' => '0',
            'is_sample' => '1',
            'image' => $this->fakeImage('gambar-baru.png'),
        ]));

        $response->assertRedirect(route('admin.news.index'));
        $response->assertSessionHas('status', 'Berita berhasil diperbarui.');
        $response->assertSessionHasNoErrors();

        $news->refresh();

        $this->assertSame('Judul Berubah', $news->title);
        $this->assertSame('berita-awal', $news->slug);
        $this->assertSame('Kegiatan', $news->category);
        $this->assertSame('Ringkasan berita yang sudah diperbarui.', $news->excerpt);
        $this->assertSame(['Paragraf baru berita.'], $news->body);
        $this->assertSame('2026-12-22', $news->published_at->toDateString());
        $this->assertFalse($news->is_published);
        $this->assertTrue($news->is_sample);
        $this->assertStringStartsWith('uploads/news/', $news->image);
        $this->assertNotSame($oldImage, $news->image);
        $this->assertStoredUploadExists($news->image);
        $this->assertStoredUploadMissing($oldImage);

        // Update tanpa file gambar baru tidak mengubah gambar yang tersimpan.
        $gambarSaatIni = $news->image;
        $payloadTanpaGambar = $this->validNewsPayload([
            'title' => 'Judul Berubah Lagi',
            'slug' => 'berita-awal',
        ]);
        unset($payloadTanpaGambar['image']);

        $this->actingAs($admin)
            ->put(route('admin.news.update', $news), $payloadTanpaGambar)
            ->assertSessionHasNoErrors();

        $this->assertSame($gambarSaatIni, $news->fresh()->image);
        $this->assertStoredUploadExists($gambarSaatIni);
    }

    public function test_hapus_berita_menghapus_gambar_unggahan_tetapi_mempertahankan_gambar_bawaan_seeder(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();

        $uploadedPath = 'uploads/news/berita-akan-dihapus.png';
        Storage::disk('uploads')->put('news/berita-akan-dihapus.png', 'isi gambar');

        $newsDenganUnggahan = News::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'image' => $uploadedPath,
        ]);
        $newsDenganGambarSeeder = News::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'image' => 'images/berita_seminar.jpg',
        ]);

        $seederPath = public_path('images/berita_seminar.jpg');
        $this->assertFileExists($seederPath);

        $this->actingAs($admin)
            ->delete(route('admin.news.destroy', $newsDenganUnggahan))
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('status', 'Berita berhasil dihapus.');

        $this->assertDatabaseMissing('news', ['id' => $newsDenganUnggahan->id]);
        $this->assertStoredUploadMissing($uploadedPath);

        $this->actingAs($admin)
            ->delete(route('admin.news.destroy', $newsDenganGambarSeeder))
            ->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseMissing('news', ['id' => $newsDenganGambarSeeder->id]);
        $this->assertFileExists($seederPath);
    }

    public function test_hanya_berita_cabang_utama_yang_tampil_dan_berita_cabang_lain_404(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch(['name' => 'Kampus Utama']);
        $otherBranch = Branch::factory()->create(['name' => 'Kampus Lain']);

        $beritaUtama = News::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'title' => 'Berita Cabang Utama',
        ]);
        $beritaLain = News::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $admin->id,
            'title' => 'Berita Cabang Lain',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.news.index'))
            ->assertOk()
            ->assertSee('Berita Cabang Utama')
            ->assertSee('Cabang utama aktif:')
            ->assertSee('Kampus Utama')
            ->assertDontSee('Berita Cabang Lain');

        $this->actingAs($admin)
            ->get(route('admin.news.edit', $beritaUtama))
            ->assertOk()
            ->assertSee('Berita Cabang Utama');

        $this->actingAs($admin)->get(route('admin.news.edit', $beritaLain))->assertNotFound();
        $this->actingAs($admin)->put(route('admin.news.update', $beritaLain), $this->validNewsPayload())->assertNotFound();
        $this->actingAs($admin)->delete(route('admin.news.destroy', $beritaLain))->assertNotFound();

        $this->assertDatabaseHas('news', ['id' => $beritaLain->id, 'title' => 'Berita Cabang Lain']);
    }

    public function test_daftar_berita_dipaginasi_sepuluh_per_halaman_dan_menampilkan_penanda_status(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();
        $otherBranch = Branch::factory()->create();

        foreach (range(1, 11) as $nomor) {
            News::factory()->create([
                'branch_id' => $mainBranch->id,
                'author_id' => $admin->id,
                'title' => sprintf('Berita Uji %02d', $nomor),
                'published_at' => sprintf('2026-01-%02d', $nomor),
                'is_published' => ! in_array($nomor, [1, 11], true),
                'is_sample' => $nomor === 10,
            ]);
        }

        News::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $admin->id,
            'title' => 'Berita Cabang Lain',
        ]);

        $halamanPertama = $this->actingAs($admin)->get(route('admin.news.index'));

        $halamanPertama->assertOk();
        $halamanPertama->assertSee('Berita Uji 11');
        $halamanPertama->assertSee('Berita Uji 10');
        $halamanPertama->assertSee('Berita Uji 02');
        $halamanPertama->assertDontSee('Berita Uji 01');
        $halamanPertama->assertDontSee('Berita Cabang Lain');
        $halamanPertama->assertSee('Draf');
        $halamanPertama->assertSee('Terbit');
        $halamanPertama->assertSee('Contoh');
        $halamanPertama->assertSee('Navigasi halaman daftar berita');

        $halamanKedua = $this->actingAs($admin)->get(route('admin.news.index', ['page' => 2]));

        $halamanKedua->assertOk();
        $halamanKedua->assertSee('Berita Uji 01');
        $halamanKedua->assertSee('Draf');
        $halamanKedua->assertDontSee('Berita Uji 11');
        $halamanKedua->assertDontSee('Berita Cabang Lain');
    }
}
