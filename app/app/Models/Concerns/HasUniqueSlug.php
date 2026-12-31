<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Membuat slug unik otomatis untuk konten publik saat slug kosong.
 *
 * - Slug yang diisi manual dihormati apa adanya (validasi Form Request dan
 *   unique index database tetap menjadi penjaga duplikasi).
 * - Slug yang sudah ada dipertahankan saat judul/nama berubah, kecuali model
 *   secara eksplisit mengosongkan slug.
 */
trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::saving(function (Model $model): void {
            if (filled($model->slug)) {
                return;
            }

            $model->slug = $model->generateUniqueSlug(
                $model->getAttribute($model->slugSource())
            );
        });
    }

    /**
     * Nama atribut yang menjadi sumber slug. Dioverride model yang memakai
     * "name" alih-alih "title".
     */
    protected function slugSource(): string
    {
        return 'title';
    }

    protected function generateUniqueSlug(mixed $source): string
    {
        $base = Str::slug((string) $source);
        $base = trim(Str::limit($base, 130, ''), '-');

        if ($base === '') {
            $base = 'item';
        }

        $slug = $base;
        $suffix = 2;

        while ($this->slugExists($slug)) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    protected function slugExists(string $slug): bool
    {
        $query = static::query()->where('slug', $slug);

        if ($this->exists) {
            $query->whereKeyNot($this->getKey());
        }

        return $query->exists();
    }
}
