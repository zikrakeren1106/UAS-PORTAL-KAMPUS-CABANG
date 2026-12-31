<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Branch;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Feature\Admin\Concerns\AdminContentTestHelpers;
use Tests\TestCase;

class UserCrudTest extends TestCase
{
    use AdminContentTestHelpers, RefreshDatabase;

    public function test_guest_diarahkan_ke_login_untuk_seluruh_route_manajemen_pengguna(): void
    {
        $target = User::factory()->editor()->create();

        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->get(route('admin.users.create'))->assertRedirect(route('login'));
        $this->post(route('admin.users.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.users.edit', $target))->assertRedirect(route('login'));
        $this->put(route('admin.users.update', $target), [])->assertRedirect(route('login'));
        $this->delete(route('admin.users.destroy', $target))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_editor_menerima_http_403_untuk_seluruh_route_manajemen_pengguna(): void
    {
        $editor = $this->makeEditor();
        $target = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.users.store'), [])->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.edit', $target))->assertForbidden();
        $this->actingAs($editor)->put(route('admin.users.update', $target), [])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.users.destroy', $target))->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

    public function test_admin_melihat_tombol_tambah_dan_aksi_pengguna_tanpa_tombol_hapus_untuk_akun_sendiri(): void
    {
        $admin = $this->makeAdmin([
            'name' => 'Admin Utama',
            'email' => 'admin.utama@kampuscabang.ac.id',
        ]);
        $editor = $this->makeEditor([
            'name' => 'Editor Konten',
            'email' => 'editor.konten@kampuscabang.ac.id',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertOk();
        $response->assertSee('Tambah Pengguna');
        $response->assertSee(route('admin.users.create'), false);
        $response->assertSee(route('admin.users.edit', $admin), false);
        $response->assertSee(route('admin.users.edit', $editor), false);
        $response->assertSee('action="'.route('admin.users.destroy', $editor).'"', false);
        $response->assertDontSee('action="'.route('admin.users.destroy', $admin).'"', false);
        $response->assertSee('Akun aktif');
    }

    public function test_admin_dapat_membuka_form_tambah_pengguna(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)->get(route('admin.users.create'));

        $response->assertOk();
        $response->assertSee('Pengguna Baru');
        $response->assertSee('name="name"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="role"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="password_confirmation"', false);
        $response->assertSee('value="admin"', false);
        $response->assertSee('value="editor"', false);
    }

    public function test_admin_dapat_menambahkan_akun_editor_dengan_email_dinormalisasi_dan_password_ter_hash(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => '  Editor Baru  ',
            'email' => '  Editor.Baru@KampusCabang.Ac.Id  ',
            'role' => 'editor',
            'password' => 'Rahasia-Baru-123!',
            'password_confirmation' => 'Rahasia-Baru-123!',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('status', 'Pengguna berhasil ditambahkan.');

        $pengguna = User::query()->where('email', 'editor.baru@kampuscabang.ac.id')->firstOrFail();

        $this->assertSame('Editor Baru', $pengguna->name);
        $this->assertSame(UserRole::Editor, $pengguna->role);
        $this->assertNotSame('Rahasia-Baru-123!', $pengguna->password);
        $this->assertTrue(Hash::check('Rahasia-Baru-123!', $pengguna->password));
    }

    public function test_admin_dapat_menambahkan_akun_admin_baru(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Admin Baru',
            'email' => 'admin.baru@kampuscabang.ac.id',
            'role' => 'admin',
            'password' => 'Rahasia-Admin-456!',
            'password_confirmation' => 'Rahasia-Admin-456!',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('status', 'Pengguna berhasil ditambahkan.');

        $pengguna = User::query()->where('email', 'admin.baru@kampuscabang.ac.id')->firstOrFail();

        $this->assertSame(UserRole::Admin, $pengguna->role);
        $this->assertTrue($pengguna->isAdmin());
        $this->assertTrue(Hash::check('Rahasia-Admin-456!', $pengguna->password));
    }

    public function test_validasi_store_menolak_data_tidak_valid_dan_email_duplikat(): void
    {
        $admin = $this->makeAdmin();
        User::factory()->editor()->create(['email' => 'sudah.terdaftar@kampuscabang.ac.id']);
        $jumlahAwal = User::query()->count();

        $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [])
            ->assertRedirect(route('admin.users.create'))
            ->assertSessionHasErrors(['name', 'email', 'role', 'password']);

        $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => str_repeat('a', 151),
                'email' => 'bukan-email',
                'role' => 'superadmin',
                'password' => 'pendek',
                'password_confirmation' => 'berbeda',
            ])
            ->assertRedirect(route('admin.users.create'))
            ->assertSessionHasErrors(['name', 'email', 'role', 'password']);

        $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => 'Pengguna Duplikat',
                'email' => '  SUDAH.TERDAFTAR@KAMPUSCABANG.AC.ID  ',
                'role' => 'editor',
                'password' => 'Rahasia-Baru-123!',
                'password_confirmation' => 'Rahasia-Baru-123!',
            ])
            ->assertRedirect(route('admin.users.create'))
            ->assertSessionHasErrors('email');

        $this->assertSame($jumlahAwal, User::query()->count());
    }

    public function test_password_dan_konfirmasi_tidak_disimpan_di_old_input_saat_validasi_gagal(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => 'Pengguna Gagal',
                'email' => 'pengguna.gagal@kampuscabang.ac.id',
                'role' => 'editor',
                'password' => 'Rahasia-Baru-123!',
                'password_confirmation' => 'Konfirmasi-Berbeda-456!',
            ])
            ->assertRedirect(route('admin.users.create'))
            ->assertSessionHasErrors('password');

        $this->assertSame('Pengguna Gagal', session()->getOldInput('name'));
        $this->assertArrayNotHasKey('password', session()->getOldInput());
        $this->assertArrayNotHasKey('password_confirmation', session()->getOldInput());
    }

    public function test_admin_dapat_membuka_form_edit_dengan_data_pengguna(): void
    {
        $admin = $this->makeAdmin();
        $target = User::factory()->editor()->create([
            'name' => 'Target Edit',
            'email' => 'target.edit@kampuscabang.ac.id',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.edit', $target));

        $response->assertOk();
        $response->assertSee('Edit Pengguna');
        $response->assertSee('value="Target Edit"', false);
        $response->assertSee('value="target.edit@kampuscabang.ac.id"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="password_confirmation"', false);
    }

    public function test_admin_dapat_memperbarui_pengguna_tanpa_mengubah_password(): void
    {
        $admin = $this->makeAdmin();
        $target = User::factory()->editor()->create([
            'name' => 'Editor Lama',
            'email' => 'editor.lama@kampuscabang.ac.id',
            'password' => 'Password-Lama-123!',
        ]);
        $hashLama = $target->password;

        $response = $this->actingAs($admin)->put(route('admin.users.update', $target), [
            'name' => '  Editor Diperbarui  ',
            'email' => '  EDITOR.BARU@KAMPUSCABANG.AC.ID  ',
            'role' => 'admin',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('status', 'Pengguna berhasil diperbarui.');

        $target->refresh();

        $this->assertSame('Editor Diperbarui', $target->name);
        $this->assertSame('editor.baru@kampuscabang.ac.id', $target->email);
        $this->assertSame(UserRole::Admin, $target->role);
        $this->assertSame($hashLama, $target->password);
        $this->assertTrue(Hash::check('Password-Lama-123!', $target->password));
    }

    public function test_admin_dapat_mengganti_password_dan_pengguna_dapat_login_dengan_password_baru(): void
    {
        $admin = $this->makeAdmin();
        $target = User::factory()->editor()->create([
            'email' => 'ganti.password@kampuscabang.ac.id',
            'password' => 'Password-Lama-123!',
        ]);
        $hashLama = $target->password;

        $response = $this->actingAs($admin)->put(route('admin.users.update', $target), [
            'name' => $target->name,
            'email' => $target->email,
            'role' => 'editor',
            'password' => 'Password-Baru-456!',
            'password_confirmation' => 'Password-Baru-456!',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('status', 'Pengguna berhasil diperbarui.');

        $target->refresh();

        $this->assertNotSame($hashLama, $target->password);
        $this->assertTrue(Hash::check('Password-Baru-456!', $target->password));

        $this->post(route('logout'))->assertRedirect(route('login'));

        $gagal = $this->from(route('login'))->post(route('login.store'), [
            'email' => $target->email,
            'password' => 'Password-Lama-123!',
        ]);
        $gagal->assertRedirect(route('login'));
        $gagal->assertSessionHasErrors('email');
        $this->assertGuest();

        $berhasil = $this->post(route('login.store'), [
            'email' => $target->email,
            'password' => 'Password-Baru-456!',
        ]);
        $berhasil->assertRedirect('/admin');
        $this->assertAuthenticatedAs($target);
    }

    public function test_validasi_update_menolak_email_duplikat_role_tidak_valid_dan_password_tidak_cocok(): void
    {
        $admin = $this->makeAdmin();
        User::factory()->editor()->create(['email' => 'sudah.ada@kampuscabang.ac.id']);
        $target = User::factory()->editor()->create([
            'name' => 'Target Validasi',
            'email' => 'target.validasi@kampuscabang.ac.id',
            'password' => 'Password-Lama-123!',
        ]);
        $hashLama = $target->password;

        $this->actingAs($admin)
            ->from(route('admin.users.edit', $target))
            ->put(route('admin.users.update', $target), [
                'name' => '',
                'email' => 'sudah.ada@kampuscabang.ac.id',
                'role' => 'superadmin',
                'password' => 'pendek',
                'password_confirmation' => 'berbeda',
            ])
            ->assertRedirect(route('admin.users.edit', $target))
            ->assertSessionHasErrors(['name', 'email', 'role', 'password']);

        $target->refresh();

        $this->assertSame('Target Validasi', $target->name);
        $this->assertSame('target.validasi@kampuscabang.ac.id', $target->email);
        $this->assertSame(UserRole::Editor, $target->role);
        $this->assertSame($hashLama, $target->password);
    }

    public function test_admin_terakhir_tidak_dapat_menurunkan_perannya_sendiri_menjadi_editor(): void
    {
        $admin = $this->makeAdmin([
            'email' => 'admin.tunggal@kampuscabang.ac.id',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.users.edit', $admin))
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => 'editor',
                'password' => '',
                'password_confirmation' => '',
            ]);

        $response->assertRedirect(route('admin.users.edit', $admin));
        $response->assertSessionHasErrors('role');

        $admin->refresh();

        $this->assertSame(UserRole::Admin, $admin->role);
    }

    public function test_admin_dapat_menurunkan_admin_lain_selama_masih_ada_admin_lain(): void
    {
        $admin = $this->makeAdmin();
        $adminLain = User::factory()->admin()->create([
            'email' => 'admin.lain@kampuscabang.ac.id',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.users.update', $adminLain), [
            'name' => $adminLain->name,
            'email' => $adminLain->email,
            'role' => 'editor',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('status', 'Pengguna berhasil diperbarui.');
        $response->assertSessionHasNoErrors();

        $this->assertSame(UserRole::Editor, $adminLain->fresh()->role);
    }

    public function test_admin_dapat_menghapus_pengguna_lain_dan_konten_yang_dibuatnya_tetap_ada(): void
    {
        $admin = $this->makeAdmin();
        $editor = $this->makeEditor([
            'name' => 'Editor Dihapus',
            'email' => 'editor.hapus@kampuscabang.ac.id',
        ]);
        $cabang = Branch::factory()->main()->create();
        $berita = News::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => $editor->id,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $editor));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('status', 'Pengguna berhasil dihapus.');
        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
        $this->assertDatabaseHas('news', [
            'id' => $berita->id,
            'author_id' => null,
        ]);
    }

    public function test_admin_dapat_menghapus_admin_lain_selama_masih_ada_admin_lain(): void
    {
        $admin = $this->makeAdmin();
        $adminLain = User::factory()->admin()->create([
            'email' => 'admin.dihapus@kampuscabang.ac.id',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $adminLain));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('status', 'Pengguna berhasil dihapus.');
        $this->assertDatabaseMissing('users', ['id' => $adminLain->id]);
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => UserRole::Admin->value]);
    }

    public function test_admin_tidak_dapat_menghapus_akun_sendiri(): void
    {
        $admin = $this->makeAdmin([
            'email' => 'admin.sendiri@kampuscabang.ac.id',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('error', 'Anda tidak dapat menghapus akun yang sedang Anda gunakan.');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
        $this->assertAuthenticatedAs($admin);
    }
}
