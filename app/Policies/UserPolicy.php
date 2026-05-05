<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\HandlesRoleAccess;

class UserPolicy
{
    use HandlesRoleAccess;

    public function viewAny(User $user): bool { return $this->users($user); }
    public function view(User $user, User $model): bool { return $this->users($user) || $user->is($model); }
    public function create(User $user): bool { return $this->users($user); }
    public function update(User $user, User $model): bool
    {
        if ($user->is($model)) {
            return true;
        }

        return $this->users($user) && ! ($model->role === 'super_admin' && $user->role !== 'super_admin');
    }
    public function delete(User $user, User $model): bool
    {
        return $user->role === 'super_admin' && ! $user->is($model);
    }
    public function deleteAny(User $user): bool { return $user->role === 'super_admin'; }
}
