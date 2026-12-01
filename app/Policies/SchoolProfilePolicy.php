<?php

namespace App\Policies;

use App\Models\SchoolProfile;
use App\Models\User;

class SchoolProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role->canManageUsers();
    }

    public function view(User $user, SchoolProfile $schoolProfile): bool
    {
        return $user->role->canManageUsers();
    }

    public function update(User $user, SchoolProfile $schoolProfile): bool
    {
        return $user->role->canManageUsers();
    }
}
