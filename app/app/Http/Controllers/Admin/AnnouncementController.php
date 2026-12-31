<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithMainBranch;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    use InteractsWithMainBranch;

    public function index(): View
    {
        $this->authorize('viewAny', Announcement::class);

        $announcements = $this->scopeContentToMainBranch(Announcement::query())
            ->latestFirst()
            ->paginate((int) config('portal.pagination.admin'))
            ->withQueryString();

        return view('admin.announcements.index', [
            'announcements' => $announcements,
            'mainBranch' => $this->mainBranch(),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        $this->authorize('create', Announcement::class);

        $mainBranch = $this->mainBranch();

        if (! $mainBranch) {
            return $this->redirectToCreateBranch();
        }

        return view('admin.announcements.create', [
            'mainBranch' => $mainBranch,
        ]);
    }

    public function store(AnnouncementRequest $request): RedirectResponse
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
            Announcement::query()->create($data);
        });

        return redirect()
            ->route('admin.announcements.index')
            ->with('status', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        $this->authorize('update', $announcement);
        $this->ensureContentBelongsToMainBranch($announcement);

        return view('admin.announcements.edit', [
            'announcement' => $announcement,
            'mainBranch' => $this->mainBranch(),
        ]);
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $this->ensureContentBelongsToMainBranch($announcement);

        $data = $request->validated();

        if (array_key_exists('slug', $data)) {
            $data['slug'] = filled($data['slug']) ? $data['slug'] : null;
        }

        DB::transaction(function () use ($announcement, $data): void {
            $announcement->update($data);
        });

        return redirect()
            ->route('admin.announcements.index')
            ->with('status', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $this->authorize('delete', $announcement);
        $this->ensureContentBelongsToMainBranch($announcement);

        DB::transaction(function () use ($announcement): void {
            $announcement->delete();
        });

        return redirect()
            ->route('admin.announcements.index')
            ->with('status', 'Pengumuman berhasil dihapus.');
    }

    private function redirectToCreateBranch(): RedirectResponse
    {
        return redirect()
            ->route('admin.branches.create')
            ->with('error', 'Buat profil cabang terlebih dahulu sebelum menambahkan pengumuman.');
    }
}
