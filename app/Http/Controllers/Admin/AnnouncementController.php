<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnnouncementRequest;
use App\Http\Requests\UpdateAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return $this->render();
    }

    public function create(): View
    {
        Gate::authorize('create', Announcement::class);

        return $this->render();
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        Gate::authorize('create', Announcement::class);

        $attributes = $request->only(['slug', 'title', 'excerpt', 'published_at', 'status']);
        $attributes['user_id'] = $request->user()->id;
        $attributes['published_at'] = $this->publishDate($attributes);

        Announcement::query()->create($attributes);

        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        Gate::authorize('update', $announcement);

        return $this->render($announcement);
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        Gate::authorize('update', $announcement);

        $attributes = $request->only(['slug', 'title', 'excerpt', 'published_at', 'status']);
        $attributes['published_at'] = $this->publishDate($attributes, $announcement->published_at?->toDateString());

        $announcement->update($attributes);

        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        Gate::authorize('delete', $announcement);

        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil dihapus.');
    }

    /** @param array<string, mixed> $attributes */
    private function publishDate(array $attributes, ?string $fallback = null): ?string
    {
        if (($attributes['status'] ?? null) !== 'published') {
            return $attributes['published_at'] ?? null;
        }

        return $attributes['published_at'] ?: ($fallback ?? now()->toDateString());
    }

    private function render(?Announcement $editing = null): View
    {
        $q = trim((string) request('q', ''));

        $announcements = Announcement::query()
            ->searchLike($q, ['title', 'excerpt', 'slug'])
            ->latest('published_at')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.announcements.index', [
            'announcements' => $announcements,
            'editing' => $editing,
            'q' => $q,
        ]);
    }
}
