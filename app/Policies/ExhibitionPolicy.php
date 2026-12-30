<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Exhibition;

class ExhibitionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isEditor();
    }

    public function view(User $user, Exhibition $exhibition): bool
    {
        return $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isEditor();
    }

    public function update(User $user, Exhibition $exhibition): bool
    {
        return $user->isEditor();
    }

    public function delete(User $user, Exhibition $exhibition): bool
    {
        return $user->isEditor();
    }
}
