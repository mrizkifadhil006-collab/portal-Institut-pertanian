<?php

namespace App\Policies;

use App\Models\NewsPost;
use App\Models\User;

class NewsPostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_EDITOR);
    }

    public function view(User $user, NewsPost $newsPost): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_EDITOR);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_EDITOR);
    }

    public function update(User $user, NewsPost $newsPost): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_EDITOR);
    }

    public function delete(User $user, NewsPost $newsPost): bool
    {
        return $user->isAdmin();
    }
}
