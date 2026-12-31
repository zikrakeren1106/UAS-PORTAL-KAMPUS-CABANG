<?php

namespace Tests\Feature\Admin;

use App\Models\Announcement;
use App\Models\Branch;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Tests\Feature\Admin\Concerns\AdminContentTestHelpers;
use Tests\TestCase;

class BranchCrudTest extends TestCase
{
    use AdminContentTestHelpers, RefreshDatabase;

    public function test_cabang_pertama_yang_dibuat_otomatis_menjadi_cabang_utama(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)->post(
            route('admin.branches.store'),
            $this->validBranchPayload(['name' => 'Kampus Cabang Pertama'])
        );

        $response->assertRedirect(route('admin.branches.index'));
        $response->assertSessionHas('status', 'Profil cabang berhasil ditambahkan.');
        $response->assertSessionHasNoErrors();

        $branch = Branch::query()->sole();

        $this->assertTrue($branch->isMain());
        $this->assertSame('Kampus Cabang Pertama', $branch->name);
        $this->assertSame('kampus-cabang-pertama', $branch->slug);
        $this->assertSame([
            'Paragraf pertama sejarah kampus.',
            'Paragraf kedua sejarah kampus.',
        ], $branch->history);
        $this->assertSame('menu_book', $branch->missions[0]['icon']);
        $this->assertSame('Pendidikan Berkualitas', $branch->missions[0]['title']);
        $this->assertCount(1, $branch->leaders);
        $this->assertSame('Dr. Pimpinan Kampus', $branch->leaders[0]['name']);
        $this->assertTrue($branch->leaders[0]['featured']);
        $this->assertFalse($branch->leaders[0]['is_placeholder']);
        $this->assertNull($branch->leaders[0]['image']);
        $this->assertNull($branch->hero_image);
    }

    public function test_cabang_berikutnya_tidak_menjadi_utama_dan_nilai_is_main_dari_input_diabaikan(): void
    {
        $mainBranch = $this->makeMainBranch(['name' => 'Kampus Utama']);
        $editor = $this->makeEditor();

        $response = $this->actingAs($editor)->post(
            route('admin.branches.store'),
            $this->validBranchPayload([
                'name' => 'Kampus Pendukung',
                'slug' => 'kampus-pendukung',
                'is_main' => '1',
            ])
        );

        $response->assertRedirect(route('admin.branches.index'));
        $response->assertSessionHasNoErrors();

        $branch = Branch::query()->where('slug', 'kampus-pendukung')->sole();

        $this->assertFalse($branch->isMain());
        $this->assertNull($branch->is_main);
        $this->assertTrue($mainBranch->fresh()->isMain());
        $this->assertSame(1, Branch::query()->where('is_main', true)->count());
    }

    public function test_slug_manual_divalidasi_unik_dan_slug_kosong_dibuat_unik_otomatis(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(
            route('admin.branches.store'),
            $this->validBranchPayload(['name' => 'Kampus Sama'])
        )->assertSessionHasNoErrors();

        $pertama = Branch::query()->where('name', 'Kampus Sama')->sole();
        $this->assertSame('kampus-sama', $pertama->slug);

        $this->actingAs($admin)->post(
            route('admin.branches.store'),
            $this->validBranchPayload(['name' => 'Kampus Sama'])
        )->assertSessionHasNoErrors();

        $kedua = Branch::query()->where('slug', 'kampus-sama-2')->sole();
        $this->assertSame('Kampus Sama', $kedua->name);

        $this->actingAs($admin)
            ->post(route('admin.branches.store'), $this->validBranchPayload([
                'name' => 'Kampus Lain',
                'slug' => 'kampus-sama',
            ]))
            ->assertSessionHasErrors('slug');

        $this->assertSame(2, Branch::query()->count());

        $this->actingAs($admin)
            ->post(route('admin.branches.store'), $this->validBranchPayload([
                'name' => 'Kampus Khusus',
                'slug' => 'Kampus Khusus',
            ]))
            ->assertSessionHasNoErrors();

        $khusus = Branch::query()->where('name', 'Kampus Khusus')->sole();
        $this->assertSame('kampus-khusus', $khusus->slug);

        // Slug milik sendiri boleh dipertahankan saat update.
        $this->actingAs($admin)
            ->put(route('admin.branches.update', $khusus), $this->validBranchPayload([
                'name' => 'Kampus Khusus Baru',
                'slug' => 'kampus-khusus',
            ]))
            ->assertSessionHasNoErrors();

        $this->assertSame('kampus-khusus', $khusus->fresh()->slug);

        // Mengosongkan slug saat update menghasilkan slug unik dari nama baru.
        $this->actingAs($admin)
            ->put(route('admin.branches.update', $khusus), $this->validBranchPayload([
                'name' => 'Kampus Khusus Baru',
                'slug' => '',
            ]))
            ->assertSessionHasNoErrors();

        $this->assertSame('kampus-khusus-baru', $khusus->fresh()->slug);
    }

    public function test_validasi_profil_cabang_menolak_data_tidak_valid(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.branches.store'), [])
            ->assertSessionHasErrors([
                'name',
                'short_name',
                'portal_name',
                'address',
                'phone',
                'email',
            ]);

        $this->assertSame(0, Branch::query()->count());

        $response = $this->actingAs($admin)->post(route('admin.branches.store'), $this->validBranchPayload([
            'email' => 'bukan-email',
            'founded' => 1800,
            'hero_image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            'missions' => [
                ['icon' => 'Bukan Ikon!', 'title' => 'Misi', 'description' => 'Deskripsi misi.'],
            ],
            'leaders' => [
                ['name' => '', 'role' => 'Direktur', 'description' => 'Deskripsi pimpinan.'],
            ],
        ]));

        $response->assertSessionHasErrors([
            'email',
            'founded',
            'hero_image',
            'missions.0.icon',
            'leaders.0.name',
        ]);
        $this->assertSame(0, Branch::query()->count());
    }

    public function test_update_profil_cabang_mengganti_repeater_dan_is_main_tidak_dapat_diubah_lewat_form(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch([
            'name' => 'Kampus Lama',
            'history' => ['Sejarah lama.'],
            'missions' => [
                ['icon' => 'star', 'title' => 'Misi Lama', 'description' => 'Deskripsi lama.'],
            ],
            'leaders' => [
                ['name' => 'Pimpinan Lama', 'role' => 'Direktur', 'description' => 'Deskripsi lama.', 'image' => null, 'featured' => true, 'is_placeholder' => false],
            ],
        ]);

        $response = $this->actingAs($admin)->put(
            route('admin.branches.update', $mainBranch),
            $this->validBranchPayload([
                'name' => 'Kampus Baru',
                'slug' => 'kampus-baru',
                'is_main' => '0',
                'history' => ['Sejarah baru satu.', 'Sejarah baru dua.'],
                'missions' => [
                    ['icon' => 'science', 'title' => 'Riset', 'description' => 'Misi riset.'],
                    ['icon' => 'handshake', 'title' => 'Kerja Sama', 'description' => 'Misi kerja sama.'],
                ],
                'leaders' => [
                    ['name' => 'Pimpinan Baru', 'role' => 'Direktur', 'description' => 'Memimpin kampus baru.', 'featured' => '1', 'is_placeholder' => '0'],
                    ['name' => 'Wakil Baru', 'role' => 'Wakil Direktur', 'description' => 'Mendampingi direktur.', 'featured' => '0', 'is_placeholder' => '1'],
                ],
            ])
        );

        $response->assertRedirect(route('admin.branches.index'));
        $response->assertSessionHas('status', 'Profil cabang berhasil diperbarui.');
        $response->assertSessionHasNoErrors();

        $mainBranch->refresh();

        $this->assertSame('Kampus Baru', $mainBranch->name);
        $this->assertSame('kampus-baru', $mainBranch->slug);
        $this->assertTrue($mainBranch->isMain());
        $this->assertSame(['Sejarah baru satu.', 'Sejarah baru dua.'], $mainBranch->history);
        $this->assertCount(2, $mainBranch->missions);
        $this->assertSame('science', $mainBranch->missions[0]['icon']);
        $this->assertSame('handshake', $mainBranch->missions[1]['icon']);
        $this->assertCount(2, $mainBranch->leaders);
        $this->assertSame('Pimpinan Baru', $mainBranch->leaders[0]['name']);
        $this->assertTrue($mainBranch->leaders[0]['featured']);
        $this->assertSame('Wakil Baru', $mainBranch->leaders[1]['name']);
        $this->assertFalse($mainBranch->leaders[1]['featured']);
        $this->assertTrue($mainBranch->leaders[1]['is_placeholder']);

        // Mengirim array kosong membersihkan seluruh repeater.
        $this->actingAs($admin)->put(
            route('admin.branches.update', $mainBranch),
            $this->validBranchPayload([
                'name' => 'Kampus Baru',
                'slug' => 'kampus-baru',
                'history' => [],
                'missions' => [],
                'leaders' => [],
            ])
        )->assertSessionHasNoErrors();

        $mainBranch->refresh();

        $this->assertSame([], $mainBranch->history);
        $this->assertSame([], $mainBranch->missions);
        $this->assertSame([], $mainBranch->leaders);
        $this->assertTrue($mainBranch->isMain());
    }

    public function test_promote_menjadikan_cabang_utama_tanpa_memindahkan_konten(): void
    {
        $admin = $this->makeAdmin();
        $editor = $this->makeEditor();
        $branchA = $this->makeMainBranch([
            'name' => 'Kampus Alpha',
            'portal_name' => 'Portal Kampus Alpha',
        ]);
        $branchB = Branch::factory()->create([
            'name' => 'Kampus Beta',
            'portal_name' => 'Portal Kampus Beta',
        ]);

        $newsA = News::factory()->create([
            'branch_id' => $branchA->id,
            'author_id' => $admin->id,
            'title' => 'Berita Eksklusif Kampus Alpha',
            'is_published' => true,
        ]);

        $response = $this->actingAs($editor)->post(route('admin.branches.promote', $branchB));

        $response->assertRedirect(route('admin.branches.index'));
        $response->assertSessionHas('status', 'Cabang Kampus Beta berhasil dijadikan cabang utama.');

        $this->assertTrue($branchB->fresh()->isMain());
        $this->assertFalse($branchA->fresh()->isMain());
        $this->assertNull($branchA->fresh()->is_main);
        $this->assertSame(1, Branch::query()->where('is_main', true)->count());

        // Konten tetap melekat pada cabang asal, tidak ikut berpindah.
        $this->assertSame($branchA->id, $newsA->fresh()->branch_id);

        // Halaman publik kini mengikuti profil cabang utama baru dan tidak
        // menampilkan konten cabang lama.
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Portal Kampus Beta')
            ->assertDontSee('Berita Eksklusif Kampus Alpha');

        // Mempromosikan cabang yang sudah utama tidak mengubah apa pun.
        $this->actingAs($admin)
            ->post(route('admin.branches.promote', $branchB))
            ->assertRedirect(route('admin.branches.index'))
            ->assertSessionHas('status', 'Cabang ini sudah menjadi cabang utama.');

        $this->assertTrue($branchB->fresh()->isMain());
        $this->assertSame(1, Branch::query()->where('is_main', true)->count());
    }

    public function test_cabang_utama_tidak_dapat_dihapus(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch(['name' => 'Kampus Utama']);

        $response = $this->actingAs($admin)->delete(route('admin.branches.destroy', $mainBranch));

        $response->assertRedirect(route('admin.branches.index'));
        $response->assertSessionHas('error');
        $this->assertStringContainsString('Cabang utama tidak dapat dihapus', (string) session('error'));
        $this->assertDatabaseHas('branches', ['id' => $mainBranch->id]);
    }

    public function test_cabang_non_utama_dengan_konten_tidak_dapat_dihapus_untuk_semua_jenis_konten(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch(['name' => 'Kampus Utama']);

        $pembuatKonten = [
            'berita' => fn (Branch $branch): News => News::factory()->create([
                'branch_id' => $branch->id,
                'author_id' => $admin->id,
            ]),
            'pengumuman' => fn (Branch $branch): Announcement => Announcement::factory()->create([
                'branch_id' => $branch->id,
                'author_id' => $admin->id,
            ]),
            'galeri' => fn (Branch $branch): GalleryItem => GalleryItem::factory()->create([
                'branch_id' => $branch->id,
                'author_id' => $admin->id,
            ]),
            'program studi' => fn (Branch $branch): StudyProgram => StudyProgram::factory()->create([
                'branch_id' => $branch->id,
                'author_id' => $admin->id,
            ]),
            'fasilitas' => fn (Branch $branch): Facility => Facility::factory()->create([
                'branch_id' => $branch->id,
                'author_id' => $admin->id,
            ]),
        ];

        foreach ($pembuatKonten as $label => $factory) {
            $branch = Branch::factory()->create(['name' => 'Cabang '.$label]);
            $konten = $factory($branch);

            $response = $this->actingAs($admin)->delete(route('admin.branches.destroy', $branch));

            $response->assertRedirect(route('admin.branches.index'));
            $response->assertSessionHas('error');
            $this->assertStringContainsString('konten', (string) session('error'), "Pesan penghapusan cabang dengan {$label} harus menyebut konten.");
            $this->assertDatabaseHas('branches', ['id' => $branch->id]);
            $this->assertDatabaseHas($konten->getTable(), ['id' => $konten->id]);
        }

        $this->assertTrue($mainBranch->fresh()->isMain());
        $this->assertSame(1, Branch::query()->where('is_main', true)->count());
    }

    public function test_penghapusan_langsung_model_cabang_dengan_konten_ditolak_agar_tidak_terjadi_cascade(): void
    {
        $admin = $this->makeAdmin();
        $branch = Branch::factory()->create(['name' => 'Cabang Dengan Konten']);
        $news = News::factory()->create([
            'branch_id' => $branch->id,
            'author_id' => $admin->id,
        ]);

        try {
            $branch->delete();
            $this->fail('Penghapusan cabang yang masih memiliki konten seharusnya ditolak.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('branch', $exception->errors());
            $this->assertStringContainsString('konten', $exception->errors()['branch'][0]);
        }

        $this->assertDatabaseHas('branches', ['id' => $branch->id]);
        $this->assertDatabaseHas('news', ['id' => $news->id, 'branch_id' => $branch->id]);
    }

    public function test_cabang_non_utama_tanpa_konten_dapat_dihapus(): void
    {
        $this->makeMainBranch(['name' => 'Kampus Utama']);
        $editor = $this->makeEditor();
        $branch = Branch::factory()->create(['name' => 'Cabang Kosong']);

        $response = $this->actingAs($editor)->delete(route('admin.branches.destroy', $branch));

        $response->assertRedirect(route('admin.branches.index'));
        $response->assertSessionHas('status', 'Cabang berhasil dihapus.');
        $this->assertDatabaseMissing('branches', ['id' => $branch->id]);
    }

    public function test_daftar_cabang_dipaginasi_sepuluh_per_halaman_dengan_cabang_utama_di_awal(): void
    {
        $admin = $this->makeAdmin();
        $this->makeMainBranch(['name' => 'ZZ Kampus Utama']);

        foreach (range(1, 10) as $nomor) {
            Branch::factory()->create(['name' => sprintf('Cabang Uji %02d', $nomor)]);
        }

        $halamanPertama = $this->actingAs($admin)->get(route('admin.branches.index'));

        $halamanPertama->assertOk();
        $halamanPertama->assertSee('ZZ Kampus Utama');
        $halamanPertama->assertSee('Cabang Uji 01');
        $halamanPertama->assertDontSee('Cabang Uji 10');
        $halamanPertama->assertSee('Navigasi halaman daftar cabang');

        $halamanKedua = $this->actingAs($admin)->get(route('admin.branches.index', ['page' => 2]));

        $halamanKedua->assertOk();
        $halamanKedua->assertSee('Cabang Uji 10');
        $halamanKedua->assertDontSee('ZZ Kampus Utama');
    }

    public function test_halaman_index_menampilkan_penanda_cabang_utama_dan_pesan_konten_terkait(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch(['name' => 'Kampus Induk Utama']);
        $branchDenganKonten = Branch::factory()->create(['name' => 'Cabang Ada Konten']);
        News::factory()->create([
            'branch_id' => $branchDenganKonten->id,
            'author_id' => $admin->id,
        ]);
        Branch::factory()->create(['name' => 'Cabang Siap Hapus']);

        $response = $this->actingAs($admin)->get(route('admin.branches.index'));

        $response->assertOk();
        $response->assertSee('Kampus Induk Utama');
        $response->assertSee('Cabang Utama');
        $response->assertSee('Cabang Ada Konten');
        $response->assertSee('Tidak dapat dihapus: masih memiliki 1 data konten terkait.');
        $response->assertSee('Cabang Siap Hapus');
        $response->assertSee('Jadikan Utama');
        $response->assertDontSee('action="'.route('admin.branches.destroy', $mainBranch).'"', false);
    }
}
