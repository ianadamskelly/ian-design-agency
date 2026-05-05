<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\HandlesRoleAccess;

class CrmPolicy
{
    use HandlesRoleAccess;

    public function viewAny(User $user): bool { return $this->crm($user); }
    public function view(User $user): bool { return $this->crm($user); }
    public function create(User $user): bool { return $this->crm($user); }
    public function update(User $user): bool { return $this->crm($user); }
    public function delete(User $user): bool { return $this->canDeleteRecords($user); }
    public function deleteAny(User $user): bool { return $this->canDeleteRecords($user); }
}
