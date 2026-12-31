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
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: UserRole}>
     */
    public static function roleProvider(): array
    {
        return [
            'admin' => [UserRole::Admin],
            'editor' => [UserRole::Editor],
        ];
    }

    public function test_tamu_tidak_dapat_mengakses_area_admin_dan_diarahkan_ke_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    #[DataProvider('roleProvider')]
    public function test_admin_dan_editor_dapat_mengakses_dashboard(UserRole $role): void
    {
        $pengguna = User::factory()->create([
            'name' => 'Pengguna Dashboard',
            'role' => $role,
        ]);

        $response = $this->actingAs($pengguna)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Admin');
        $response->assertSee('Selamat datang di Dashboard Admin');
        $response->assertSee('Pengguna Dashboard');
        $response->assertSee('Peran: '.$role->label());
        $response->assertSee('Lihat Portal Publik');
        $response->assertSee('id="konten-admin"', false);
        $response->assertSee('name="_token"', false);
    }

    #[DataProvider('roleProvider')]
    public function test_login_mengarahkan_pengguna_ke_dashboard_yang_dapat_diakses(UserRole $role): void
    {
        $pengguna = User::factory()->create([
            'name' => 'Pengguna Login Dashboard',
            'email' => 'login.dashboard.'.$role->value.'@kampuscabang.ac.id',
            'password' => 'Rahasia-Uji-123!',
            'role' => $role,
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $pengguna->email,
            'password' => 'Rahasia-Uji-123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHasNoErrors();
        $this->assertAuthenticatedAs($pengguna);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Selamat datang di Dashboard Admin')
            ->assertSee('Pengguna Login Dashboard');
    }

    public function test_admin_melihat_statistik_dan_konten_terbaru_dari_database(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Penguji']);
        $editor = User::factory()->editor()->create(['name' => 'Editor Penguji']);
        $cabang = Branch::factory()->main()->create();

        News::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => $admin->id,
            'title' => 'Berita Terbaru Dashboard',
            'published_at' => '2026-12-20',
            'is_published' => true,
        ]);
        News::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => $admin->id,
            'title' => 'Berita Draf Dashboard',
            'published_at' => '2026-12-18',
            'is_published' => false,
        ]);
        News::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => $editor->id,
            'title' => 'Berita Dashboard Kedua',
            'published_at' => '2026-12-15',
            'is_published' => true,
        ]);

        Announcement::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => $admin->id,
            'title' => 'Pengumuman Aktif Dashboard',
            'published_at' => '2026-12-19',
            'is_published' => true,
        ]);
        Announcement::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => $admin->id,
            'title' => 'Pengumuman Draf Dashboard',
            'published_at' => '2026-12-17',
            'is_published' => false,
        ]);

        GalleryItem::factory()->count(2)->create([
            'branch_id' => $cabang->id,
            'author_id' => $admin->id,
        ]);
        StudyProgram::factory()->count(3)->create([
            'branch_id' => $cabang->id,
            'author_id' => $admin->id,
        ]);
        Facility::factory()->create([
            'branch_id' => $cabang->id,
            'author_id' => $admin->id,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHas('stats', function (array $stats): bool {
            return $stats['news_total'] === 3
                && $stats['news_published'] === 2
                && $stats['news_draft'] === 1
                && $stats['announcements_total'] === 2
                && $stats['announcements_published'] === 1
                && $stats['announcements_draft'] === 1
                && $stats['gallery_total'] === 2
                && $stats['programs_total'] === 3
                && $stats['gallery_and_programs'] === 5
                && $stats['facilities_total'] === 1
                && $stats['branches_total'] === 1
                && $stats['users_total'] === 2;
        });
        $response->assertViewHas('latestNews', fn ($berita): bool => $berita->count() === 3);
        $response->assertViewHas('latestAnnouncements', fn ($pengumuman): bool => $pengumuman->count() === 2);

        $response->assertSeeInOrder([
            'Berita Terbaru Dashboard',
            'Berita Draf Dashboard',
            'Berita Dashboard Kedua',
        ]);
        $response->assertSeeInOrder([
            'Pengumuman Aktif Dashboard',
            'Pengumuman Draf Dashboard',
        ]);
        $response->assertSee('id="stat-total-berita"', false);
        $response->assertSee('id="stat-pengumuman-aktif"', false);
        $response->assertSee('id="stat-galeri-prodi"', false);
        $response->assertSee('id="stat-pengguna"', false);
        $response->assertSee('2 terpublikasi · 1 draf');
        $response->assertSee('2 galeri · 3 prodi');
        $response->assertSee('Terpublikasi');
        $response->assertSee('Draf');
    }

    public function test_dashboard_membatasi_daftar_berita_dan_pengumuman_terbaru(): void
    {
        $admin = User::factory()->admin()->create();
        $cabang = Branch::factory()->main()->create();

        foreach (range(1, 6) as $nomor) {
            News::factory()->create([
                'branch_id' => $cabang->id,
                'author_id' => $admin->id,
                'title' => 'Berita Urut '.$nomor,
                'published_at' => '2026-12-0'.$nomor,
                'is_published' => true,
            ]);
        }

        foreach (range(1, 5) as $nomor) {
            Announcement::factory()->create([
                'branch_id' => $cabang->id,
                'author_id' => $admin->id,
                'title' => 'Pengumuman Urut '.$nomor,
                'published_at' => '2026-12-0'.$nomor,
                'is_published' => true,
            ]);
        }

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHas(
            'latestNews',
            fn ($berita): bool => $berita->count() === 5 && $berita->first()->title === 'Berita Urut 6'
        );
        $response->assertViewHas(
            'latestAnnouncements',
            fn ($pengumuman): bool => $pengumuman->count() === 4 && $pengumuman->first()->title === 'Pengumuman Urut 5'
        );
        $response->assertSee('Berita Urut 6');
        $response->assertDontSee('Berita Urut 1');
        $response->assertSee('Pengumuman Urut 5');
        $response->assertDontSee('Pengumuman Urut 1');
    }

    public function test_dashboard_admin_menampilkan_tautan_dan_statistik_manajemen_pengguna(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->editor()->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Pengguna Terdaftar');
        $response->assertSee('id="stat-pengguna"', false);
        $response->assertSee('Buka Manajemen Pengguna');
        $response->assertSee('href="'.route('admin.users.index').'"', false);
    }

    public function test_dashboard_editor_tidak_menampilkan_menu_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create();
        User::factory()->admin()->create();

        $response = $this->actingAs($editor)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Akses Editor');
        $response->assertSee('id="stat-fasilitas"', false);
        $response->assertDontSee('Pengguna Terdaftar');
        $response->assertDontSee('Buka Manajemen Pengguna');
        $response->assertDontSee('id="stat-pengguna"', false);
        $response->assertDontSee(route('admin.users.index'), false);
        $response->assertDontSee(route('admin.users.index', [], false), false);
    }

    public function test_dashboard_menampilkan_keadaan_kosong_saat_belum_ada_konten(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Belum ada berita');
        $response->assertSee('Belum ada pengumuman');
        $response->assertViewHas('stats', function (array $stats): bool {
            return $stats['news_total'] === 0
                && $stats['announcements_total'] === 0
                && $stats['gallery_total'] === 0
                && $stats['programs_total'] === 0
                && $stats['facilities_total'] === 0
                && $stats['branches_total'] === 0
                && $stats['users_total'] === 1;
        });
    }
}
