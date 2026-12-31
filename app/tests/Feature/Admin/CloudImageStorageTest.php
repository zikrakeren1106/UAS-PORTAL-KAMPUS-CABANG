<?php

namespace Tests\Feature\Admin;

use App\Models\News;
use App\Support\AdminImageStorage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;
use Tests\Feature\Admin\Concerns\AdminContentTestHelpers;
use Tests\TestCase;

class CloudImageStorageTest extends TestCase
{
    use AdminContentTestHelpers, RefreshDatabase;

    private const CLOUD_PUBLIC_URL = 'https://contoh-proyek.supabase.co/storage/v1/object/public/uploads';

    private function useCloudStorage(): void
    {
        Storage::fake('uploads');
        Storage::fake('supabase');

        config([
            'portal.uploads.disk' => 'supabase',
            'filesystems.disks.supabase.url' => self::CLOUD_PUBLIC_URL,
        ]);
    }

    private function cloudUrl(string $storedPath): string
    {
        return self::CLOUD_PUBLIC_URL.'/'.Str::after($storedPath, 'uploads/');
    }

    public function test_upload_berita_menyimpan_path_uploads_di_database_dan_objek_di_disk_supabase(): void
    {
        $this->useCloudStorage();
        $editor = $this->makeEditor();
        $this->makeMainBranch();

        $response = $this->actingAs($editor)->post(route('admin.news.store'), $this->validNewsPayload([
            'title' => 'Berita Tersimpan di Supabase',
            'published_at' => '2026-12-24',
            'is_published' => '1',
        ]));

        $response->assertRedirect(route('admin.news.index'));
        $response->assertSessionHasNoErrors();

        $news = News::query()->where('title', 'Berita Tersimpan di Supabase')->sole();
        $relativePath = $this->uploadRelativePath($news->image);

        $this->assertStringStartsWith('uploads/news/', $news->image);
        Storage::disk('supabase')->assertExists($relativePath);
        Storage::disk('uploads')->assertMissing($relativePath);
        $this->assertSame([], Storage::disk('uploads')->allFiles());

        $cloudUrl = $this->cloudUrl($news->image);
        $localUrl = asset($news->image);

        $adminIndex = $this->actingAs($editor)->get(route('admin.news.index'));
        $adminIndex->assertOk();
        $adminIndex->assertSee($cloudUrl, false);
        $adminIndex->assertDontSee($localUrl, false);

        $publicIndex = $this->get(route('berita.index'));
        $publicIndex->assertOk();
        $publicIndex->assertSee($cloudUrl, false);
        $publicIndex->assertDontSee($localUrl, false);

        $publicDetail = $this->get(route('berita.show', $news->slug));
        $publicDetail->assertOk();
        $publicDetail->assertSee($cloudUrl, false);
        $publicDetail->assertDontSee($localUrl, false);
    }

