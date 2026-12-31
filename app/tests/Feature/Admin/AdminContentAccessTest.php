<?php

namespace Tests\Feature\Admin;

use App\Models\Announcement;
use App\Models\Branch;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Feature\Admin\Concerns\AdminContentTestHelpers;
use Tests\TestCase;

class AdminContentAccessTest extends TestCase
{
    use AdminContentTestHelpers, RefreshDatabase;

    /**
     * @return array<string, array{0: string, 1: class-string}>
     */
    public static function moduleProvider(): array
    {
        return [
            'profil kampus' => ['branches', Branch::class],
            'berita' => ['news', News::class],
            'pengumuman' => ['announcements', Announcement::class],
            'galeri' => ['gallery', GalleryItem::class],
            'program studi' => ['programs', StudyProgram::class],
            'fasilitas' => ['facilities', Facility::class],
        ];
    }

    /**
     * @return array<string, array{0: string, 1: class-string}>
     */
    public static function contentModuleProvider(): array
    {
        $modules = self::moduleProvider();
        unset($modules['profil kampus']);

        return $modules;
    }

    /**
     * @param  class-string  $modelClass
     */
    #[DataProvider('moduleProvider')]
    public function test_guest_diarahkan_ke_login_untuk_semua_route_admin_modul(string $module, string $modelClass): void
    {
        $mainBranch = $this->makeMainBranch();
        $record = $this->createModuleRecord($module, $modelClass, $mainBranch, $this->makeAdmin());

        foreach ([
            route("admin.{$module}.index"),
            route("admin.{$module}.create"),
            route("admin.{$module}.edit", $record),
        ] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }

        $this->post(route("admin.{$module}.store"), [])->assertRedirect(route('login'));
        $this->put(route("admin.{$module}.update", $record), [])->assertRedirect(route('login'));
        $this->delete(route("admin.{$module}.destroy", $record))->assertRedirect(route('login'));
    }

    /**
     * @param  class-string  $modelClass
     */
    #[DataProvider('moduleProvider')]
    public function test_admin_dan_editor_dapat_membuka_halaman_index_create_dan_edit_modul(string $module, string $modelClass): void
    {
        $admin = $this->makeAdmin();
        $editor = $this->makeEditor();
        $mainBranch = $this->makeMainBranch();
        $record = $this->createModuleRecord($module, $modelClass, $mainBranch, $admin);

        foreach (['admin' => $admin, 'editor' => $editor] as $peran => $pengguna) {
            $this->actingAs($pengguna)
                ->get(route("admin.{$module}.index"))
                ->assertOk();

            $this->actingAs($pengguna)
                ->get(route("admin.{$module}.create"))
                ->assertOk();

            $this->actingAs($pengguna)
                ->get(route("admin.{$module}.edit", $record))
                ->assertOk();
        }
    }

    /**
     * @param  class-string  $modelClass
     */
    #[DataProvider('contentModuleProvider')]
    public function test_tanpa_cabang_modul_konten_menampilkan_kondisi_kosong_dan_create_diarahkan_ke_profil_cabang(string $module, string $modelClass): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->get(route("admin.{$module}.index"))
            ->assertOk()
            ->assertSee('Belum ada profil cabang');

        $this->actingAs($admin)
            ->get(route("admin.{$module}.create"))
            ->assertRedirect(route('admin.branches.create'))
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->post(route("admin.{$module}.store"), $this->validPayloadForModule($module))
            ->assertRedirect(route('admin.branches.create'))
            ->assertSessionHas('error');

        $this->assertSame(0, $modelClass::query()->count());
    }

    public function test_navigasi_admin_menampilkan_tautan_semua_modul_konten(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee(route('admin.branches.index'), false);
        $response->assertSee(route('admin.news.index'), false);
        $response->assertSee(route('admin.announcements.index'), false);
        $response->assertSee(route('admin.gallery.index'), false);
        $response->assertSee(route('admin.programs.index'), false);
        $response->assertSee(route('admin.facilities.index'), false);
        $response->assertSee(route('admin.users.index'), false);
        $response->assertDontSee('Segera');
    }

    public function test_navigasi_editor_menampilkan_modul_konten_tanpa_tautan_manajemen_pengguna(): void
    {
        $editor = $this->makeEditor();

        $response = $this->actingAs($editor)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee(route('admin.branches.index'), false);
        $response->assertSee(route('admin.news.index'), false);
        $response->assertSee(route('admin.facilities.index'), false);
        $response->assertDontSee(route('admin.users.index'), false);
    }

    public function test_disk_uploads_mengarah_ke_public_uploads(): void
    {
        $this->assertSame('local', config('filesystems.disks.uploads.driver'));
        $this->assertSame(public_path('uploads'), config('filesystems.disks.uploads.root'));
    }

    /**
     * @param  class-string  $modelClass
     */
    private function createModuleRecord(string $module, string $modelClass, Branch $mainBranch, $author): object
    {
        return match ($module) {
            'branches' => $mainBranch,
            'news' => News::factory()->create(['branch_id' => $mainBranch->id, 'author_id' => $author->id]),
            'announcements' => Announcement::factory()->create(['branch_id' => $mainBranch->id, 'author_id' => $author->id]),
            'gallery' => GalleryItem::factory()->create(['branch_id' => $mainBranch->id, 'author_id' => $author->id]),
            'programs' => StudyProgram::factory()->create(['branch_id' => $mainBranch->id, 'author_id' => $author->id]),
            'facilities' => Facility::factory()->create(['branch_id' => $mainBranch->id, 'author_id' => $author->id]),
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayloadForModule(string $module): array
    {
        return match ($module) {
            'news' => $this->validNewsPayload(),
            'announcements' => $this->validAnnouncementPayload(),
            'gallery' => $this->validGalleryPayload(),
            'programs' => $this->validProgramPayload(),
            'facilities' => $this->validFacilityPayload(),
        };
    }
}
