<?php

namespace Tests\Feature\Admin;

use App\Models\Announcement;
use App\Models\Branch;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Admin\Concerns\AdminContentTestHelpers;
use Tests\TestCase;

class AdminContentPublicIntegrationTest extends TestCase
{
    use AdminContentTestHelpers, RefreshDatabase;

    public function test_berita_dan_pengumuman_buatan_admin_tampil_di_publik_dengan_url_uploads(): void
    {
        Storage::fake('uploads');
        $editor = $this->makeEditor();
        $mainBranch = $this->makeMainBranch([
            'name' => 'Kampus Publik Utama',
            'portal_name' => 'Portal Publik Utama',
        ]);
        $otherBranch = Branch::factory()->create(['name' => 'Kampus Publik Lain']);

        $this->actingAs($editor)
            ->post(route('admin.news.store'), $this->validNewsPayload([
                'title' => 'Berita Publik Admin',
                'published_at' => '2026-12-24',
                'is_published' => '1',
            ]))
            ->assertSessionHasNoErrors();

        $this->actingAs($editor)
            ->post(route('admin.news.store'), $this->validNewsPayload([
                'title' => 'Berita Draf Admin',
                'published_at' => '2026-12-24',
                'is_published' => '0',
            ]))
            ->assertSessionHasNoErrors();

        $this->actingAs($editor)
            ->post(route('admin.announcements.store'), $this->validAnnouncementPayload([
                'title' => 'Pengumuman Publik Admin',
                'published_at' => '2026-12-24',
                'is_published' => '1',
            ]))
            ->assertSessionHasNoErrors();

        $this->actingAs($editor)
            ->post(route('admin.announcements.store'), $this->validAnnouncementPayload([
                'title' => 'Pengumuman Draf Admin',
                'published_at' => '2026-12-24',
                'is_published' => '0',
            ]))
            ->assertSessionHasNoErrors();

        $beritaPublik = News::query()->where('title', 'Berita Publik Admin')->sole();
        $beritaDraf = News::query()->where('title', 'Berita Draf Admin')->sole();

        News::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $editor->id,
            'title' => 'Berita Bawaan Seeder',
            'image' => 'images/berita_seminar.jpg',
            'image_alt' => 'Alt gambar bawaan seeder',
            'published_at' => '2026-12-01',
            'is_published' => true,
        ]);
        News::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $editor->id,
            'title' => 'Berita Cabang Lain',
            'published_at' => '2026-12-02',
            'is_published' => true,
        ]);
        Announcement::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $editor->id,
            'title' => 'Pengumuman Cabang Lain',
            'published_at' => '2026-12-02',
            'is_published' => true,
        ]);

        $this->assertStoredUploadExists($beritaPublik->image);

        $daftarBerita = $this->get(route('berita.index'));

        $daftarBerita->assertOk();
        $daftarBerita->assertSee('Berita Publik Admin');
        $daftarBerita->assertSee(asset($beritaPublik->image), false);
        $daftarBerita->assertSee('Peserta seminar di aula kampus');
        $daftarBerita->assertSee('Berita Bawaan Seeder');
        $daftarBerita->assertSee(asset('images/berita_seminar.jpg'), false);
        $daftarBerita->assertSee('Pengumuman Publik Admin');
        $daftarBerita->assertDontSee('Berita Draf Admin');
        $daftarBerita->assertDontSee('Pengumuman Draf Admin');
        $daftarBerita->assertDontSee('Berita Cabang Lain');
        $daftarBerita->assertDontSee('Pengumuman Cabang Lain');
        $daftarBerita->assertDontSee(asset($beritaDraf->image), false);

        $detailBerita = $this->get(route('berita.show', $beritaPublik->slug));

        $detailBerita->assertOk();
        $detailBerita->assertSee('Berita Publik Admin');
        $detailBerita->assertSee('Paragraf pertama berita seminar.');
        $detailBerita->assertSee('Paragraf kedua berita seminar.');
        $detailBerita->assertSee(asset($beritaPublik->image), false);

        $this->get(route('berita.show', $beritaDraf->slug))->assertNotFound();
        $this->get(route('berita.show', 'berita-cabang-lain'))->assertNotFound();

        $beranda = $this->get(route('beranda'));

        $beranda->assertOk();
        $beranda->assertSee('Portal Publik Utama');
        $beranda->assertSee('Berita Publik Admin');
        $beranda->assertSee(asset($beritaPublik->image), false);
        $beranda->assertSee('Pengumuman Publik Admin');
        $beranda->assertDontSee('Berita Draf Admin');
        $beranda->assertDontSee('Pengumuman Draf Admin');
        $beranda->assertDontSee('Berita Cabang Lain');
        $beranda->assertDontSee('Pengumuman Cabang Lain');
    }

    public function test_galeri_dan_fasilitas_buatan_admin_tampil_di_publik_dengan_url_uploads(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch(['name' => 'Kampus Publik Utama']);
        $otherBranch = Branch::factory()->create(['name' => 'Kampus Publik Lain']);

        $this->actingAs($admin)
            ->post(route('admin.gallery.store'), $this->validGalleryPayload([
                'title' => 'Galeri Publik Admin',
                'event_date' => '2026-12-20',
                'is_published' => '1',
            ]))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post(route('admin.gallery.store'), $this->validGalleryPayload([
                'title' => 'Galeri Draf Admin',
                'event_date' => '2026-12-20',
                'is_published' => '0',
            ]))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), $this->validFacilityPayload([
                'name' => 'Fasilitas Publik Admin',
                'image_alt' => 'Alt fasilitas admin',
                'sort_order' => 1,
                'is_published' => '1',
                'image' => $this->fakeImage('fasilitas-admin.png'),
            ]))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), $this->validFacilityPayload([
                'name' => 'Fasilitas Draf Admin',
                'sort_order' => 2,
                'is_published' => '0',
            ]))
            ->assertSessionHasNoErrors();

        $galeriPublik = GalleryItem::query()->where('title', 'Galeri Publik Admin')->sole();
        $galeriDraf = GalleryItem::query()->where('title', 'Galeri Draf Admin')->sole();
        $fasilitasPublik = Facility::query()->where('name', 'Fasilitas Publik Admin')->sole();

        GalleryItem::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'title' => 'Galeri Bawaan Seeder',
            'image' => 'images/galeri_wisuda.jpg',
            'event_date' => '2026-12-10',
            'is_published' => true,
        ]);
        GalleryItem::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $admin->id,
            'title' => 'Galeri Cabang Lain',
            'event_date' => '2026-12-11',
            'is_published' => true,
        ]);
        Facility::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'name' => 'Fasilitas Bawaan Seeder',
            'image' => 'images/fasilitas_lab.jpg',
            'image_alt' => 'Alt fasilitas bawaan seeder',
            'sort_order' => 5,
            'is_published' => true,
        ]);
        Facility::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $admin->id,
            'name' => 'Fasilitas Cabang Lain',
            'sort_order' => 6,
            'is_published' => true,
        ]);

        $this->assertStoredUploadExists($galeriPublik->image);
        $this->assertStoredUploadExists($fasilitasPublik->image);

        $halamanGaleri = $this->get(route('galeri'));

        $halamanGaleri->assertOk();
        $halamanGaleri->assertSee('Galeri Publik Admin');
        $halamanGaleri->assertSee(asset($galeriPublik->image), false);
        $halamanGaleri->assertSee('Mahasiswa merakit robot di laboratorium');
        $halamanGaleri->assertSee('Galeri Bawaan Seeder');
        $halamanGaleri->assertSee(asset('images/galeri_wisuda.jpg'), false);
        $halamanGaleri->assertDontSee('Galeri Draf Admin');
        $halamanGaleri->assertDontSee('Galeri Cabang Lain');
        $halamanGaleri->assertDontSee(asset($galeriDraf->image), false);

        $halamanFasilitas = $this->get(route('fasilitas'));

        $halamanFasilitas->assertOk();
        $halamanFasilitas->assertSee('Fasilitas Publik Admin');
        $halamanFasilitas->assertSee(asset($fasilitasPublik->image), false);
        $halamanFasilitas->assertSee('Alt fasilitas admin');
        $halamanFasilitas->assertSee('Laboratorium komputer dengan perangkat terkini.');
        $halamanFasilitas->assertSee('Fasilitas Bawaan Seeder');
        $halamanFasilitas->assertSee(asset('images/fasilitas_lab.jpg'), false);
        $halamanFasilitas->assertDontSee('Fasilitas Draf Admin');
        $halamanFasilitas->assertDontSee('Fasilitas Cabang Lain');

        $beranda = $this->get(route('beranda'));

        $beranda->assertOk();
        $beranda->assertSee('Galeri Publik Admin');
        $beranda->assertSee('Fasilitas Publik Admin');
        $beranda->assertDontSee('Galeri Draf Admin');
        $beranda->assertDontSee('Galeri Cabang Lain');
        $beranda->assertDontSee('Fasilitas Draf Admin');
        $beranda->assertDontSee('Fasilitas Cabang Lain');
    }

    public function test_program_studi_buatan_admin_tampil_di_publik_dan_hilang_saat_tidak_diterbitkan(): void
    {
        $editor = $this->makeEditor();
        $mainBranch = $this->makeMainBranch(['name' => 'Kampus Publik Utama']);
        $otherBranch = Branch::factory()->create(['name' => 'Kampus Publik Lain']);

        $this->actingAs($editor)
            ->post(route('admin.programs.store'), $this->validProgramPayload([
                'name' => 'Prodi Publik Admin',
                'degree' => 'D4',
                'accreditation' => 'Baik Sekali',
                'description' => 'Deskripsi prodi publik yang dibuat admin.',
                'sort_order' => 1,
                'is_published' => '1',
            ]))
            ->assertSessionHasNoErrors();

        $this->actingAs($editor)
            ->post(route('admin.programs.store'), $this->validProgramPayload([
                'name' => 'Prodi Draf Admin',
                'sort_order' => 2,
                'is_published' => '0',
            ]))
            ->assertSessionHasNoErrors();

        $prodiPublik = StudyProgram::query()->where('name', 'Prodi Publik Admin')->sole();

        StudyProgram::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $editor->id,
            'name' => 'Prodi Cabang Lain',
            'sort_order' => 0,
            'is_published' => true,
        ]);

        $halamanProdi = $this->get(route('program-studi'));

        $halamanProdi->assertOk();
        $halamanProdi->assertSee('Prodi Publik Admin');
        $halamanProdi->assertSee('D4');
        $halamanProdi->assertSee('Baik Sekali');
        $halamanProdi->assertSee('Deskripsi prodi publik yang dibuat admin.');
        $halamanProdi->assertDontSee('Prodi Draf Admin');
        $halamanProdi->assertDontSee('Prodi Cabang Lain');

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Prodi Publik Admin')
            ->assertDontSee('Prodi Draf Admin')
            ->assertDontSee('Prodi Cabang Lain');

        $this->actingAs($editor)
            ->put(route('admin.programs.update', $prodiPublik), $this->validProgramPayload([
                'name' => 'Prodi Publik Admin',
                'slug' => $prodiPublik->slug,
                'degree' => 'D4',
                'accreditation' => 'Baik Sekali',
                'description' => 'Deskripsi prodi publik yang dibuat admin.',
                'sort_order' => 1,
                'is_published' => '0',
            ]))
            ->assertSessionHasNoErrors();

        $this->get(route('program-studi'))
            ->assertOk()
            ->assertDontSee('Prodi Publik Admin');
    }

    public function test_hero_dan_foto_pimpinan_hasil_admin_tampil_di_publik_lewat_url_uploads(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch([
            'name' => 'Kampus Lama',
            'portal_name' => 'Portal Lama',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.branches.update', $mainBranch), $this->validBranchPayload([
            'name' => 'Kampus Hero Baru',
            'slug' => $mainBranch->slug,
            'portal_name' => 'Portal Hero Baru',
            'hero_image' => $this->fakeImage('hero-publik.png'),
            'leaders' => [
                [
                    'name' => 'Pimpinan Hero Admin',
                    'role' => 'Direktur Kampus Cabang',
                    'description' => 'Memimpin kampus dengan kolaborasi.',
                    'featured' => '1',
                    'is_placeholder' => '0',
                    'image' => $this->fakeImage('pimpinan-publik.png'),
                ],
            ],
        ]));

        $response->assertRedirect(route('admin.branches.index'));
        $response->assertSessionHasNoErrors();

        $mainBranch->refresh();
        $heroPath = $mainBranch->hero_image;
        $leaderPath = $mainBranch->leaders[0]['image'];

        $this->assertStringStartsWith('uploads/branches/hero/', $heroPath);
        $this->assertStringStartsWith('uploads/branches/leaders/', $leaderPath);
        $this->assertStoredUploadExists($heroPath);
        $this->assertStoredUploadExists($leaderPath);

        $beranda = $this->get(route('beranda'));

        $beranda->assertOk();
        $beranda->assertSee('Portal Hero Baru');
        $beranda->assertSee(asset($heroPath), false);
        $beranda->assertSee(asset($leaderPath), false);
        $beranda->assertSee('Pimpinan Hero Admin');
        $beranda->assertDontSee(asset('images/hero_kampus.jpg'), false);
        $beranda->assertDontSee(asset('images/sambutan_direktur.jpg'), false);

        $profil = $this->get(route('profil'));

        $profil->assertOk();
        $profil->assertSee('Kampus Hero Baru');
        $profil->assertSee('Pimpinan Hero Admin');
        $profil->assertSee(asset($leaderPath), false);

        // Menghapus gambar lewat admin mengembalikan fallback gambar bawaan
        // pada tampilan publik tanpa menyentuh file di public/images.
        $this->actingAs($admin)->put(route('admin.branches.update', $mainBranch), $this->validBranchPayload([
            'name' => 'Kampus Hero Baru',
            'slug' => $mainBranch->slug,
            'portal_name' => 'Portal Hero Baru',
            'remove_hero_image' => '1',
            'leaders' => [
                [
                    'name' => 'Pimpinan Hero Admin',
                    'role' => 'Direktur Kampus Cabang',
                    'description' => 'Memimpin kampus dengan kolaborasi.',
                    'featured' => '1',
                    'is_placeholder' => '0',
                    'existing_image' => $leaderPath,
                    'remove_image' => '1',
                ],
            ],
        ]))->assertSessionHasNoErrors();

        $mainBranch->refresh();

        $this->assertNull($mainBranch->hero_image);
        $this->assertNull($mainBranch->leaders[0]['image']);
        $this->assertStoredUploadMissing($heroPath);
        $this->assertStoredUploadMissing($leaderPath);

        $berandaSetelahHapus = $this->get(route('beranda'));

        $berandaSetelahHapus->assertOk();
        $berandaSetelahHapus->assertSee(asset('images/hero_kampus.jpg'), false);
        $berandaSetelahHapus->assertSee(asset('images/sambutan_direktur.jpg'), false);
        $berandaSetelahHapus->assertDontSee(asset($heroPath), false);
        $berandaSetelahHapus->assertDontSee(asset($leaderPath), false);
    }

    public function test_konten_publik_hanya_mengikuti_cabang_utama_dan_berganti_setelah_promote(): void
    {
        $admin = $this->makeAdmin();
        $branchA = $this->makeMainBranch([
            'name' => 'Kampus Alpha',
            'portal_name' => 'Portal Alpha',
        ]);
        $branchB = Branch::factory()->create([
            'name' => 'Kampus Beta',
            'portal_name' => 'Portal Beta',
        ]);

        foreach ([['A', $branchA], ['B', $branchB]] as [$suffix, $branch]) {
            News::factory()->create([
                'branch_id' => $branch->id,
                'author_id' => $admin->id,
                'title' => 'Berita Cabang '.$suffix,
                'published_at' => '2026-12-20',
                'is_published' => true,
            ]);
            Announcement::factory()->create([
                'branch_id' => $branch->id,
                'author_id' => $admin->id,
                'title' => 'Pengumuman Cabang '.$suffix,
                'published_at' => '2026-12-20',
                'is_published' => true,
            ]);
            GalleryItem::factory()->create([
                'branch_id' => $branch->id,
                'author_id' => $admin->id,
                'title' => 'Galeri Cabang '.$suffix,
                'event_date' => '2026-12-20',
                'is_published' => true,
            ]);
            StudyProgram::factory()->create([
                'branch_id' => $branch->id,
                'author_id' => $admin->id,
                'name' => 'Prodi Cabang '.$suffix,
                'sort_order' => 1,
                'is_published' => true,
            ]);
            Facility::factory()->create([
                'branch_id' => $branch->id,
                'author_id' => $admin->id,
                'name' => 'Fasilitas Cabang '.$suffix,
                'sort_order' => 1,
                'is_published' => true,
            ]);
        }

        // Sebelum promote: hanya konten cabang Alpha yang tampil.
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Portal Alpha')
            ->assertSee('Berita Cabang A')
            ->assertSee('Prodi Cabang A')
            ->assertDontSee('Portal Beta')
            ->assertDontSee('Berita Cabang B')
            ->assertDontSee('Prodi Cabang B');

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee('Berita Cabang A')
            ->assertSee('Pengumuman Cabang A')
            ->assertDontSee('Berita Cabang B')
            ->assertDontSee('Pengumuman Cabang B');

        $this->get(route('galeri'))
            ->assertOk()
            ->assertSee('Galeri Cabang A')
            ->assertDontSee('Galeri Cabang B');

        $this->get(route('program-studi'))
            ->assertOk()
            ->assertSee('Prodi Cabang A')
            ->assertDontSee('Prodi Cabang B');

        $this->get(route('fasilitas'))
            ->assertOk()
            ->assertSee('Fasilitas Cabang A')
            ->assertDontSee('Fasilitas Cabang B');

        // Promote Beta: tampilan publik berpindah ke konten cabang Beta.
        $this->actingAs($admin)
            ->post(route('admin.branches.promote', $branchB))
            ->assertRedirect(route('admin.branches.index'));

        $this->assertTrue($branchB->fresh()->isMain());
        $this->assertFalse($branchA->fresh()->isMain());

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Portal Beta')
            ->assertSee('Berita Cabang B')
            ->assertSee('Prodi Cabang B')
            ->assertDontSee('Portal Alpha')
            ->assertDontSee('Berita Cabang A')
            ->assertDontSee('Prodi Cabang A');

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee('Berita Cabang B')
            ->assertSee('Pengumuman Cabang B')
            ->assertDontSee('Berita Cabang A')
            ->assertDontSee('Pengumuman Cabang A');

        $this->get(route('galeri'))
            ->assertOk()
            ->assertSee('Galeri Cabang B')
            ->assertDontSee('Galeri Cabang A');

        $this->get(route('program-studi'))
            ->assertOk()
            ->assertSee('Prodi Cabang B')
            ->assertDontSee('Prodi Cabang A');

        $this->get(route('fasilitas'))
            ->assertOk()
            ->assertSee('Fasilitas Cabang B')
            ->assertDontSee('Fasilitas Cabang A');
    }

    public function test_berita_yang_dihapus_admin_hilang_dari_publik_dan_file_uploads_terhapus(): void
    {
        Storage::fake('uploads');
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch(['name' => 'Kampus Publik Utama']);

        $this->actingAs($admin)
            ->post(route('admin.news.store'), $this->validNewsPayload([
                'title' => 'Berita Akan Dihapus Admin',
                'published_at' => '2026-12-24',
                'is_published' => '1',
            ]))
            ->assertSessionHasNoErrors();

        $news = News::query()->sole();
        $imagePath = $news->image;

        $this->assertStoredUploadExists($imagePath);

        $this->get(route('berita.show', $news->slug))
            ->assertOk()
            ->assertSee('Berita Akan Dihapus Admin')
            ->assertSee(asset($imagePath), false);

        $this->actingAs($admin)
            ->delete(route('admin.news.destroy', $news))
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('status', 'Berita berhasil dihapus.');

        $this->assertDatabaseMissing('news', ['id' => $news->id]);
        $this->assertStoredUploadMissing($imagePath);

        $this->get(route('berita.show', $news->slug))->assertNotFound();
        $this->get(route('berita.index'))
            ->assertOk()
            ->assertDontSee('Berita Akan Dihapus Admin')
            ->assertDontSee(asset($imagePath), false);
    }
}
