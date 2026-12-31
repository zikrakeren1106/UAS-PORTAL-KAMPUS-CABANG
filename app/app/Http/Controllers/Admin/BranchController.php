<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BranchRequest;
use App\Models\Branch;
use App\Support\AdminImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class BranchController extends Controller
{
    public function __construct(private readonly AdminImageStorage $images) {}

    public function index(): View
    {
        $this->authorize('viewAny', Branch::class);

        $branches = Branch::query()
            ->withCount(['news', 'announcements', 'galleryItems', 'studyPrograms', 'facilities'])
            ->orderByDesc('is_main')
            ->orderBy('name')
            ->paginate((int) config('portal.pagination.admin'))
            ->withQueryString();

        return view('admin.branches.index', [
            'branches' => $branches,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Branch::class);

        return view('admin.branches.create');
    }

    public function store(BranchRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $newFiles = [];

        try {
            $data = Arr::except($validated, [
                'hero_image',
                'remove_hero_image',
                'history_present',
                'missions_present',
                'leaders_present',
            ]);

            $data['hero_image'] = null;

            if ($request->hasFile('hero_image')) {
                $file = $request->file('hero_image');

                if ($file instanceof UploadedFile) {
                    $heroImage = $this->images->store($file, 'branches/hero');
                    $newFiles[] = $heroImage;
                    $data['hero_image'] = $heroImage;
                }
            }

            $data['history'] = $validated['history'] ?? [];
            $data['missions'] = $validated['missions'] ?? [];
            $data['leaders'] = $this->prepareLeaders($validated['leaders'] ?? [], [], $newFiles);

            DB::transaction(function () use ($data): void {
                $data['is_main'] = Branch::query()->exists() ? null : true;
                Branch::query()->create($data);
            });
        } catch (Throwable $exception) {
            $this->deleteFiles($newFiles);

            throw $exception;
        }

        return redirect()
            ->route('admin.branches.index')
            ->with('status', 'Profil cabang berhasil ditambahkan.');
    }

    public function edit(Branch $branch): View
    {
        $this->authorize('update', $branch);

        return view('admin.branches.edit', [
            'branch' => $branch,
        ]);
    }

    public function update(BranchRequest $request, Branch $branch): RedirectResponse
    {
        $validated = $request->validated();
        $newFiles = [];
        $oldHeroImage = $branch->hero_image;
        $oldLeaderImages = $this->leaderImages($branch->leaders ?? []);
        $finalHeroImage = $oldHeroImage;
        $finalLeaderImages = $oldLeaderImages;

        try {
            $data = Arr::except($validated, [
                'hero_image',
                'remove_hero_image',
                'history_present',
                'missions_present',
                'leaders_present',
            ]);

            if ($request->hasFile('hero_image')) {
                $file = $request->file('hero_image');

                if ($file instanceof UploadedFile) {
                    $heroImage = $this->images->store($file, 'branches/hero');
                    $newFiles[] = $heroImage;
                    $data['hero_image'] = $heroImage;
                    $finalHeroImage = $heroImage;
                }
            } elseif ($request->boolean('remove_hero_image')) {
                $data['hero_image'] = null;
                $finalHeroImage = null;
            }

            foreach (['history', 'missions'] as $field) {
                if (array_key_exists($field, $validated)) {
                    $data[$field] = $validated[$field];
                }
            }

            if (array_key_exists('leaders', $validated)) {
                $leaders = $this->prepareLeaders($validated['leaders'], $branch->leaders ?? [], $newFiles);
                $data['leaders'] = $leaders;
                $finalLeaderImages = $this->leaderImages($leaders);
            }

            DB::transaction(function () use ($branch, $data): void {
                $branch->update($data);
            });
        } catch (Throwable $exception) {
            $this->deleteFiles($newFiles);

            throw $exception;
        }

        $oldFiles = array_diff($oldLeaderImages, $finalLeaderImages);

        if ($oldHeroImage !== $finalHeroImage) {
            $oldFiles[] = $oldHeroImage;
        }

        $this->deleteFiles($oldFiles);

        return redirect()
            ->route('admin.branches.index')
            ->with('status', 'Profil cabang berhasil diperbarui.');
    }

    public function destroy(Branch $branch): RedirectResponse
    {
        $this->authorize('delete', $branch);

        $result = DB::transaction(function () use ($branch): string {
            $lockedBranch = Branch::query()->lockForUpdate()->findOrFail($branch->getKey());

            if ($lockedBranch->isMain()) {
                return 'main';
            }

            if ($this->branchHasContent($lockedBranch)) {
                return 'content';
            }

            $lockedBranch->delete();

            return 'deleted';
        });

        if ($result === 'main') {
            return redirect()
                ->route('admin.branches.index')
                ->with('error', 'Cabang utama tidak dapat dihapus. Tetapkan cabang utama pengganti terlebih dahulu.');
        }

        if ($result === 'content') {
            return redirect()
                ->route('admin.branches.index')
                ->with('error', 'Cabang masih memiliki data konten. Tangani atau hapus seluruh konten cabang tersebut terlebih dahulu sebelum menghapus cabang.');
        }

        return redirect()
            ->route('admin.branches.index')
            ->with('status', 'Cabang berhasil dihapus.');
    }

    public function promote(Branch $branch): RedirectResponse
    {
        $this->authorize('update', $branch);

        $alreadyMain = DB::transaction(function () use ($branch): bool {
            $target = Branch::query()->lockForUpdate()->findOrFail($branch->getKey());

            if ($target->isMain()) {
                return true;
            }

            Branch::query()
                ->where('is_main', true)
                ->whereKeyNot($target->getKey())
                ->update(['is_main' => null]);

            $target->is_main = true;
            $target->save();

            return false;
        });

        return redirect()
            ->route('admin.branches.index')
            ->with('status', $alreadyMain
                ? 'Cabang ini sudah menjadi cabang utama.'
                : 'Cabang '.$branch->name.' berhasil dijadikan cabang utama.');
    }

    private function branchHasContent(Branch $branch): bool
    {
        return $branch->news()->exists()
            || $branch->announcements()->exists()
            || $branch->galleryItems()->exists()
            || $branch->studyPrograms()->exists()
            || $branch->facilities()->exists();
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @param  array<int, array<string, mixed>>  $existingLeaders
     * @param  array<int, string>  $newFiles
     * @return array<int, array<string, mixed>>
     */
    private function prepareLeaders(array $rows, array $existingLeaders, array &$newFiles): array
    {
        $existingImages = $this->leaderImages($existingLeaders);
        $prepared = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $candidate = $row['existing_image'] ?? null;
            $image = is_string($candidate) && in_array($candidate, $existingImages, true)
                ? $candidate
                : null;

            $upload = $row['image'] ?? null;

            if ($upload instanceof UploadedFile) {
                $stored = $this->images->store($upload, 'branches/leaders');
                $newFiles[] = $stored;
                $image = $stored;
            } elseif (($row['remove_image'] ?? false) === true) {
                $image = null;
            }

            $prepared[] = [
                'name' => (string) ($row['name'] ?? ''),
                'role' => (string) ($row['role'] ?? ''),
                'description' => (string) ($row['description'] ?? ''),
                'image' => $image,
                'featured' => (bool) ($row['featured'] ?? false),
                'is_placeholder' => (bool) ($row['is_placeholder'] ?? false),
            ];
        }

        return $prepared;
    }

    /**
     * @param  array<int, mixed>|null  $leaders
     * @return array<int, string>
     */
    private function leaderImages(?array $leaders): array
    {
        return collect($leaders ?? [])
            ->pluck('image')
            ->filter(fn (mixed $image): bool => is_string($image) && $image !== '')
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param  array<int, string|null>  $paths
     */
    private function deleteFiles(array $paths): void
    {
        $uniquePaths = collect($paths)
            ->filter(fn (mixed $path): bool => is_string($path) && $path !== '')
            ->unique();

        foreach ($uniquePaths as $path) {
            $this->images->delete($path);
        }
    }
}
