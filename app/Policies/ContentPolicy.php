<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\HandlesRoleAccess;

class ContentPolicy
{
    use HandlesRoleAccess;

    public function viewAny(User $user): bool { return $this->content($user); }
    public function view(User $user): bool { return $this->content($user); }
    public function create(User $user): bool { return $this->content($user); }
    public function update(User $user): bool { return $this->content($user); }
    public function delete(User $user): bool { return $this->canDeleteRecords($user) || $user->role === 'editor'; }
    public function deleteAny(User $user): bool { return $this->canDeleteRecords($user) || $user->role === 'editor'; }
}
