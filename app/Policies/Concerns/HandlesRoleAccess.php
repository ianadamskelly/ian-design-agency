<?php

namespace App\Policies\Concerns;

use App\Models\User;
use App\Support\RoleAccess;

trait HandlesRoleAccess
{
    public function before(User $user): ?bool
    {
        return $user->role === 'super_admin' ? true : null;
    }

    protected function content(User $user): bool
    {
        return RoleAccess::managesContent($user);
    }

    protected function crm(User $user): bool
    {
        return RoleAccess::managesCrm($user);
    }

    protected function system(User $user): bool
    {
        return RoleAccess::managesSystem($user);
    }

    protected function users(User $user): bool
    {
        return RoleAccess::managesUsers($user);
    }

    protected function canDeleteRecords(User $user): bool
    {
        return RoleAccess::deletesRecords($user);
    }
}
