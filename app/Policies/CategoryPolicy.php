<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;
use App\Policies\Concerns\AllowsContentManagement;

class CategoryPolicy
{
    use AllowsContentManagement;

    public function viewAny(User $user): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function view(User $user, Category $category): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function create(User $user): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function update(User $user, Category $category): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function delete(User $user, Category $category): bool
    {
        return $this->allowsContentManagement($user);
    }
}
