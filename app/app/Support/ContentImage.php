<?php

namespace App\Support;

use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

/**
 * Resolver URL gambar konten portal.
 *
 * Path di database selalu relatif:
 * - "uploads/..." adalah file terkelola yang dapat berada di disk lokal
 *   (public/uploads) atau Supabase Storage tergantung PORTAL_UPLOAD_DISK.
 * - path lain seperti "images/..." adalah aset bawaan aplikasi di public/
 *   dan selalu diarahkan ke origin aplikasi.
 */
class ContentImage
{
    public const LOCAL_DISK = 'uploads';

    public const CLOUD_DISK = 'supabase';

    public const PREFIX = 'uploads/';

    /**
     * Nama disk upload aktif berdasarkan konfigurasi portal.uploads.disk.
     */
    public static function activeDisk(): string
    {
        $disk = (string) config('portal.uploads.disk', self::LOCAL_DISK);

        if (! in_array($disk, [self::LOCAL_DISK, self::CLOUD_DISK], true)) {
            throw new InvalidArgumentException(
                "Disk upload [{$disk}] tidak didukung. Gunakan \"uploads\" atau \"supabase\"."
            );
        }

        return $disk;
    }

    /**
     * Menentukan apakah path merupakan file upload terkelola.
     */
    public static function isManagedPath(?string $path): bool
    {
        return is_string($path)
            && str_starts_with($path, self::PREFIX)
            && ! str_contains($path, '..');
    }

    /**
     * Menghasilkan URL publik untuk path gambar yang tersimpan di database.
     */
    public static function url(?string $path): string
    {
        if (! is_string($path)) {
            return '';
        }

        $path = trim($path);

        if ($path === '') {
            return '';
        }

        if (preg_match('#^(https?:)?//#i', $path) === 1) {
            return $path;
        }

        if (! self::isManagedPath($path) || self::activeDisk() !== self::CLOUD_DISK) {
            return asset($path);
        }

        $relativePath = ltrim(Str::after($path, self::PREFIX), '/');
        $baseUrl = rtrim((string) config('filesystems.disks.supabase.url', ''), '/');

        if ($baseUrl === '') {
            throw new RuntimeException(
                'URL publik Supabase Storage belum dikonfigurasi. Isi SUPABASE_URL atau SUPABASE_STORAGE_PUBLIC_URL.'
            );
        }

        return $baseUrl.'/'.$relativePath;
    }
}
