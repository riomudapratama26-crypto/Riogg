<?php

namespace App\Policies;

use App\Models\Album;
use App\Models\User;
use App\Policies\Concerns\AllowsContentManagement;

class AlbumPolicy
{
    use AllowsContentManagement;

    public function viewAny(User $user): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function view(User $user, Album $album): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function create(User $user): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function update(User $user, Album $album): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function delete(User $user, Album $album): bool
    {
        return $this->allowsContentManagement($user);
    }
}
