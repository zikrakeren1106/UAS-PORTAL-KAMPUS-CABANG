<?php

namespace Tests\Feature\Support;

use App\Support\ContentImage;
use InvalidArgumentException;
use RuntimeException;
use Tests\TestCase;

class ContentImageTest extends TestCase
{
    private const CLOUD_PUBLIC_URL = 'https://contoh-proyek.supabase.co/storage/v1/object/public/uploads';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'portal.uploads.disk' => 'uploads',
            'filesystems.disks.supabase.url' => self::CLOUD_PUBLIC_URL,
        ]);
    }

    public function test_default_lokal_memakai_disk_uploads_dan_url_asset_lokal(): void
    {
        $this->assertSame('uploads', ContentImage::activeDisk());
        $this->assertSame('uploads', config('portal.uploads.disk'));
        $this->assertSame(asset('uploads/news/berita.png'), ContentImage::url('uploads/news/berita.png'));
        $this->assertSame(asset('uploads/news/berita.png'), content_image_url('uploads/news/berita.png'));
        $this->assertSame(asset('images/hero_kampus.jpg'), ContentImage::url('images/hero_kampus.jpg'));
    }

    public function test_mode_supabase_mengubah_path_uploads_menjadi_url_publik_supabase(): void
    {
        config([
            'portal.uploads.disk' => 'supabase',
            'filesystems.disks.supabase.url' => 'https://contoh-proyek.supabase.co/storage/v1/object/public/uploads/',
        ]);

        $this->assertSame('supabase', ContentImage::activeDisk());
        $this->assertSame(
            self::CLOUD_PUBLIC_URL.'/news/berita.png',
            ContentImage::url('uploads/news/berita.png')
        );
        $this->assertSame(
            self::CLOUD_PUBLIC_URL.'/branches/leaders/pimpinan.png',
            content_image_url('uploads/branches/leaders/pimpinan.png')
        );
    }

    public function test_mode_supabase_tetap_mengarahkan_aset_bawaan_ke_aplikasi(): void
    {
        config(['portal.uploads.disk' => 'supabase']);

        $this->assertSame(asset('images/hero_kampus.jpg'), ContentImage::url('images/hero_kampus.jpg'));
        $this->assertSame(asset('images/galeri_wisuda.jpg'), content_image_url('images/galeri_wisuda.jpg'));
    }

    public function test_path_kosong_dan_url_absolut_ditangani_aman(): void
    {
        $this->assertSame('', ContentImage::url(null));
        $this->assertSame('', ContentImage::url(''));
        $this->assertSame('', ContentImage::url('   '));
        $this->assertSame(
            'https://cdn.contoh.test/gambar.png',
            ContentImage::url('https://cdn.contoh.test/gambar.png')
        );
        $this->assertFalse(ContentImage::isManagedPath('uploads/../rahasia.png'));
        $this->assertFalse(ContentImage::isManagedPath('images/hero_kampus.jpg'));
        $this->assertFalse(ContentImage::isManagedPath(null));
    }

    public function test_disk_upload_tidak_dikenal_ditolak(): void
    {
        config(['portal.uploads.disk' => 's3']);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Disk upload [s3] tidak didukung');

        ContentImage::activeDisk();
    }

    public function test_url_publik_supabase_wajib_dikonfigurasi_saat_mode_supabase(): void
    {
        config([
            'portal.uploads.disk' => 'supabase',
            'filesystems.disks.supabase.url' => '',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('URL publik Supabase Storage belum dikonfigurasi');

        ContentImage::url('uploads/news/berita.png');
    }

    public function test_konfigurasi_koneksi_supabase_dan_disk_storage_tersedia(): void
    {
        $this->assertSame('pgsql', config('database.connections.supabase.driver'));
        $this->assertSame('5432', (string) config('database.connections.supabase.port'));
        $this->assertSame('postgres', config('database.connections.supabase.database'));
        $this->assertSame('public', config('database.connections.supabase.search_path'));
        $this->assertSame('require', config('database.connections.supabase.sslmode'));

        // Konfigurasi lokal tidak berubah.
        $this->assertSame('mysql', config('database.connections.mysql.driver'));
        $this->assertSame('local', config('filesystems.disks.uploads.driver'));
        $this->assertSame(public_path('uploads'), config('filesystems.disks.uploads.root'));

        $this->assertSame('s3', config('filesystems.disks.supabase.driver'));
        $this->assertSame('uploads', config('filesystems.disks.supabase.bucket'));
        $this->assertTrue(config('filesystems.disks.supabase.use_path_style_endpoint'));
        $this->assertSame('public', config('filesystems.disks.supabase.visibility'));
    }
}
