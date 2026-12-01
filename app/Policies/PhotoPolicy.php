<?php

namespace App\Policies;

use App\Models\Photo;
use App\Models\User;
use App\Policies\Concerns\AllowsContentManagement;

class PhotoPolicy
{
    use AllowsContentManagement;

    public function viewAny(User $user): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function view(User $user, Photo $photo): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function create(User $user): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function update(User $user, Photo $photo): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function delete(User $user, Photo $photo): bool
    {
        return $this->allowsContentManagement($user);
    }
}
