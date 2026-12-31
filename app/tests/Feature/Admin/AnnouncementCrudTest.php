<?php

namespace Tests\Feature\Admin;

use App\Models\Announcement;
use App\Models\Branch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Admin\Concerns\AdminContentTestHelpers;
use Tests\TestCase;

class AnnouncementCrudTest extends TestCase
{
    use AdminContentTestHelpers, RefreshDatabase;

    public function test_editor_dapat_membuat_pengumuman_dengan_flag_dan_slug_otomatis(): void
    {
        $editor = $this->makeEditor();
        $mainBranch = $this->makeMainBranch();
        $otherBranch = Branch::factory()->create();

        $response = $this->actingAs($editor)->post(route('admin.announcements.store'), $this->validAnnouncementPayload([
            'title' => 'Pembukaan Pendaftaran Beasiswa Semester Genap 2026',
            'branch_id' => $otherBranch->id,
            'author_id' => $otherBranch->id + 999,
            'is_published' => '0',
            'is_placeholder' => '1',
        ]));

        $response->assertRedirect(route('admin.announcements.index'));
        $response->assertSessionHas('status', 'Pengumuman berhasil ditambahkan.');
        $response->assertSessionHasNoErrors();

        $announcement = Announcement::query()->sole();

        $this->assertSame($mainBranch->id, $announcement->branch_id);
        $this->assertSame($editor->id, $announcement->author_id);
        $this->assertSame('pembukaan-pendaftaran-beasiswa-semester-genap-2026', $announcement->slug);
        $this->assertSame('Beasiswa', $announcement->category);
        $this->assertSame([
            'Paragraf pertama pengumuman beasiswa.',
            'Paragraf kedua pengumuman beasiswa.',
        ], $announcement->body);
        $this->assertSame('2026-12-21', $announcement->published_at->toDateString());
        $this->assertFalse($announcement->is_published);
        $this->assertTrue($announcement->is_placeholder);
    }

