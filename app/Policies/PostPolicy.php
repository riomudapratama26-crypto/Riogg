<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use App\Policies\Concerns\AllowsContentManagement;

class PostPolicy
{
    use AllowsContentManagement;

    public function viewAny(User $user): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function view(User $user, Post $post): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function create(User $user): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function update(User $user, Post $post): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function delete(User $user, Post $post): bool
    {
        return $this->allowsContentManagement($user);
    }
}
