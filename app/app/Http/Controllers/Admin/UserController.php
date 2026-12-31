<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Daftar akun pengguna (khusus admin) dengan paginasi.
     */
    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            ->orderBy('name')
            ->paginate((int) config('portal.pagination.admin'))
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }

    /**
     * Form tambah akun pengguna.
     */
    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('admin.users.create', [
            'roleOptions' => $this->roleOptions(),
        ]);
    }

    /**
     * Simpan akun pengguna baru. Password di-hash otomatis oleh cast model.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $data = $request->validated();

        User::query()->create($data);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Form edit akun pengguna.
     */
    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return view('admin.users.edit', [
            'user' => $user,
            'roleOptions' => $this->roleOptions(),
        ]);
    }

    /**
     * Perbarui akun pengguna. Password yang dikosongkan tidak diubah.
     * Admin terakhir tidak boleh diturunkan menjadi editor.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $data = $request->validated();

        if (! filled($data['password'] ?? null)) {
            unset($data['password']);
        }

        DB::transaction(function () use ($data, $user): void {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());

            $requestedRole = (string) ($data['role'] ?? $lockedUser->role?->value);

            if (
                $lockedUser->isAdmin()
                && $requestedRole !== UserRole::Admin->value
                && ! $this->hasAnotherAdmin($lockedUser)
            ) {
                throw ValidationException::withMessages([
                    'role' => 'Minimal harus ada satu akun admin di portal. Peran admin terakhir tidak dapat diturunkan.',
                ]);
            }

            $lockedUser->update($data);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Hapus akun pengguna. Akun sendiri dan admin terakhir tidak dapat dihapus.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        $result = DB::transaction(function () use ($request, $user): string {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());
            $currentUser = $request->user();

            if ($currentUser instanceof User && (int) $currentUser->getKey() === (int) $lockedUser->getKey()) {
                return 'self';
            }

            if ($lockedUser->isAdmin() && ! $this->hasAnotherAdmin($lockedUser)) {
                return 'last_admin';
            }

            $lockedUser->delete();

            return 'deleted';
        });

        if ($result === 'self') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang Anda gunakan.');
        }

        if ($result === 'last_admin') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Minimal harus ada satu akun admin di portal. Akun admin terakhir tidak dapat dihapus.');
        }

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna berhasil dihapus.');
    }

    /**
     * Memeriksa apakah masih ada akun admin lain selain pengguna target.
     */
    private function hasAnotherAdmin(User $user): bool
    {
        return User::query()
            ->where('role', UserRole::Admin->value)
            ->lockForUpdate()
            ->get(['id'])
            ->contains(fn (User $admin): bool => (int) $admin->getKey() !== (int) $user->getKey());
    }

    /**
     * @return array<string, string>
     */
    private function roleOptions(): array
    {
        return collect(UserRole::cases())
            ->mapWithKeys(fn (UserRole $role): array => [$role->value => $role->label()])
            ->all();
    }
}
