<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Membuat akun demo admin & editor dari konfigurasi .env lokal.
     *
     * Password tidak pernah memiliki nilai default di kode. Bila environment
     * variable wajib belum diisi, seeder gagal cepat sebelum membuat akun apa
     * pun sehingga tidak ada akun dengan password kosong/lemah.
     */
    public function run(): void
    {
        $admin = config('portal.seed.admin', []);
        $editor = config('portal.seed.editor', []);

        $required = [
            'SEED_ADMIN_EMAIL' => $admin['email'] ?? null,
            'SEED_ADMIN_PASSWORD' => $admin['password'] ?? null,
            'SEED_EDITOR_EMAIL' => $editor['email'] ?? null,
            'SEED_EDITOR_PASSWORD' => $editor['password'] ?? null,
        ];

        $missing = array_keys(array_filter(
            $required,
            static fn (mixed $value): bool => blank($value)
        ));

        if ($missing !== []) {
            throw new RuntimeException(
                'UserSeeder gagal: konfigurasi akun demo belum lengkap. '
                .'Isi '.implode(', ', $missing).' di .env lokal (lihat .env.example), '
                .'lalu jalankan ulang seeder. Tidak ada akun yang dibuat.'
            );
        }

        $this->upsertUser(
            $admin['email'],
            $admin['name'] ?? 'Administrator Kampus',
            UserRole::Admin,
            $admin['password']
        );

        $this->upsertUser(
            $editor['email'],
            $editor['name'] ?? 'Editor Kampus',
            UserRole::Editor,
            $editor['password']
        );
    }

    /**
     * Membuat atau menyinkronkan akun demo. forceFill dipakai karena
     * email_verified_at tidak termasuk atribut #[Fillable] pada model User;
     * password tetap di-hash otomatis oleh cast "hashed".
     */
    private function upsertUser(string $email, string $name, UserRole $role, string $password): void
    {
        $user = User::query()->firstOrNew(['email' => $email]);

        $user->forceFill([
            'email' => $email,
            'name' => $name,
            'role' => $role,
            'email_verified_at' => now(),
            'password' => $password,
        ])->save();
    }
}
