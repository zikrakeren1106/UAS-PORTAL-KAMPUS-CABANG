<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Dasar kebijakan untuk seluruh modul konten portal (profil kampus, galeri,
 * berita, pengumuman, program studi, dan fasilitas).
 *
 * PRD dan AGENTS.md menetapkan admin dan editor sama-sama boleh mengelola
 * konten tersebut. Manajemen pengguna diatur terpisah oleh UserPolicy.
 */
abstract class ContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManageContent($user);
    }

    public function view(User $user, Model $content): bool
    {
        return $this->canManageContent($user);
    }

    public function create(User $user): bool
    {
        return $this->canManageContent($user);
    }

    public function update(User $user, Model $content): bool
    {
        return $this->canManageContent($user);
    }

    public function delete(User $user, Model $content): bool
    {
        return $this->canManageContent($user);
    }

    protected function canManageContent(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
