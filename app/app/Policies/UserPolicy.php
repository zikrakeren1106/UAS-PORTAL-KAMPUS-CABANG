<?php

namespace App\Policies;

use App\Models\User;

/**
 * Manajemen akun pengguna hanya boleh dilakukan oleh admin. Editor tidak
 * memiliki akses ke modul ini dan harus menerima HTTP 403.
 */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, User $account): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, User $account): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, User $account): bool
    {
        return $user->isAdmin();
    }
}
