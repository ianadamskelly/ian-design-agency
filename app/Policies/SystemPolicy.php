<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\HandlesRoleAccess;

class SystemPolicy
{
    use HandlesRoleAccess;

    public function viewAny(User $user): bool { return $this->system($user); }
    public function view(User $user): bool { return $this->system($user); }
    public function create(User $user): bool { return $this->system($user); }
    public function update(User $user): bool { return $this->system($user); }
    public function delete(User $user): bool { return $user->role === 'super_admin'; }
    public function deleteAny(User $user): bool { return $user->role === 'super_admin'; }
}
