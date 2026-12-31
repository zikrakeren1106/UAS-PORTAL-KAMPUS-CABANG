<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

#[Fillable([
    'slug',
    'name',
    'short_name',
    'portal_name',
    'tagline',
    'address',
    'address_short',
    'phone',
    'email',
    'hours',
    'founded',
    'accreditation',
    'hero_image',
    'summary',
    'history',
    'vision_label',
    'vision',
    'vision_note',
    'missions',
    'leaders',
    'is_main',
])]
class Branch extends Model
{
    use HasFactory, HasUniqueSlug;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'founded' => 'integer',
            'history' => 'array',
            'missions' => 'array',
            'leaders' => 'array',
            'is_main' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Hanya cabang utama yang bernilai true; cabang lain selalu NULL agar
        // UNIQUE index database menjamin maksimal satu cabang utama.
        static::saving(function (Branch $branch): void {
            if ($branch->is_main !== true) {
                $branch->is_main = null;
            }
        });

        // Lapis pertahanan terakhir: cabang utama tidak boleh dihapus dan
        // cabang yang masih memiliki konten tidak boleh terhapus bersama
        // kontennya melalui cascadeOnDelete.
        static::deleting(function (Branch $branch): void {
            if ($branch->isMain()) {
                throw ValidationException::withMessages([
                    'branch' => 'Cabang utama tidak dapat dihapus. Tetapkan cabang utama pengganti terlebih dahulu.',
                ]);
            }

            if (static::hasRelatedContent($branch)) {
                throw ValidationException::withMessages([
                    'branch' => 'Cabang masih memiliki data konten. Tangani atau hapus seluruh konten cabang tersebut terlebih dahulu sebelum menghapus cabang.',
                ]);
            }
        });
    }

    protected function slugSource(): string
    {
        return 'name';
    }

    public function isMain(): bool
    {
        return $this->is_main === true;
    }

    public function scopeMain(Builder $query): Builder
    {
        return $query->where('is_main', true);
    }

    public static function hasRelatedContent(self $branch): bool
    {
        return $branch->news()->exists()
            || $branch->announcements()->exists()
            || $branch->galleryItems()->exists()
            || $branch->studyPrograms()->exists()
            || $branch->facilities()->exists();
    }

    /**
     * Cabang utama portal publik. Fallback ke record pertama bila data belum
     * memiliki penanda utama (mis. database yang belum di-seed).
     */
    public static function main(): ?self
    {
        return static::query()->where('is_main', true)->first()
            ?? static::query()->orderBy('id')->first();
    }

    public function news(): HasMany
    {
        return $this->hasMany(News::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    public function galleryItems(): HasMany
    {
        return $this->hasMany(GalleryItem::class);
    }

    public function studyPrograms(): HasMany
    {
        return $this->hasMany(StudyProgram::class);
    }

    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class);
    }
}
