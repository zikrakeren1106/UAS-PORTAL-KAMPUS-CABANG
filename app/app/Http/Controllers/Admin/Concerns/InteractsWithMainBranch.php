<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Modul konten admin bekerja pada cabang utama aktif agar data yang dikelola
 * selalu sama dengan konten yang tampil di halaman publik.
 */
trait InteractsWithMainBranch
{
    private bool $mainBranchResolved = false;

    private ?Branch $resolvedMainBranch = null;

    protected function mainBranch(): ?Branch
    {
        if (! $this->mainBranchResolved) {
            $this->resolvedMainBranch = Branch::main();
            $this->mainBranchResolved = true;
        }

        return $this->resolvedMainBranch;
    }

    /**
     * @param  Builder<*>  $query
     * @return Builder<*>
     */
    protected function scopeContentToMainBranch(Builder $query): Builder
    {
        $branch = $this->mainBranch();

        if (! $branch) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where($query->qualifyColumn('branch_id'), $branch->getKey());
    }

    protected function ensureContentBelongsToMainBranch(Model $content): void
    {
        $branch = $this->mainBranch();

        abort_if(
            ! $branch || (int) $content->getAttribute('branch_id') !== (int) $branch->getKey(),
            404
        );
    }
}
