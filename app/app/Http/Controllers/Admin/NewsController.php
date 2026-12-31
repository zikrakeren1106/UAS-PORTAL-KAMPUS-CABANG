<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithMainBranch;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use App\Support\AdminImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class NewsController extends Controller
{
    use InteractsWithMainBranch;

    public function __construct(private readonly AdminImageStorage $images) {}

    public function index(): View
    {
        $this->authorize('viewAny', News::class);

        $news = $this->scopeContentToMainBranch(News::query())
            ->latestFirst()
            ->paginate((int) config('portal.pagination.admin'))
            ->withQueryString();

        return view('admin.news.index', [
            'news' => $news,
            'mainBranch' => $this->mainBranch(),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        $this->authorize('create', News::class);

        $mainBranch = $this->mainBranch();

        if (! $mainBranch) {
            return $this->redirectToCreateBranch();
        }

        return view('admin.news.create', [
            'mainBranch' => $mainBranch,
        ]);
    }

    public function store(NewsRequest $request): RedirectResponse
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

            $newImage = $this->images->store($file, 'news');
            $data['image'] = $newImage;
            $data['branch_id'] = $mainBranch->getKey();
            $data['author_id'] = $request->user()?->getKey();
            $data['is_published'] = $data['is_published'] ?? true;
            $data['is_sample'] = $data['is_sample'] ?? false;

            if (array_key_exists('slug', $data)) {
                $data['slug'] = filled($data['slug']) ? $data['slug'] : null;
            }

            DB::transaction(function () use ($data): void {
                News::query()->create($data);
            });
        } catch (Throwable $exception) {
            $this->images->delete($newImage);

            throw $exception;
        }

        return redirect()
            ->route('admin.news.index')
            ->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        $this->authorize('update', $news);
        $this->ensureContentBelongsToMainBranch($news);

        return view('admin.news.edit', [
            'news' => $news,
            'mainBranch' => $this->mainBranch(),
        ]);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $this->ensureContentBelongsToMainBranch($news);

        $data = $request->safe()->except(['image']);
        $oldImage = $news->image;
        $newImage = null;

        try {
            if ($request->hasFile('image')) {
                $file = $request->file('image');

                if ($file instanceof UploadedFile) {
                    $newImage = $this->images->store($file, 'news');
                    $data['image'] = $newImage;
                }
            }

            if (array_key_exists('slug', $data)) {
                $data['slug'] = filled($data['slug']) ? $data['slug'] : null;
            }

            DB::transaction(function () use ($news, $data): void {
                $news->update($data);
            });
        } catch (Throwable $exception) {
            $this->images->delete($newImage);

            throw $exception;
        }

        if ($newImage !== null && $oldImage !== $newImage) {
            $this->images->delete($oldImage);
        }

        return redirect()
            ->route('admin.news.index')
            ->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->authorize('delete', $news);
        $this->ensureContentBelongsToMainBranch($news);

        $image = $news->image;

        DB::transaction(function () use ($news): void {
            $news->delete();
        });

        $this->images->delete($image);

        return redirect()
            ->route('admin.news.index')
            ->with('status', 'Berita berhasil dihapus.');
    }

    private function redirectToCreateBranch(): RedirectResponse
    {
        return redirect()
            ->route('admin.branches.create')
            ->with('error', 'Buat profil cabang terlebih dahulu sebelum menambahkan berita.');
    }
}
