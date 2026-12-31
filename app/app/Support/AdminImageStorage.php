<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Penyimpanan gambar konten admin.
 *
 * Path yang dikembalikan selalu berbentuk "uploads/{folder}/{nama}.{ext}"
 * sehingga kontrak data di database tidak berubah saat disk upload aktif
 * berganti antara "uploads" (lokal) dan "supabase" (online). Path bawaan
 * seeder seperti "images/..." tidak dianggap sebagai file terkelola dan tidak
 * pernah dihapus oleh layanan ini.
 */
class AdminImageStorage
{
    public const DISK = ContentImage::LOCAL_DISK;

    public const PREFIX = ContentImage::PREFIX;

    public function store(UploadedFile $file, string $directory): string
    {
        $directory = trim($directory, '/');
        $extension = strtolower($file->guessExtension() ?: $file->extension() ?: 'jpg');
        $filename = Str::uuid()->toString().'.'.$extension;

        $disk = ContentImage::activeDisk();
        $storedPath = $file->storeAs($directory, $filename, $disk);

        if (! is_string($storedPath) || $storedPath === '') {
            throw new RuntimeException('Gambar gagal disimpan ke penyimpanan.');
        }

        return self::PREFIX.ltrim($storedPath, '/');
    }

    public function delete(?string $path): void
    {
        if (! $this->isManagedPath($path)) {
            return;
        }

        $relativePath = Str::after($path, self::PREFIX);

        if ($relativePath === '' || str_contains($relativePath, '..')) {
            return;
        }

        Storage::disk(ContentImage::activeDisk())->delete($relativePath);
    }

    public function isManagedPath(?string $path): bool
    {
        return ContentImage::isManagedPath($path);
    }
}
