<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAchievementRequest;
use App\Http\Requests\UpdateAchievementRequest;
use App\Models\Achievement;
use App\Support\ContentUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(): View
    {
        return $this->render();
    }

    public function create(): View
    {
        Gate::authorize('create', Achievement::class);

        return $this->render();
    }

    public function store(StoreAchievementRequest $request): RedirectResponse
    {
        Gate::authorize('create', Achievement::class);

        $attributes = $request->only([
            'slug', 'name', 'unit', 'title', 'level', 'year',
            'category', 'description', 'published_at', 'status',
        ]);
        $attributes['user_id'] = $request->user()->id;
        $attributes['published_at'] = $this->publishDate($attributes);

        if ($path = ContentUpload::store($request->file('image'), 'achievements')) {
            $attributes['image_path'] = $path;
        }

        Achievement::query()->create($attributes);

        return redirect()->route('admin.achievements.index')->with('status', 'Prestasi berhasil ditambahkan.');
    }

    public function edit(Achievement $achievement): View
    {
        Gate::authorize('update', $achievement);

        return $this->render($achievement);
    }

    public function update(UpdateAchievementRequest $request, Achievement $achievement): RedirectResponse
    {
        Gate::authorize('update', $achievement);

        $attributes = $request->only([
            'slug', 'name', 'unit', 'title', 'level', 'year',
            'category', 'description', 'published_at', 'status',
        ]);
        $attributes['published_at'] = $this->publishDate($attributes, $achievement->published_at?->toDateString());

        if ($request->hasFile('image')) {
            ContentUpload::delete($achievement->image_path);
            $attributes['image_path'] = ContentUpload::store($request->file('image'), 'achievements');
        }

        $achievement->update($attributes);

        return redirect()->route('admin.achievements.index')->with('status', 'Prestasi berhasil diperbarui.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        Gate::authorize('delete', $achievement);

        ContentUpload::delete($achievement->image_path);
        $achievement->delete();

        return redirect()->route('admin.achievements.index')->with('status', 'Prestasi berhasil dihapus.');
    }

    /** @param array<string, mixed> $attributes */
    private function publishDate(array $attributes, ?string $fallback = null): ?string
    {
        if (($attributes['status'] ?? null) !== 'published') {
            return $attributes['published_at'] ?? null;
        }

        return $attributes['published_at'] ?: ($fallback ?? now()->toDateString());
    }

    private function render(?Achievement $editing = null): View
    {
        $q = trim((string) request('q', ''));

        $achievements = Achievement::query()
            ->searchLike($q, ['title', 'name', 'unit', 'category'])
            ->latest('published_at')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.achievements.index', [
            'achievements' => $achievements,
            'editing' => $editing,
            'q' => $q,
            'levels' => ['Internasional', 'Nasional', 'Wilayah'],
        ]);
    }
}
