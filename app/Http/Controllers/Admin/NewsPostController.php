<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNewsPostRequest;
use App\Http\Requests\UpdateNewsPostRequest;
use App\Models\NewsPost;
use App\Support\ContentUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class NewsPostController extends Controller
{
    public function index(): View
    {
        return $this->render();
    }

    public function create(): View
    {
        Gate::authorize('create', NewsPost::class);

        return $this->render();
    }

    public function store(StoreNewsPostRequest $request): RedirectResponse
    {
        Gate::authorize('create', NewsPost::class);

        $attributes = $request->only([
            'slug', 'category', 'title', 'excerpt', 'body',
            'author_name', 'published_at', 'status',
        ]);
        $attributes['is_featured'] = $request->boolean('is_featured');
        $attributes['user_id'] = $request->user()->id;
        $attributes['published_at'] = $this->publishDate($attributes);

        if ($path = ContentUpload::store($request->file('image'), 'news')) {
            $attributes['image_path'] = $path;
        }

        NewsPost::query()->create($attributes);

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(NewsPost $newsPost): View
    {
        Gate::authorize('update', $newsPost);

        return $this->render($newsPost);
    }

    public function update(UpdateNewsPostRequest $request, NewsPost $newsPost): RedirectResponse
    {
        Gate::authorize('update', $newsPost);

        $attributes = $request->only([
            'slug', 'category', 'title', 'excerpt', 'body',
            'author_name', 'published_at', 'status',
        ]);
        $attributes['is_featured'] = $request->boolean('is_featured');
        $attributes['published_at'] = $this->publishDate($attributes, $newsPost->published_at?->toDateString());

        if ($request->hasFile('image')) {
            ContentUpload::delete($newsPost->image_path);
            $attributes['image_path'] = ContentUpload::store($request->file('image'), 'news');
        }

        $newsPost->update($attributes);

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(NewsPost $newsPost): RedirectResponse
    {
        Gate::authorize('delete', $newsPost);

        ContentUpload::delete($newsPost->image_path);
        $newsPost->delete();

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil dihapus.');
    }

    /** @param array<string, mixed> $attributes */
    private function publishDate(array $attributes, ?string $fallback = null): ?string
    {
        if (($attributes['status'] ?? null) !== 'published') {
            return $attributes['published_at'] ?? null;
        }

        return $attributes['published_at'] ?: ($fallback ?? now()->toDateString());
    }

    private function render(?NewsPost $editing = null): View
    {
        $q = trim((string) request('q', ''));

        $newsPosts = NewsPost::query()
            ->searchLike($q, ['title', 'category', 'author_name', 'excerpt'])
            ->latest('published_at')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', [
            'newsPosts' => $newsPosts,
            'editing' => $editing,
            'q' => $q,
            'categories' => NewsPost::query()->distinct()->orderBy('category')->pluck('category')->all(),
        ]);
    }
}
