<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Artwork;

class ArtworkPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isEditor();
    }

    public function view(User $user, Artwork $artwork): bool
    {
        return $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isEditor();
    }

    public function update(User $user, Artwork $artwork): bool
    {
        return $user->isEditor();
    }

    public function delete(User $user, Artwork $artwork): bool
    {
        return $user->isEditor();
    }
}
