<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithMainBranch;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    use InteractsWithMainBranch;

    public function index(): View
    {
        $this->authorize('viewAny', StudyProgram::class);

        $programs = $this->scopeContentToMainBranch(StudyProgram::query())
            ->ordered()
            ->paginate((int) config('portal.pagination.admin'))
            ->withQueryString();

        return view('admin.programs.index', [
            'programs' => $programs,
            'mainBranch' => $this->mainBranch(),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        $this->authorize('create', StudyProgram::class);

        $mainBranch = $this->mainBranch();

        if (! $mainBranch) {
            return $this->redirectToCreateBranch();
        }

        return view('admin.programs.create', [
            'mainBranch' => $mainBranch,
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $mainBranch = $this->mainBranch();

        if (! $mainBranch) {
            return $this->redirectToCreateBranch();
        }

        $data = $request->validated();
        $data['branch_id'] = $mainBranch->getKey();
        $data['author_id'] = $request->user()?->getKey();
        $data['is_published'] = $data['is_published'] ?? true;
        $data['is_placeholder'] = $data['is_placeholder'] ?? false;

        if (array_key_exists('slug', $data)) {
            $data['slug'] = filled($data['slug']) ? $data['slug'] : null;
        }

        DB::transaction(function () use ($data): void {
            StudyProgram::query()->create($data);
        });

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $program): View
    {
        $this->authorize('update', $program);
        $this->ensureContentBelongsToMainBranch($program);

        return view('admin.programs.edit', [
            'program' => $program,
            'mainBranch' => $this->mainBranch(),
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $program): RedirectResponse
    {
        $this->ensureContentBelongsToMainBranch($program);

        $data = $request->validated();

        if (array_key_exists('slug', $data)) {
            $data['slug'] = filled($data['slug']) ? $data['slug'] : null;
        }

        DB::transaction(function () use ($program, $data): void {
            $program->update($data);
        });

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $program): RedirectResponse
    {
        $this->authorize('delete', $program);
        $this->ensureContentBelongsToMainBranch($program);

        DB::transaction(function () use ($program): void {
            $program->delete();
        });

        return redirect()
            ->route('admin.programs.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }

    private function redirectToCreateBranch(): RedirectResponse
    {
        return redirect()
            ->route('admin.branches.create')
            ->with('error', 'Buat profil cabang terlebih dahulu sebelum menambahkan program studi.');
    }
}
