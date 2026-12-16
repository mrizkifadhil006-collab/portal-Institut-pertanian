<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);

        return $this->render();
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        return $this->render();
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $attributes = $request->only(['name', 'email', 'role']);
        $attributes['password'] = Hash::make($request->input('password'));
        $attributes['email_verified_at'] = now();

        User::query()->create($attributes);

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        return $this->render($user);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $attributes = $request->only(['name', 'email', 'role']);

        if ($request->filled('password')) {
            $attributes['password'] = Hash::make($request->input('password'));
        }

        $user->update($attributes);

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        if ($user->isAdmin() && User::query()->where('role', User::ROLE_ADMIN)->count() <= 1) {
            return redirect()->route('admin.users.index')
                ->with('status', 'Administrator terakhir tidak dapat dihapus.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil dihapus.');
    }

    private function render(?User $editing = null): View
    {
        $q = trim((string) request('q', ''));

        $users = User::query()
            ->searchLike($q, ['name', 'email', 'role'])
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'editing' => $editing,
            'q' => $q,
        ]);
    }
}