    public function test_ganti_dan_hapus_berita_menghapus_objek_lama_di_disk_supabase(): void
    {
        $this->useCloudStorage();
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();

        $oldPath = 'uploads/news/berita-lama.png';
        Storage::disk('supabase')->put('news/berita-lama.png', 'isi gambar lama');

        $news = News::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'title' => 'Berita Lama',
            'image' => $oldPath,
            'is_published' => true,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.news.update', $news), $this->validNewsPayload([
            'title' => 'Berita Diperbarui',
            'slug' => $news->slug,
            'image' => $this->fakeImage('berita-baru.png'),
        ]));

        $response->assertRedirect(route('admin.news.index'));
        $response->assertSessionHasNoErrors();

        $news->refresh();
        $newPath = $news->image;

        $this->assertStringStartsWith('uploads/news/', $newPath);
        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('supabase')->assertMissing('news/berita-lama.png');
        Storage::disk('supabase')->assertExists($this->uploadRelativePath($newPath));
        Storage::disk('uploads')->assertMissing($this->uploadRelativePath($newPath));
        $this->assertSame([], Storage::disk('uploads')->allFiles());

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.news.destroy', $news));

        $deleteResponse->assertRedirect(route('admin.news.index'));
        $this->assertDatabaseMissing('news', ['id' => $news->id]);
        Storage::disk('supabase')->assertMissing($this->uploadRelativePath($newPath));
        $this->assertSame([], Storage::disk('supabase')->allFiles());
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_transaksi_gagal_menyimpan_berita_baru_menghapus_objek_di_disk_supabase(): void
    {
        $this->useCloudStorage();
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        News::creating(function (): void {
            throw new RuntimeException('Simulasi kegagalan transaksi simpan berita cloud.');
        });

        $this->withoutExceptionHandling();

        try {
            $this->actingAs($admin)->post(route('admin.news.store'), $this->validNewsPayload());
            $this->fail('Penyimpanan berita seharusnya gagal karena simulasi kegagalan transaksi.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulasi kegagalan transaksi simpan berita cloud.', $exception->getMessage());
        }

        $this->assertSame(0, News::query()->count());
        $this->assertSame([], Storage::disk('supabase')->allFiles());
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_halaman_publik_memakai_url_supabase_untuk_upload_dan_aset_bawaan_tetap_lokal(): void
    {
        $this->useCloudStorage();
        $admin = $this->makeAdmin();
        $branch = $this->makeMainBranch([
            'hero_image' => 'uploads/branches/hero/hero-utama.png',
        ]);

        Storage::disk('supabase')->put('news/berita-admin.png', 'isi gambar berita');
        Storage::disk('supabase')->put('branches/hero/hero-utama.png', 'isi gambar hero');

        $adminNews = News::factory()->create([
            'branch_id' => $branch->id,
            'author_id' => $admin->id,
            'title' => 'Berita Upload Supabase',
            'image' => 'uploads/news/berita-admin.png',
            'is_published' => true,
        ]);
        News::factory()->create([
            'branch_id' => $branch->id,
            'author_id' => $admin->id,
            'title' => 'Berita Bawaan Seeder',
            'image' => 'images/berita_seminar.jpg',
            'is_published' => true,
        ]);

        $beranda = $this->get(route('beranda'));
        $beranda->assertOk();
        $beranda->assertSee($this->cloudUrl($branch->hero_image), false);
        $beranda->assertDontSee(asset($branch->hero_image), false);

        $daftarBerita = $this->get(route('berita.index'));
        $daftarBerita->assertOk();
        $daftarBerita->assertSee($this->cloudUrl($adminNews->image), false);
        $daftarBerita->assertDontSee(asset($adminNews->image), false);
        $daftarBerita->assertSee(asset('images/berita_seminar.jpg'), false);
    }

    public function test_form_cabang_menampilkan_url_supabase_untuk_hero_dan_foto_pimpinan(): void
    {
        $this->useCloudStorage();
        $admin = $this->makeAdmin();

        $branch = $this->makeMainBranch([
            'hero_image' => 'uploads/branches/hero/hero-utama.png',
            'leaders' => [
                [
                    'name' => 'Pimpinan Cloud',
                    'role' => 'Direktur',
                    'description' => 'Memimpin kampus cabang.',
                    'image' => 'uploads/branches/leaders/pimpinan-cloud.png',
                    'featured' => true,
                    'is_placeholder' => false,
                ],
            ],
        ]);

        $response = $this->actingAs($admin)->get(route('admin.branches.edit', $branch));

        $response->assertOk();
        $response->assertSee($this->cloudUrl($branch->hero_image), false);
        $response->assertDontSee(asset($branch->hero_image), false);
        $this->assertMatchesRegularExpression(
            '/existing_image_url[^\\n]{0,120}contoh-proyek\\.supabase\\.co/',
            (string) $response->getContent()
        );
        $response->assertDontSee(asset($branch->leaders[0]['image']), false);
    }

    public function test_disk_upload_tidak_dikenal_ditolak_saat_menyimpan(): void
    {
        config(['portal.uploads.disk' => 's3']);

        $storage = $this->app->make(AdminImageStorage::class);

        $this->expectException(InvalidArgumentException::class);
        $storage->store($this->fakeImage('gagal.png'), 'news');
    }

    public function test_disk_upload_tidak_dikenal_ditolak_saat_menghapus(): void
    {
        config(['portal.uploads.disk' => 's3']);

        $storage = $this->app->make(AdminImageStorage::class);

        $this->expectException(InvalidArgumentException::class);
        $storage->delete('uploads/news/berita.png');
    }
}
