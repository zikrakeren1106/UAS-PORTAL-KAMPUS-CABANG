<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Branch;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_profil_dan_sambutan_beranda_menggunakan_cabang_utama_dari_database(): void
    {
        Branch::factory()->create([
            'name' => 'Kampus Cabang Bukan Utama',
            'portal_name' => 'Portal Bukan Utama',
            'address' => 'Jl. Bukan Utama No. 99',
            'summary' => 'Ringkasan cabang bukan utama.',
        ]);

        Branch::factory()->main()->create([
            'name' => 'Kampus Cabang Utama Uji',
            'short_name' => 'Kampus Utama Uji',
            'portal_name' => 'Portal Utama Uji',
            'tagline' => 'Tagline Utama Uji',
            'address' => 'Jl. Utama Uji No. 33, Kota Uji 50241',
            'address_short' => 'Jl. Utama Uji No. 33',
            'phone' => '(024) 777-8899',
            'email' => 'utama.uji@kampuscabang.ac.id',
            'hours' => 'Senin–Jumat 09.00–17.00 WIB',
            'founded' => 2010,
            'accreditation' => 'Unggul Uji (BAN-PT)',
            'summary' => 'Ringkasan utama dari database.',
            'history' => [
                'Sejarah utama paragraf pertama dari database.',
                'Sejarah utama paragraf kedua dari database.',
            ],
            'vision_label' => 'Visi Utama Uji 2045',
            'vision' => 'Visi utama kampus dari database.',
            'vision_note' => 'Catatan visi utama dari database.',
            'missions' => [
                [
                    'icon' => 'science',
                    'title' => 'Misi Utama Uji',
                    'description' => 'Deskripsi misi utama dari database.',
                ],
            ],
            'leaders' => [
                [
                    'name' => 'Pimpinan Utama Uji, M.Kom.',
                    'role' => 'Direktur Kampus Cabang',
                    'description' => 'Deskripsi pimpinan utama dari database.',
                    'image' => null,
                    'featured' => true,
                    'is_placeholder' => false,
                ],
                [
                    'name' => 'Wakil Utama Uji, M.T.',
                    'role' => 'Wakil Direktur I · Akademik',
                    'description' => 'Deskripsi wakil pimpinan utama dari database.',
                    'image' => null,
                    'featured' => false,
                    'is_placeholder' => false,
                ],
            ],
        ]);

        $profil = $this->get('/profil');

        $profil->assertOk();
        $profil->assertSee('Portal Utama Uji');
        $profil->assertSee('Kampus Cabang Utama Uji');
        $profil->assertSee('Unggul Uji (BAN-PT)');
        $profil->assertSee('2010');
        $profil->assertSee('Jl. Utama Uji No. 33, Kota Uji 50241');
        $profil->assertSee('(024) 777-8899');
        $profil->assertSee('utama.uji@kampuscabang.ac.id');
        $profil->assertSee('Senin–Jumat 09.00–17.00 WIB');
        $profil->assertSee('Sejarah utama paragraf pertama dari database.');
        $profil->assertSee('Sejarah utama paragraf kedua dari database.');
        $profil->assertSee('Visi Utama Uji 2045');
        $profil->assertSee('Visi utama kampus dari database.');
        $profil->assertSee('Catatan visi utama dari database.');
        $profil->assertSee('Misi Utama Uji');
        $profil->assertSee('Deskripsi misi utama dari database.');
        $profil->assertSee('Pimpinan Utama Uji, M.Kom.');
        $profil->assertSee('Wakil Utama Uji, M.T.');
        $profil->assertDontSee('Kampus Cabang Bukan Utama');
        $profil->assertDontSee('Jl. Bukan Utama No. 99');

        $beranda = $this->get('/');

        $beranda->assertOk();
        $beranda->assertSee('Pimpinan Utama Uji, M.Kom.');
        $beranda->assertSee('Ringkasan utama dari database.');
        $beranda->assertDontSee('Ringkasan cabang bukan utama.');
    }

    public function test_beranda_menampilkan_konten_database_sesuai_urutan_dan_batas_tampilan(): void
    {
        $cabang = Branch::factory()->main()->create([
            'summary' => 'Ringkasan beranda dari database.',
        ]);

        foreach (range(1, 3) as $nomor) {
            News::factory()->create([
                'branch_id' => $cabang->id,
                'author_id' => null,
                'slug' => 'berita-beranda-'.$nomor,
                'title' => 'Berita Beranda '.$nomor,
                'category' => 'Akademik',
                'published_at' => '2026-12-0'.$nomor,
            ]);
        }

        foreach (range(1, 4) as $nomor) {
            Announcement::factory()->create([
                'branch_id' => $cabang->id,
                'author_id' => null,
                'slug' => 'pengumuman-beranda-'.$nomor,
                'title' => 'Pengumuman Beranda '.$nomor,
                'category' => 'Akademik',
                'published_at' => '2026-12-0'.$nomor,
            ]);
        }

        foreach (range(1, 4) as $nomor) {
            GalleryItem::factory()->create([
                'branch_id' => $cabang->id,
                'author_id' => null,
                'slug' => 'galeri-beranda-'.$nomor,
                'title' => 'Galeri Beranda '.$nomor,
                'category' => 'Akademik',
                'event_date' => '2026-11-0'.$nomor,
            ]);
        }

        foreach (range(1, 5) as $nomor) {
            StudyProgram::factory()->create([
                'branch_id' => $cabang->id,
                'author_id' => null,
                'slug' => 'program-beranda-'.$nomor,
                'name' => 'Program Beranda '.$nomor,
                'sort_order' => $nomor,
            ]);
        }

        foreach (range(1, 5) as $nomor) {
            Facility::factory()->create([
                'branch_id' => $cabang->id,
                'author_id' => null,
                'slug' => 'fasilitas-beranda-'.$nomor,
                'name' => 'Fasilitas Beranda '.$nomor,
                'sort_order' => $nomor,
            ]);
        }

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Ringkasan beranda dari database.');
        $response->assertSeeInOrder(['Berita Beranda 3', 'Berita Beranda 2']);
        $response->assertDontSee('Berita Beranda 1');
        $response->assertSeeInOrder(['Pengumuman Beranda 4', 'Pengumuman Beranda 3', 'Pengumuman Beranda 2']);
        $response->assertDontSee('Pengumuman Beranda 1');
        $response->assertSeeInOrder(['Galeri Beranda 4', 'Galeri Beranda 3', 'Galeri Beranda 2']);
        $response->assertDontSee('Galeri Beranda 1');
        $response->assertSeeInOrder(['Program Beranda 1', 'Program Beranda 2', 'Program Beranda 3', 'Program Beranda 4']);
        $response->assertDontSee('Program Beranda 5');
        $response->assertSeeInOrder(['Fasilitas Beranda 1', 'Fasilitas Beranda 2', 'Fasilitas Beranda 3', 'Fasilitas Beranda 4']);
        $response->assertDontSee('Fasilitas Beranda 5');
        $response->assertViewHas('news', fn (array $items): bool => count($items) === 2);
        $response->assertViewHas('announcements', fn (array $items): bool => count($items) === 3);
        $response->assertViewHas('gallery', fn (array $items): bool => count($items) === 3);
        $response->assertViewHas('programs', fn (array $items): bool => count($items) === 4);
        $response->assertViewHas('facilities', fn (array $items): bool => count($items) === 4);
    }

    public function test_daftar_dan_detail_berita_memakai_database_dengan_pagination_dan_hanya_berita_terpublikasi(): void
    {
        $cabang = Branch::factory()->main()->create();

        foreach (range(1, 6) as $nomor) {
            News::factory()->create([
                'branch_id' => $cabang->id,
                'author_id' => null,
                'slug' => 'berita-uji-'.$nomor,
                'title' => 'Berita Uji '.$nomor,
                'category' => 'Akademik',
                'excerpt' => 'Ringkasan berita uji '.$nomor.'.',
                'body' => [
                    'Paragraf pertama berita uji '.$nomor.'.',
                    'Paragraf kedua berita uji '.$nomor.'.',
                ],
                'image' => 'images/berita_seminar.jpg',
                'image_alt' => 'Alt berita uji '.$nomor,
                'published_at' => sprintf('2026-12-%02d', $nomor),
                'is_published' => true,
                'is_sample' => false,
            ]);
        }

        News::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'berita-draf-uji',
            'title' => 'Berita Draf Tersembunyi',
            'category' => 'Akademik',
            'published_at' => '2026-12-31',
            'is_published' => false,
            'is_sample' => false,
        ]);

        $halamanPertama = $this->get('/berita');

        $halamanPertama->assertOk();
        $halamanPertama->assertSeeInOrder(['Berita Uji 6', 'Berita Uji 5', 'Berita Uji 4', 'Berita Uji 3']);
        $halamanPertama->assertDontSee('Berita Uji 2');
        $halamanPertama->assertDontSee('Berita Uji 1');
        $halamanPertama->assertDontSee('Berita Draf Tersembunyi');
        $halamanPertama->assertSee('?page=2', false);
        $halamanPertama->assertSee('Halaman berikutnya');

        $halamanKedua = $this->get('/berita?page=2');

        $halamanKedua->assertOk();
        $halamanKedua->assertSeeInOrder(['Berita Uji 2', 'Berita Uji 1']);
        $halamanKedua->assertDontSee('Berita Uji 6');
        $halamanKedua->assertDontSee('Berita Uji 5');
        $halamanKedua->assertDontSee('Berita Draf Tersembunyi');
        $halamanKedua->assertSee('Halaman sebelumnya');

        $detail = $this->get('/berita/berita-uji-5');

        $detail->assertOk();
        $detail->assertSee('Berita Uji 5');
        $detail->assertSee('5 Desember 2026');
        $detail->assertSee('Paragraf pertama berita uji 5.');
        $detail->assertSee('Paragraf kedua berita uji 5.');
        $detail->assertSee('Berita Lainnya');
        $detail->assertSee('Berita Uji 6');
        $detail->assertSee('Berita Uji 4');
        $detail->assertSee('Berita Uji 3');
        $detail->assertDontSee('Berita Uji 2');
        $detail->assertDontSee('Berita Uji 1');
        $detail->assertDontSee('Berita Draf Tersembunyi');

        $this->get('/berita/berita-draf-uji')->assertNotFound();
    }

    public function test_halaman_program_studi_mengikuti_urutan_flag_dan_status_terbit_database(): void
    {
        $cabang = Branch::factory()->main()->create();

        StudyProgram::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'uji-kedua',
            'name' => 'Program Uji Kedua',
            'degree' => 'S1',
            'accreditation' => 'Baik Sekali',
            'description' => 'Deskripsi program uji kedua.',
            'sort_order' => 2,
            'is_published' => true,
            'is_placeholder' => false,
        ]);

        StudyProgram::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'uji-pertama',
            'name' => 'Program Uji Pertama',
            'degree' => 'D3',
            'accreditation' => 'Unggul',
            'description' => 'Deskripsi program uji pertama.',
            'sort_order' => 1,
            'is_published' => true,
            'is_placeholder' => true,
        ]);

        StudyProgram::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'uji-draf',
            'name' => 'Program Draf Tersembunyi',
            'sort_order' => 0,
            'is_published' => false,
            'is_placeholder' => false,
        ]);

        $response = $this->get('/program-studi');

        $response->assertOk();
        $response->assertSeeInOrder(['Program Uji Pertama', 'Program Uji Kedua']);
        $response->assertSee('Program Uji Pertama');
        $response->assertSee('Program Uji Kedua');
        $response->assertSee('D3 · Unggul');
        $response->assertSee('S1 · Baik Sekali');
        $response->assertSee('1 program studi bertanda');
        $response->assertSee('id="prodi-uji-pertama"', false);
        $response->assertSee('id="prodi-uji-kedua"', false);
        $response->assertDontSee('Program Draf Tersembunyi');
        $response->assertDontSee('id="prodi-uji-draf"', false);
        $this->assertSame(2, substr_count($response->getContent(), 'Detail Program'));
    }

    public function test_halaman_fasilitas_mengikuti_urutan_flag_gambar_dan_kontak_cabang_database(): void
    {
        $cabang = Branch::factory()->main()->create([
            'phone' => '(024) 888-7766',
            'email' => 'fasilitas.uji@kampuscabang.ac.id',
            'hours' => 'Senin–Jumat 10.00–15.00 WIB',
        ]);

        Facility::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'uji-pertama',
            'name' => 'Fasilitas Uji Pertama',
            'icon' => 'groups',
            'description' => 'Deskripsi fasilitas uji pertama.',
            'image' => null,
            'image_alt' => null,
            'sort_order' => 1,
            'is_published' => true,
            'is_placeholder' => true,
        ]);

        Facility::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'uji-kedua',
            'name' => 'Fasilitas Uji Kedua',
            'icon' => 'computer',
            'description' => 'Deskripsi fasilitas uji kedua.',
            'image' => 'images/berita_riset.jpg',
            'image_alt' => 'Alt fasilitas uji kedua',
            'sort_order' => 2,
            'is_published' => true,
            'is_placeholder' => false,
        ]);

        Facility::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'uji-draf',
            'name' => 'Fasilitas Draf Tersembunyi',
            'sort_order' => 0,
            'is_published' => false,
            'is_placeholder' => false,
        ]);

        $response = $this->get('/fasilitas');

        $response->assertOk();
        $response->assertSeeInOrder(['Fasilitas Uji Pertama', 'Fasilitas Uji Kedua']);
        $response->assertSee('Fasilitas Uji Pertama');
        $response->assertSee('Fasilitas Uji Kedua');
        $response->assertSee('Deskripsi fasilitas uji pertama.');
        $response->assertSee('Deskripsi fasilitas uji kedua.');
        $response->assertSee('Alt fasilitas uji kedua');
        $response->assertSee('1 fasilitas bertanda');
        $response->assertSee('id="fasilitas-uji-pertama"', false);
        $response->assertSee('id="fasilitas-uji-kedua"', false);
        $response->assertSee('(024) 888-7766');
        $response->assertSee('fasilitas.uji@kampuscabang.ac.id');
        $response->assertSee('Senin–Jumat 10.00–15.00 WIB');
        $response->assertDontSee('Fasilitas Draf Tersembunyi');
        $response->assertDontSee('id="fasilitas-uji-draf"', false);
    }

    public function test_halaman_galeri_memakai_event_date_database_dan_hanya_menampilkan_dokumentasi_terpublikasi(): void
    {
        $cabang = Branch::factory()->main()->create();

        GalleryItem::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'uji-lama',
            'title' => 'Galeri Uji Lama',
            'category' => 'Akademik',
            'event_date' => '2026-11-01',
            'image' => 'images/galeri_wisuda.jpg',
            'image_alt' => null,
            'excerpt' => 'Ringkasan galeri uji lama.',
            'description' => 'Deskripsi lengkap galeri uji lama.',
            'is_published' => true,
        ]);

        GalleryItem::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'uji-baru',
            'title' => 'Galeri Uji Baru',
            'category' => 'Riset & Inovasi',
            'event_date' => '2026-12-15',
            'image' => 'images/berita_riset.jpg',
            'image_alt' => 'Alt galeri uji baru',
            'excerpt' => 'Ringkasan galeri uji baru.',
            'description' => 'Deskripsi lengkap galeri uji baru.',
            'is_published' => true,
        ]);

        GalleryItem::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'uji-draf',
            'title' => 'Galeri Draf Tersembunyi',
            'category' => 'Kemahasiswaan',
            'event_date' => '2026-12-20',
            'is_published' => false,
        ]);

        $response = $this->get('/galeri');

        $response->assertOk();
        $response->assertSeeInOrder(['Galeri Uji Baru', 'Galeri Uji Lama']);
        $response->assertSee('Galeri Uji Baru');
        $response->assertSee('Galeri Uji Lama');
        $response->assertSee('15 Des 2026');
        $response->assertSee('01 Nov 2026');
        $response->assertSee('alt="Galeri Uji Lama"', false);
        $response->assertSee('Semua Kegiatan');
        $response->assertSee('Akademik');
        $response->assertSee('Riset &amp; Inovasi', false);
        $response->assertSee('Kemahasiswaan');
        $response->assertSee('galleryGrid(', false);
        $response->assertDontSee('Galeri Draf Tersembunyi');
        $this->assertSame(2, substr_count($response->getContent(), 'Lihat Detail'));
    }

    public function test_penanda_data_contoh_dan_kontrak_array_mengikuti_flag_database(): void
    {
        $cabang = Branch::factory()->main()->create();

        News::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'berita-sampel-uji',
            'title' => '[Contoh] Berita Sampel Uji',
            'category' => 'Akademik',
            'published_at' => '2026-12-20',
            'is_published' => true,
            'is_sample' => true,
        ]);

        News::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'berita-resmi-uji',
            'title' => 'Berita Resmi Uji',
            'category' => 'Akademik',
            'published_at' => '2026-12-19',
            'is_published' => true,
            'is_sample' => false,
        ]);

        Announcement::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'pengumuman-sampel-uji',
            'title' => 'Pengumuman Sampel Uji',
            'category' => 'Akademik',
            'published_at' => '2026-12-20',
            'is_published' => true,
            'is_placeholder' => true,
        ]);

        Announcement::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'pengumuman-resmi-uji',
            'title' => 'Pengumuman Resmi Uji',
            'category' => 'Akademik',
            'published_at' => '2026-12-19',
            'is_published' => true,
            'is_placeholder' => false,
        ]);

        GalleryItem::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'galeri-kontrak-uji',
            'title' => 'Galeri Kontrak Uji',
            'category' => 'Akademik',
            'event_date' => '2026-12-18',
            'is_published' => true,
        ]);

        StudyProgram::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'program-sampel-uji',
            'name' => 'Program Sampel Uji',
            'sort_order' => 1,
            'is_published' => true,
            'is_placeholder' => true,
        ]);

        StudyProgram::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'program-resmi-uji',
            'name' => 'Program Resmi Uji',
            'sort_order' => 2,
            'is_published' => true,
            'is_placeholder' => false,
        ]);

        Facility::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'fasilitas-sampel-uji',
            'name' => 'Fasilitas Sampel Uji',
            'sort_order' => 1,
            'is_published' => true,
            'is_placeholder' => true,
        ]);

        Facility::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => null,
            'slug' => 'fasilitas-resmi-uji',
            'name' => 'Fasilitas Resmi Uji',
            'sort_order' => 2,
            'is_published' => true,
            'is_placeholder' => false,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('[Contoh] Berita Sampel Uji');
        $response->assertSee('Berita Resmi Uji');
        $response->assertSee('Pengumuman Sampel Uji');
        $response->assertSee('Pengumuman Resmi Uji');
        $response->assertSee('Program Sampel Uji');
        $response->assertSee('Program Resmi Uji');
        $response->assertSee('Fasilitas Sampel Uji');
        $response->assertSee('Fasilitas Resmi Uji');
        $response->assertSee('(Contoh)');

        $response->assertViewHas('news', function (array $items): bool {
            $keys = array_keys($items[0]);
            sort($keys);

            return $keys === ['body', 'category', 'excerpt', 'image', 'image_alt', 'is_sample', 'published_at', 'slug', 'title']
                && $items[0]['is_sample'] === true
                && $items[1]['is_sample'] === false;
        });

        $response->assertViewHas('announcements', function (array $items): bool {
            $keys = array_keys($items[0]);
            sort($keys);

            return $keys === ['body', 'category', 'excerpt', 'is_placeholder', 'published_at', 'slug', 'title']
                && $items[0]['is_placeholder'] === true
                && $items[1]['is_placeholder'] === false;
        });

        $response->assertViewHas('gallery', function (array $items): bool {
            $keys = array_keys($items[0]);
            sort($keys);

            return $keys === ['category', 'description', 'excerpt', 'image', 'image_alt', 'published_at', 'slug', 'title'];
        });

        $response->assertViewHas('programs', function (array $items): bool {
            $keys = array_keys($items[0]);
            sort($keys);

            return $keys === ['accreditation', 'degree', 'description', 'is_placeholder', 'name', 'slug']
                && $items[0]['is_placeholder'] === true
                && $items[1]['is_placeholder'] === false;
        });

        $response->assertViewHas('facilities', function (array $items): bool {
            $keys = array_keys($items[0]);
            sort($keys);

            return $keys === ['description', 'icon', 'image', 'image_alt', 'is_placeholder', 'name', 'slug']
                && $items[0]['is_placeholder'] === true
                && $items[1]['is_placeholder'] === false;
        });

        $this->get('/program-studi')
            ->assertOk()
            ->assertSee('1 program studi bertanda');

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('1 fasilitas bertanda');

        $this->get('/berita/berita-sampel-uji')
            ->assertOk()
            ->assertSee('bukan berita resmi Kampus Cabang');

        $this->get('/berita/berita-resmi-uji')
            ->assertOk()
            ->assertDontSee('bukan berita resmi Kampus Cabang');
    }

    public function test_konten_cabang_lain_tidak_tampil_di_beranda_maupun_halaman_daftar_publik(): void
    {
        $cabangUtama = Branch::factory()->main()->create([
            'name' => 'Kampus Cabang Utama',
            'portal_name' => 'Portal Cabang Utama',
        ]);
        $cabangLain = Branch::factory()->create([
            'name' => 'Kampus Cabang Lain',
            'portal_name' => 'Portal Cabang Lain',
        ]);

        foreach ([1, 2] as $nomor) {
            News::factory()->create([
                'branch_id' => $cabangUtama->id,
                'author_id' => null,
                'slug' => 'berita-utama-'.$nomor,
                'title' => 'Berita Utama '.$nomor,
                'category' => 'Akademik',
                'published_at' => '2026-12-1'.$nomor,
                'is_published' => true,
            ]);
        }

        News::factory()->create([
            'branch_id' => $cabangLain->id,
            'author_id' => null,
            'slug' => 'berita-cabang-lain',
            'title' => 'Berita Cabang Lain',
            'category' => 'Akademik',
            'published_at' => '2026-12-30',
            'is_published' => true,
        ]);

        Announcement::factory()->create([
            'branch_id' => $cabangUtama->id,
            'author_id' => null,
            'slug' => 'pengumuman-utama',
            'title' => 'Pengumuman Utama',
            'category' => 'Akademik',
            'published_at' => '2026-12-10',
            'is_published' => true,
        ]);

        Announcement::factory()->create([
            'branch_id' => $cabangLain->id,
            'author_id' => null,
            'slug' => 'pengumuman-cabang-lain',
            'title' => 'Pengumuman Cabang Lain',
            'category' => 'Akademik',
            'published_at' => '2026-12-30',
            'is_published' => true,
        ]);

        GalleryItem::factory()->create([
            'branch_id' => $cabangUtama->id,
            'author_id' => null,
            'slug' => 'galeri-utama',
            'title' => 'Galeri Utama',
            'category' => 'Akademik',
            'event_date' => '2026-12-10',
            'is_published' => true,
        ]);

        GalleryItem::factory()->create([
            'branch_id' => $cabangLain->id,
            'author_id' => null,
            'slug' => 'galeri-cabang-lain',
            'title' => 'Galeri Cabang Lain',
            'category' => 'Akademik',
            'event_date' => '2026-12-30',
            'is_published' => true,
        ]);

        StudyProgram::factory()->create([
            'branch_id' => $cabangUtama->id,
            'author_id' => null,
            'slug' => 'program-utama',
            'name' => 'Program Utama',
            'sort_order' => 10,
            'is_published' => true,
        ]);

        StudyProgram::factory()->create([
            'branch_id' => $cabangLain->id,
            'author_id' => null,
            'slug' => 'program-cabang-lain',
            'name' => 'Program Cabang Lain',
            'sort_order' => 0,
            'is_published' => true,
        ]);

        Facility::factory()->create([
            'branch_id' => $cabangUtama->id,
            'author_id' => null,
            'slug' => 'fasilitas-utama',
            'name' => 'Fasilitas Utama',
            'sort_order' => 10,
            'is_published' => true,
        ]);

        Facility::factory()->create([
            'branch_id' => $cabangLain->id,
            'author_id' => null,
            'slug' => 'fasilitas-cabang-lain',
            'name' => 'Fasilitas Cabang Lain',
            'sort_order' => 0,
            'is_published' => true,
        ]);

        $beranda = $this->get('/');

        $beranda->assertOk();
        $beranda->assertSee('Berita Utama 2');
        $beranda->assertSee('Berita Utama 1');
        $beranda->assertSee('Pengumuman Utama');
        $beranda->assertSee('Galeri Utama');
        $beranda->assertSee('Program Utama');
        $beranda->assertSee('Fasilitas Utama');
        $beranda->assertDontSee('Berita Cabang Lain');
        $beranda->assertDontSee('Pengumuman Cabang Lain');
        $beranda->assertDontSee('Galeri Cabang Lain');
        $beranda->assertDontSee('Program Cabang Lain');
        $beranda->assertDontSee('Fasilitas Cabang Lain');
        $beranda->assertViewHas('news', fn (array $items): bool => count($items) === 2);
        $beranda->assertViewHas('announcements', fn (array $items): bool => count($items) === 1);
        $beranda->assertViewHas('gallery', fn (array $items): bool => count($items) === 1);
        $beranda->assertViewHas('programs', fn (array $items): bool => count($items) === 1);
        $beranda->assertViewHas('facilities', fn (array $items): bool => count($items) === 1);

        $daftarBerita = $this->get('/berita');

        $daftarBerita->assertOk();
        $daftarBerita->assertSee('Berita Utama 2');
        $daftarBerita->assertSee('Berita Utama 1');
        $daftarBerita->assertSee('Pengumuman Utama');
        $daftarBerita->assertDontSee('Berita Cabang Lain');
        $daftarBerita->assertDontSee('Pengumuman Cabang Lain');
        $daftarBerita->assertViewHas('news', fn ($paginator): bool => $paginator->total() === 2);

        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Galeri Utama')
            ->assertDontSee('Galeri Cabang Lain')
            ->assertSee('galleryGrid(', false);

        $this->get('/program-studi')
            ->assertOk()
            ->assertSee('Program Utama')
            ->assertDontSee('Program Cabang Lain')
            ->assertSee('Menampilkan 1 program studi');

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Fasilitas Utama')
            ->assertDontSee('Fasilitas Cabang Lain')
            ->assertSee('Menampilkan 1 fasilitas');

        $this->get('/berita/berita-cabang-lain')->assertNotFound();
    }

    public function test_pagination_dan_berita_terkait_hanya_menghitung_berita_cabang_utama(): void
    {
        $cabangUtama = Branch::factory()->main()->create([
            'name' => 'Kampus Cabang Utama',
            'portal_name' => 'Portal Cabang Utama',
        ]);
        $cabangLain = Branch::factory()->create([
            'name' => 'Kampus Cabang Lain',
            'portal_name' => 'Portal Cabang Lain',
        ]);

        foreach (range(1, 5) as $nomor) {
            News::factory()->create([
                'branch_id' => $cabangUtama->id,
                'author_id' => null,
                'slug' => 'utama-'.$nomor,
                'title' => 'Berita Utama '.$nomor,
                'category' => 'Akademik',
                'published_at' => sprintf('2026-12-%02d', $nomor),
                'is_published' => true,
            ]);
        }

        foreach (range(1, 3) as $nomor) {
            News::factory()->create([
                'branch_id' => $cabangLain->id,
                'author_id' => null,
                'slug' => 'lain-'.$nomor,
                'title' => 'Berita Cabang Lain '.$nomor,
                'category' => 'Akademik',
                'published_at' => sprintf('2026-12-%02d', 20 + $nomor),
                'is_published' => true,
            ]);
        }

        $halamanPertama = $this->get('/berita');

        $halamanPertama->assertOk();
        $halamanPertama->assertViewHas(
            'news',
            fn ($paginator): bool => $paginator->total() === 5
                && $paginator->count() === 4
                && $paginator->lastPage() === 2
                && $paginator->firstItem() === 1
                && $paginator->lastItem() === 4
        );
        $halamanPertama->assertSeeInOrder(['Berita Utama 5', 'Berita Utama 4', 'Berita Utama 3', 'Berita Utama 2']);
        $halamanPertama->assertDontSee('Berita Utama 1');
        $halamanPertama->assertDontSee('Berita Cabang Lain');
        $halamanPertama->assertSee('?page=2', false);
        $halamanPertama->assertSee('Halaman berikutnya');

        $halamanKedua = $this->get('/berita?page=2');

        $halamanKedua->assertOk();
        $halamanKedua->assertSee('Berita Utama 1');
        $halamanKedua->assertDontSee('Berita Utama 5');
        $halamanKedua->assertDontSee('Berita Cabang Lain');
        $halamanKedua->assertSee('Halaman sebelumnya');

        $detail = $this->get('/berita/utama-5');

        $detail->assertOk();
        $detail->assertSee('Berita Utama 5');
        $detail->assertSee('Berita Lainnya');
        $detail->assertSee('Berita Utama 4');
        $detail->assertSee('Berita Utama 3');
        $detail->assertSee('Berita Utama 2');
        $detail->assertDontSee('Berita Utama 1');
        $detail->assertDontSee('Berita Cabang Lain');

        $this->get('/berita/lain-3')->assertNotFound();
    }

    public function test_halaman_publik_tetap_dapat_tampil_saat_database_konten_masih_kosong(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Membangun Generasi Unggul Melalui Pendidikan Tinggi Berkualitas')
            ->assertSee('Portal Kampus Cabang');

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Dr. Hendra Wijaya, M.Kom.');

        $this->get('/program-studi')->assertOk();
        $this->get('/fasilitas')->assertOk();
        $this->get('/galeri')->assertOk();
        $this->get('/berita')->assertOk();
        $this->get('/berita/seminar-nasional-teknologi-terapan-2026')->assertNotFound();
    }
}
