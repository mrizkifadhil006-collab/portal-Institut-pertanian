<?php

namespace App\Policies;

use App\Models\Achievement;
use App\Models\User;

class AchievementPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_EDITOR);
    }

    public function view(User $user, Achievement $achievement): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_EDITOR);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_EDITOR);
    }

    public function update(User $user, Achievement $achievement): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_EDITOR);
    }

    public function delete(User $user, Achievement $achievement): bool
    {
        return $user->isAdmin();
    }
}
