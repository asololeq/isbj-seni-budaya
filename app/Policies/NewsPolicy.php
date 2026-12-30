<?php

namespace App\Policies;

use App\Models\User;
use App\Models\News;

class NewsPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isEditor();
    }

    public function view(User $user, News $news): bool
    {
        return $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isEditor();
    }

    public function update(User $user, News $news): bool
    {
        return $user->isEditor();
    }

    public function delete(User $user, News $news): bool
    {
        return $user->isEditor();
    }
}
