<?php

namespace Tests\Feature\Admin;

use App\Models\Branch;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Admin\Concerns\AdminContentTestHelpers;
use Tests\TestCase;

class StudyProgramCrudTest extends TestCase
{
    use AdminContentTestHelpers, RefreshDatabase;

    public function test_editor_dapat_membuat_program_studi_dengan_flag_dan_slug_otomatis(): void
    {
        $editor = $this->makeEditor();
        $mainBranch = $this->makeMainBranch();
        $otherBranch = Branch::factory()->create();

        $response = $this->actingAs($editor)->post(route('admin.programs.store'), $this->validProgramPayload([
            'name' => 'Teknik Informatika Terapan',
            'branch_id' => $otherBranch->id,
            'author_id' => $otherBranch->id + 999,
            'is_published' => '0',
            'is_placeholder' => '1',
        ]));

        $response->assertRedirect(route('admin.programs.index'));
        $response->assertSessionHas('status', 'Program studi berhasil ditambahkan.');
        $response->assertSessionHasNoErrors();

        $program = StudyProgram::query()->sole();

        $this->assertSame($mainBranch->id, $program->branch_id);
        $this->assertSame($editor->id, $program->author_id);
        $this->assertSame('teknik-informatika-terapan', $program->slug);
        $this->assertSame('S1', $program->degree);
        $this->assertSame('Unggul', $program->accreditation);
        $this->assertSame(2, $program->sort_order);
        $this->assertFalse($program->is_published);
        $this->assertTrue($program->is_placeholder);
    }

    public function test_program_studi_tanpa_flag_status_menggunakan_default_terbit_dan_bukan_contoh(): void
    {
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        $payload = $this->validProgramPayload();
        unset($payload['is_published'], $payload['is_placeholder']);

        $this->actingAs($admin)
            ->post(route('admin.programs.store'), $payload)
            ->assertSessionHasNoErrors();

        $program = StudyProgram::query()->sole();
        $this->assertTrue($program->is_published);
        $this->assertFalse($program->is_placeholder);
    }

    public function test_validasi_program_studi_menolak_data_tidak_valid(): void
    {
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        $this->actingAs($admin)
            ->post(route('admin.programs.store'), [])
            ->assertSessionHasErrors([
                'name',
                'degree',
                'accreditation',
                'description',
                'sort_order',
            ]);

        $this->assertSame(0, StudyProgram::query()->count());

        $this->actingAs($admin)
            ->post(route('admin.programs.store'), $this->validProgramPayload([
                'degree' => 'S3',
                'sort_order' => -5,
                'accreditation' => '',
                'description' => '',
            ]))
            ->assertSessionHasErrors(['degree', 'sort_order', 'accreditation', 'description']);

        $this->assertSame(0, StudyProgram::query()->count());
    }

    public function test_slug_program_studi_manual_divalidasi_unik_dan_slug_kosong_dibuat_unik_otomatis(): void
    {
        $admin = $this->makeAdmin();
        $this->makeMainBranch();

        $this->actingAs($admin)->post(route('admin.programs.store'), $this->validProgramPayload([
            'name' => 'Sistem Informasi',
            'slug' => 'Sistem Informasi',
        ]))->assertSessionHasNoErrors();

        $pertama = StudyProgram::query()->sole();
        $this->assertSame('sistem-informasi', $pertama->slug);

        $this->actingAs($admin)->post(route('admin.programs.store'), $this->validProgramPayload([
            'name' => 'Sistem Informasi',
            'slug' => '',
        ]))->assertSessionHasNoErrors();

        $kedua = StudyProgram::query()->where('slug', 'sistem-informasi-2')->sole();
        $this->assertSame('Sistem Informasi', $kedua->name);

        $this->actingAs($admin)
            ->post(route('admin.programs.store'), $this->validProgramPayload([
                'name' => 'Program Studi Lain',
                'slug' => 'sistem-informasi',
            ]))
            ->assertSessionHasErrors('slug');

        $this->assertSame(2, StudyProgram::query()->count());

        $this->actingAs($admin)
            ->put(route('admin.programs.update', $pertama), $this->validProgramPayload([
                'name' => 'Sistem Informasi Diperbarui',
                'slug' => 'sistem-informasi',
            ]))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->put(route('admin.programs.update', $pertama), $this->validProgramPayload([
                'name' => 'Sistem Informasi Diperbarui',
                'slug' => 'sistem-informasi-2',
            ]))
            ->assertSessionHasErrors('slug');

        $this->assertSame('sistem-informasi', $pertama->fresh()->slug);
    }

