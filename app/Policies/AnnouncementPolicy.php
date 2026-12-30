<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Announcement;

class AnnouncementPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isEditor();
    }

    public function view(User $user, Announcement $announcement): bool
    {
        return $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isEditor();
    }

    public function update(User $user, Announcement $announcement): bool
    {
        return $user->isEditor();
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        return $user->isEditor();
    }
}
