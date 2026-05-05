<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\HandlesRoleAccess;
use App\Support\RoleAccess;

class OrderPolicy
{
    use HandlesRoleAccess;

    public function viewAny(User $user): bool { return RoleAccess::viewsOrders($user); }
    public function view(User $user): bool { return RoleAccess::viewsOrders($user); }
    public function create(User $user): bool { return RoleAccess::managesEverything($user); }
    public function update(User $user): bool { return RoleAccess::viewsOrders($user); }
    public function delete(User $user): bool { return $this->canDeleteRecords($user); }
    public function deleteAny(User $user): bool { return $this->canDeleteRecords($user); }
}