    public function test_pengumuman_tanpa_flag_status_menggunakan_default_terbit_dan_bukan_contoh(): void
    {
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        $payload = $this->validAnnouncementPayload();
        unset($payload['is_published'], $payload['is_placeholder']);

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), $payload)
            ->assertSessionHasNoErrors();

        $announcement = Announcement::query()->sole();
        $this->assertTrue($announcement->is_published);
        $this->assertFalse($announcement->is_placeholder);
    }

    public function test_validasi_pengumuman_menolak_data_tidak_valid(): void
    {
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), [])
            ->assertSessionHasErrors([
                'title',
                'category',
                'excerpt',
                'body',
                'published_at',
            ]);

        $this->assertSame(0, Announcement::query()->count());

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), $this->validAnnouncementPayload([
                'category' => 'Kategori Tidak Terdaftar',
                'published_at' => 'bukan-tanggal',
                'body' => ['', '   '],
            ]))
            ->assertSessionHasErrors(['category', 'published_at', 'body']);

        $this->assertSame(0, Announcement::query()->count());
    }

    public function test_slug_pengumuman_manual_divalidasi_unik_dan_slug_kosong_dibuat_unik_otomatis(): void
    {
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        $this->actingAs($admin)->post(route('admin.announcements.store'), $this->validAnnouncementPayload([
            'title' => 'Jadwal Ujian Akhir',
            'slug' => 'Jadwal Ujian Akhir',
        ]))->assertSessionHasNoErrors();

        $pertama = Announcement::query()->sole();
        $this->assertSame('jadwal-ujian-akhir', $pertama->slug);

        $this->actingAs($admin)->post(route('admin.announcements.store'), $this->validAnnouncementPayload([
            'title' => 'Jadwal Ujian Akhir',
            'slug' => '',
        ]))->assertSessionHasNoErrors();

        $kedua = Announcement::query()->where('slug', 'jadwal-ujian-akhir-2')->sole();
        $this->assertSame('Jadwal Ujian Akhir', $kedua->title);

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), $this->validAnnouncementPayload([
                'title' => 'Pengumuman Lain',
                'slug' => 'jadwal-ujian-akhir',
            ]))
            ->assertSessionHasErrors('slug');

        $this->assertSame(2, Announcement::query()->count());

        $this->actingAs($admin)
            ->put(route('admin.announcements.update', $pertama), $this->validAnnouncementPayload([
                'title' => 'Jadwal Ujian Akhir Diperbarui',
                'slug' => 'jadwal-ujian-akhir',
            ]))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->put(route('admin.announcements.update', $pertama), $this->validAnnouncementPayload([
                'title' => 'Jadwal Ujian Akhir Diperbarui',
                'slug' => 'jadwal-ujian-akhir-2',
            ]))
            ->assertSessionHasErrors('slug');

        $this->assertSame('jadwal-ujian-akhir', $pertama->fresh()->slug);
    }

    public function test_update_dan_hapus_pengumuman(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();

        $announcement = Announcement::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'title' => 'Judul Pengumuman Awal',
            'slug' => 'pengumuman-awal',
            'category' => 'Akademik',
            'is_published' => true,
            'is_placeholder' => false,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.announcements.update', $announcement), $this->validAnnouncementPayload([
            'title' => 'Judul Pengumuman Baru',
            'slug' => 'pengumuman-awal',
            'category' => 'Kampus',
            'excerpt' => 'Ringkasan pengumuman baru.',
            'body' => ['Isi pengumuman baru.'],
            'published_at' => '2026-12-23',
            'is_published' => '0',
            'is_placeholder' => '1',
        ]));

        $response->assertRedirect(route('admin.announcements.index'));
        $response->assertSessionHas('status', 'Pengumuman berhasil diperbarui.');
        $response->assertSessionHasNoErrors();

        $announcement->refresh();

        $this->assertSame('Judul Pengumuman Baru', $announcement->title);
        $this->assertSame('pengumuman-awal', $announcement->slug);
        $this->assertSame('Kampus', $announcement->category);
        $this->assertSame('Ringkasan pengumuman baru.', $announcement->excerpt);
        $this->assertSame(['Isi pengumuman baru.'], $announcement->body);
        $this->assertSame('2026-12-23', $announcement->published_at->toDateString());
        $this->assertFalse($announcement->is_published);
        $this->assertTrue($announcement->is_placeholder);

        $this->actingAs($admin)
            ->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'))
            ->assertSessionHas('status', 'Pengumuman berhasil dihapus.');

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_hanya_pengumuman_cabang_utama_yang_tampil_dan_pengumuman_cabang_lain_404(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch(['name' => 'Kampus Utama']);
        $otherBranch = Branch::factory()->create(['name' => 'Kampus Lain']);

        $pengumumanUtama = Announcement::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'title' => 'Pengumuman Cabang Utama',
        ]);
        $pengumumanLain = Announcement::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $admin->id,
            'title' => 'Pengumuman Cabang Lain',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.announcements.index'))
            ->assertOk()
            ->assertSee('Pengumuman Cabang Utama')
            ->assertSee('Cabang utama aktif:')
            ->assertSee('Kampus Utama')
            ->assertDontSee('Pengumuman Cabang Lain');

        $this->actingAs($admin)
            ->get(route('admin.announcements.edit', $pengumumanUtama))
            ->assertOk()
            ->assertSee('Pengumuman Cabang Utama');

        $this->actingAs($admin)->get(route('admin.announcements.edit', $pengumumanLain))->assertNotFound();
        $this->actingAs($admin)->put(route('admin.announcements.update', $pengumumanLain), $this->validAnnouncementPayload())->assertNotFound();
        $this->actingAs($admin)->delete(route('admin.announcements.destroy', $pengumumanLain))->assertNotFound();

        $this->assertDatabaseHas('announcements', ['id' => $pengumumanLain->id, 'title' => 'Pengumuman Cabang Lain']);
    }

    public function test_daftar_pengumuman_dipaginasi_sepuluh_per_halaman_dan_menampilkan_penanda_status(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();
        $otherBranch = Branch::factory()->create();

        foreach (range(1, 11) as $nomor) {
            Announcement::factory()->create([
                'branch_id' => $mainBranch->id,
                'author_id' => $admin->id,
                'title' => sprintf('Pengumuman Uji %02d', $nomor),
                'published_at' => sprintf('2026-02-%02d', $nomor),
                'is_published' => $nomor === 11 ? false : true,
                'is_placeholder' => $nomor === 10,
            ]);
        }

        Announcement::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $admin->id,
            'title' => 'Pengumuman Cabang Lain',
        ]);

        $halamanPertama = $this->actingAs($admin)->get(route('admin.announcements.index'));

        $halamanPertama->assertOk();
        $halamanPertama->assertSee('Pengumuman Uji 11');
        $halamanPertama->assertSee('Pengumuman Uji 10');
        $halamanPertama->assertSee('Pengumuman Uji 02');
        $halamanPertama->assertDontSee('Pengumuman Uji 01');
        $halamanPertama->assertDontSee('Pengumuman Cabang Lain');
        $halamanPertama->assertSee('Draf');
        $halamanPertama->assertSee('Terbit');
        $halamanPertama->assertSee('Contoh');
        $halamanPertama->assertSee('Navigasi halaman daftar pengumuman');

        $halamanKedua = $this->actingAs($admin)->get(route('admin.announcements.index', ['page' => 2]));

        $halamanKedua->assertOk();
        $halamanKedua->assertSee('Pengumuman Uji 01');
        $halamanKedua->assertDontSee('Pengumuman Uji 11');
        $halamanKedua->assertDontSee('Pengumuman Cabang Lain');
    }
}
