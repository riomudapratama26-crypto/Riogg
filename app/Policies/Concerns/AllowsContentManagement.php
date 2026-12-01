<?php

namespace App\Policies\Concerns;

use App\Models\User;

trait AllowsContentManagement
{
    protected function allowsContentManagement(User $user): bool
    {
        return $user->role->canManageContent();
    }
}
