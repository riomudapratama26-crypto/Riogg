<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Video;
use App\Policies\Concerns\AllowsContentManagement;

class VideoPolicy
{
    use AllowsContentManagement;

    public function viewAny(User $user): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function view(User $user, Video $video): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function create(User $user): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function update(User $user, Video $video): bool
    {
        return $this->allowsContentManagement($user);
    }

    public function delete(User $user, Video $video): bool
    {
        return $this->allowsContentManagement($user);
    }
}