    public function test_update_dan_hapus_program_studi_termasuk_perubahan_flag(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();

        $program = StudyProgram::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'name' => 'Manajemen Awal',
            'slug' => 'manajemen-awal',
            'degree' => 'S1',
            'sort_order' => 5,
            'is_published' => true,
            'is_placeholder' => false,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.programs.update', $program), $this->validProgramPayload([
            'name' => 'Manajemen Bisnis Digital',
            'slug' => 'manajemen-awal',
            'degree' => 'D4',
            'accreditation' => 'Baik Sekali',
            'description' => 'Deskripsi program studi yang sudah diperbarui.',
            'sort_order' => 1,
            'is_published' => '0',
            'is_placeholder' => '1',
        ]));

        $response->assertRedirect(route('admin.programs.index'));
        $response->assertSessionHas('status', 'Program studi berhasil diperbarui.');
        $response->assertSessionHasNoErrors();

        $program->refresh();

        $this->assertSame('Manajemen Bisnis Digital', $program->name);
        $this->assertSame('manajemen-awal', $program->slug);
        $this->assertSame('D4', $program->degree);
        $this->assertSame('Baik Sekali', $program->accreditation);
        $this->assertSame('Deskripsi program studi yang sudah diperbarui.', $program->description);
        $this->assertSame(1, $program->sort_order);
        $this->assertFalse($program->is_published);
        $this->assertTrue($program->is_placeholder);

        $this->actingAs($admin)
            ->delete(route('admin.programs.destroy', $program))
            ->assertRedirect(route('admin.programs.index'))
            ->assertSessionHas('status', 'Program studi berhasil dihapus.');

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
    }

    public function test_hanya_program_studi_cabang_utama_yang_tampil_dan_program_studi_cabang_lain_404(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch(['name' => 'Kampus Utama']);
        $otherBranch = Branch::factory()->create(['name' => 'Kampus Lain']);

        $programUtama = StudyProgram::factory()->create([
            'branch_id' => $mainBranch->id,
            'author_id' => $admin->id,
            'name' => 'Prodi Cabang Utama',
        ]);
        $programLain = StudyProgram::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $admin->id,
            'name' => 'Prodi Cabang Lain',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.programs.index'))
            ->assertOk()
            ->assertSee('Prodi Cabang Utama')
            ->assertSee('Cabang utama aktif:')
            ->assertSee('Kampus Utama')
            ->assertDontSee('Prodi Cabang Lain');

        $this->actingAs($admin)
            ->get(route('admin.programs.edit', $programUtama))
            ->assertOk()
            ->assertSee('Prodi Cabang Utama');

        $this->actingAs($admin)->get(route('admin.programs.edit', $programLain))->assertNotFound();
        $this->actingAs($admin)->put(route('admin.programs.update', $programLain), $this->validProgramPayload())->assertNotFound();
        $this->actingAs($admin)->delete(route('admin.programs.destroy', $programLain))->assertNotFound();

        $this->assertDatabaseHas('study_programs', ['id' => $programLain->id, 'name' => 'Prodi Cabang Lain']);
    }

    public function test_daftar_program_studi_dipaginasi_sepuluh_per_halaman_dan_menampilkan_penanda_status(): void
    {
        $admin = $this->makeAdmin();
        $mainBranch = $this->makeMainBranch();
        $otherBranch = Branch::factory()->create();

        foreach (range(1, 11) as $nomor) {
            StudyProgram::factory()->create([
                'branch_id' => $mainBranch->id,
                'author_id' => $admin->id,
                'name' => sprintf('Prodi Uji %02d', $nomor),
                'sort_order' => $nomor,
                'is_published' => $nomor !== 10,
                'is_placeholder' => $nomor === 9,
            ]);
        }

        StudyProgram::factory()->create([
            'branch_id' => $otherBranch->id,
            'author_id' => $admin->id,
            'name' => 'Prodi Cabang Lain',
            'sort_order' => 0,
        ]);

        $halamanPertama = $this->actingAs($admin)->get(route('admin.programs.index'));

        $halamanPertama->assertOk();
        $halamanPertama->assertSee('Prodi Uji 01');
        $halamanPertama->assertSee('Prodi Uji 10');
        $halamanPertama->assertDontSee('Prodi Uji 11');
        $halamanPertama->assertDontSee('Prodi Cabang Lain');
        $halamanPertama->assertSee('Draf');
        $halamanPertama->assertSee('Terbit');
        $halamanPertama->assertSee('Contoh');
        $halamanPertama->assertSee('Navigasi halaman daftar program studi');

        $halamanKedua = $this->actingAs($admin)->get(route('admin.programs.index', ['page' => 2]));

        $halamanKedua->assertOk();
        $halamanKedua->assertSee('Prodi Uji 11');
        $halamanKedua->assertDontSee('Prodi Uji 01');
        $halamanKedua->assertDontSee('Prodi Cabang Lain');
    }
}
