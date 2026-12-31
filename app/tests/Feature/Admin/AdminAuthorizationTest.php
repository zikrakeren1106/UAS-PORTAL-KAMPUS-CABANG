<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Announcement;
use App\Models\Branch;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_mengakses_manajemen_pengguna_dan_melihat_daftar_akun(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Utama',
            'email' => 'admin.utama@kampuscabang.ac.id',
        ]);
        User::factory()->editor()->create([
            'name' => 'Editor Konten',
            'email' => 'editor.konten@kampuscabang.ac.id',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertOk();
        $response->assertSee('Manajemen Pengguna');
        $response->assertSee('Khusus Admin');
        $response->assertSee('Admin Utama');
        $response->assertSee('admin.utama@kampuscabang.ac.id');
        $response->assertSee('Editor Konten');
        $response->assertSee('editor.konten@kampuscabang.ac.id');
        $response->assertSee('name="_token"', false);
    }

    public function test_editor_menerima_http_403_saat_mengakses_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)->get(route('admin.users.index'));

        $response->assertStatus(403);
        $response->assertForbidden();
    }

    public function test_daftar_pengguna_dipaginasi_sepuluh_akun_per_halaman(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'ZZ Admin Penguji',
            'email' => 'zz.admin.penguji@kampuscabang.ac.id',
        ]);

        foreach (range(1, 11) as $nomor) {
            User::factory()->editor()->create([
                'name' => sprintf('Pengguna Uji %02d', $nomor),
                'email' => sprintf('pengguna.uji.%02d@kampuscabang.ac.id', $nomor),
            ]);
        }

        $halamanPertama = $this->actingAs($admin)->get(route('admin.users.index'));

        $halamanPertama->assertOk();
        $halamanPertama->assertSee('Pengguna Uji 01');
        $halamanPertama->assertSee('Pengguna Uji 10');
        $halamanPertama->assertDontSee('Pengguna Uji 11');
        // Nama admin tampil di header, tetapi akunnya belum masuk halaman pertama tabel.
        $halamanPertama->assertDontSee('zz.admin.penguji@kampuscabang.ac.id');
        $halamanPertama->assertSee('Navigasi halaman daftar pengguna');

        $halamanKedua = $this->actingAs($admin)->get(route('admin.users.index', ['page' => 2]));

        $halamanKedua->assertOk();
        $halamanKedua->assertSee('Pengguna Uji 11');
        $halamanKedua->assertSee('ZZ Admin Penguji');
        $halamanKedua->assertSee('zz.admin.penguji@kampuscabang.ac.id');
        $halamanKedua->assertDontSee('Pengguna Uji 01');
    }

    /**
     * @return array<string, array{0: class-string}>
     */
    public static function contentModelProvider(): array
    {
        return [
            'profil kampus' => [Branch::class],
            'galeri kegiatan' => [GalleryItem::class],
            'berita' => [News::class],
            'pengumuman' => [Announcement::class],
            'program studi' => [StudyProgram::class],
            'fasilitas' => [Facility::class],
        ];
    }

    /**
     * @param  class-string  $kelasModel
     */
    #[DataProvider('contentModelProvider')]
    public function test_admin_dan_editor_memiliki_izin_penuh_pada_modul_konten(string $kelasModel): void
    {
        $contohModel = new $kelasModel;
        $pengguna = [
            'admin' => User::factory()->make(['role' => UserRole::Admin]),
            'editor' => User::factory()->make(['role' => UserRole::Editor]),
        ];

        foreach ($pengguna as $peran => $akun) {
            $gate = Gate::forUser($akun);

            $this->assertTrue($gate->allows('viewAny', $kelasModel), "Peran {$peran} harus diizinkan melihat daftar {$kelasModel}.");
            $this->assertTrue($gate->allows('create', $kelasModel), "Peran {$peran} harus diizinkan membuat {$kelasModel}.");
            $this->assertTrue($gate->allows('view', $contohModel), "Peran {$peran} harus diizinkan melihat detail {$kelasModel}.");
            $this->assertTrue($gate->allows('update', $contohModel), "Peran {$peran} harus diizinkan mengubah {$kelasModel}.");
            $this->assertTrue($gate->allows('delete', $contohModel), "Peran {$peran} harus diizinkan menghapus {$kelasModel}.");
        }
    }

    public function test_admin_diizinkan_menjalankan_seluruh_aksi_manajemen_pengguna(): void
    {
        $admin = User::factory()->admin()->make();
        $target = User::factory()->editor()->make();
        $gate = Gate::forUser($admin);

        $this->assertTrue($gate->allows('viewAny', User::class));
        $this->assertTrue($gate->allows('create', User::class));
        $this->assertTrue($gate->allows('view', $target));
        $this->assertTrue($gate->allows('update', $target));
        $this->assertTrue($gate->allows('delete', $target));
    }

    public function test_editor_ditolak_pada_seluruh_aksi_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->make();
        $target = User::factory()->admin()->make();
        $gate = Gate::forUser($editor);

        $this->assertFalse($gate->allows('viewAny', User::class));
        $this->assertFalse($gate->allows('create', User::class));
        $this->assertFalse($gate->allows('view', $target));
        $this->assertFalse($gate->allows('update', $target));
        $this->assertFalse($gate->allows('delete', $target));
    }
}
