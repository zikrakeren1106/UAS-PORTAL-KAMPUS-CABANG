<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithMainBranch;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\AdminImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class FacilityController extends Controller
{
    use InteractsWithMainBranch;

    public function __construct(private readonly AdminImageStorage $images) {}

    public function index(): View
    {
        $this->authorize('viewAny', Facility::class);

        $facilities = $this->scopeContentToMainBranch(Facility::query())
            ->ordered()
            ->paginate((int) config('portal.pagination.admin'))
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'mainBranch' => $this->mainBranch(),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        $this->authorize('create', Facility::class);

        $mainBranch = $this->mainBranch();

        if (! $mainBranch) {
            return $this->redirectToCreateBranch();
        }

        return view('admin.facilities.create', [
            'mainBranch' => $mainBranch,
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $mainBranch = $this->mainBranch();

        if (! $mainBranch) {
            return $this->redirectToCreateBranch();
        }

        $data = $request->safe()->except(['image', 'remove_image']);
        $newImage = null;

        try {
            if ($request->hasFile('image')) {
                $file = $request->file('image');

                if ($file instanceof UploadedFile) {
                    $newImage = $this->images->store($file, 'facilities');
                    $data['image'] = $newImage;
                }
            } else {
                $data['image'] = null;
                $data['image_alt'] = null;
            }

            $data['branch_id'] = $mainBranch->getKey();
            $data['author_id'] = $request->user()?->getKey();
            $data['is_published'] = $data['is_published'] ?? true;
            $data['is_placeholder'] = $data['is_placeholder'] ?? false;

            if (array_key_exists('slug', $data)) {
                $data['slug'] = filled($data['slug']) ? $data['slug'] : null;
            }

            DB::transaction(function () use ($data): void {
                Facility::query()->create($data);
            });
        } catch (Throwable $exception) {
            $this->images->delete($newImage);

            throw $exception;
        }

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        $this->authorize('update', $facility);
        $this->ensureContentBelongsToMainBranch($facility);

        return view('admin.facilities.edit', [
            'facility' => $facility,
            'mainBranch' => $this->mainBranch(),
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $this->ensureContentBelongsToMainBranch($facility);

        $data = $request->safe()->except(['image', 'remove_image']);
        $oldImage = $facility->image;
        $newImage = null;
        $removeImage = $request->boolean('remove_image');
        $finalImage = $oldImage;

        try {
            if ($request->hasFile('image')) {
                $file = $request->file('image');

                if ($file instanceof UploadedFile) {
                    $newImage = $this->images->store($file, 'facilities');
                    $data['image'] = $newImage;
                    $finalImage = $newImage;
                }
            } elseif ($removeImage) {
                $data['image'] = null;
                $finalImage = null;
            }

            if ($finalImage === null) {
                $data['image_alt'] = null;
            }

            if (array_key_exists('slug', $data)) {
                $data['slug'] = filled($data['slug']) ? $data['slug'] : null;
            }

            DB::transaction(function () use ($facility, $data): void {
                $facility->update($data);
            });
        } catch (Throwable $exception) {
            $this->images->delete($newImage);

            throw $exception;
        }

        if ($oldImage !== $finalImage) {
            $this->images->delete($oldImage);
        }

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->authorize('delete', $facility);
        $this->ensureContentBelongsToMainBranch($facility);

        $image = $facility->image;

        DB::transaction(function () use ($facility): void {
            $facility->delete();
        });

        $this->images->delete($image);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }

    private function redirectToCreateBranch(): RedirectResponse
    {
        return redirect()
            ->route('admin.branches.create')
            ->with('error', 'Buat profil cabang terlebih dahulu sebelum menambahkan fasilitas.');
    }
}
