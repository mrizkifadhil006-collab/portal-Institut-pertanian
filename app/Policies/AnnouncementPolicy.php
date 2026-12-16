<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;

class AnnouncementPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_EDITOR);
    }

    public function view(User $user, Announcement $announcement): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_EDITOR);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_EDITOR);
    }

    public function update(User $user, Announcement $announcement): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_EDITOR);
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        return $user->isAdmin();
    }
}
