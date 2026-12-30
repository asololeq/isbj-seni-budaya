<?php

namespace App\Policies;

use App\Models\User;
use App\Models\StudyProgram;

class StudyProgramPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isEditor();
    }

    public function view(User $user, StudyProgram $studyProgram): bool
    {
        return $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isEditor();
    }

    public function update(User $user, StudyProgram $studyProgram): bool
    {
        return $user->isEditor();
    }

    public function delete(User $user, StudyProgram $studyProgram): bool
    {
        return $user->isEditor();
    }
}
