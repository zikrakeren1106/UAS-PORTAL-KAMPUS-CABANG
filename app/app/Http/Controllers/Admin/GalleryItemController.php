<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithMainBranch;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryItemRequest;
use App\Models\GalleryItem;
use App\Support\AdminImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class GalleryItemController extends Controller
{
    use InteractsWithMainBranch;

    public function __construct(private readonly AdminImageStorage $images) {}

    public function index(): View
    {
        $this->authorize('viewAny', GalleryItem::class);

        $gallery = $this->scopeContentToMainBranch(GalleryItem::query())
            ->ordered()
            ->paginate((int) config('portal.pagination.admin'))
            ->withQueryString();

        return view('admin.gallery.index', [
            'gallery' => $gallery,
            'mainBranch' => $this->mainBranch(),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        $this->authorize('create', GalleryItem::class);

        $mainBranch = $this->mainBranch();

        if (! $mainBranch) {
            return $this->redirectToCreateBranch();
        }

        return view('admin.gallery.create', [
            'mainBranch' => $mainBranch,
        ]);
    }

    public function store(GalleryItemRequest $request): RedirectResponse
    {
        $mainBranch = $this->mainBranch();

        if (! $mainBranch) {
            return $this->redirectToCreateBranch();
        }

        $data = $request->safe()->except(['image']);
        $newImage = null;

        try {
            $file = $request->file('image');

            if (! $file instanceof UploadedFile) {
                return $this->redirectToCreateBranch();
            }

            $newImage = $this->images->store($file, 'gallery');
            $data['image'] = $newImage;
            $data['branch_id'] = $mainBranch->getKey();
            $data['author_id'] = $request->user()?->getKey();
            $data['is_published'] = $data['is_published'] ?? true;

            if (array_key_exists('slug', $data)) {
                $data['slug'] = filled($data['slug']) ? $data['slug'] : null;
            }

            DB::transaction(function () use ($data): void {
                GalleryItem::query()->create($data);
            });
        } catch (Throwable $exception) {
            $this->images->delete($newImage);

            throw $exception;
        }

        return redirect()
            ->route('admin.gallery.index')
            ->with('status', 'Dokumentasi galeri berhasil ditambahkan.');
    }

    public function edit(GalleryItem $galleryItem): View
    {
        $this->authorize('update', $galleryItem);
        $this->ensureContentBelongsToMainBranch($galleryItem);

        return view('admin.gallery.edit', [
            'galleryItem' => $galleryItem,
            'mainBranch' => $this->mainBranch(),
        ]);
    }

    public function update(GalleryItemRequest $request, GalleryItem $galleryItem): RedirectResponse
    {
        $this->ensureContentBelongsToMainBranch($galleryItem);

        $data = $request->safe()->except(['image']);
        $oldImage = $galleryItem->image;
        $newImage = null;

        try {
            if ($request->hasFile('image')) {
                $file = $request->file('image');

                if ($file instanceof UploadedFile) {
                    $newImage = $this->images->store($file, 'gallery');
                    $data['image'] = $newImage;
                }
            }

            if (array_key_exists('slug', $data)) {
                $data['slug'] = filled($data['slug']) ? $data['slug'] : null;
            }

            DB::transaction(function () use ($galleryItem, $data): void {
                $galleryItem->update($data);
            });
        } catch (Throwable $exception) {
            $this->images->delete($newImage);

            throw $exception;
        }

        if ($newImage !== null && $oldImage !== $newImage) {
            $this->images->delete($oldImage);
        }

        return redirect()
            ->route('admin.gallery.index')
            ->with('status', 'Dokumentasi galeri berhasil diperbarui.');
    }

    public function destroy(GalleryItem $galleryItem): RedirectResponse
    {
        $this->authorize('delete', $galleryItem);
        $this->ensureContentBelongsToMainBranch($galleryItem);

        $image = $galleryItem->image;

        DB::transaction(function () use ($galleryItem): void {
            $galleryItem->delete();
        });

        $this->images->delete($image);

        return redirect()
            ->route('admin.gallery.index')
            ->with('status', 'Dokumentasi galeri berhasil dihapus.');
    }

    private function redirectToCreateBranch(): RedirectResponse
    {
        return redirect()
            ->route('admin.branches.create')
            ->with('error', 'Buat profil cabang terlebih dahulu sebelum menambahkan dokumentasi galeri.');
    }
}
