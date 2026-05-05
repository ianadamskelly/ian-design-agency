<?php

namespace App\Support;

use App\Models\User;

class RoleAccess
{
    public static function managesEverything(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin'], true);
    }

    public static function managesUsers(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin'], true);
    }

    public static function managesSystem(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin'], true);
    }

    public static function managesContent(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin', 'editor'], true);
    }

    public static function managesCrm(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin', 'sales'], true);
    }

    public static function viewsOrders(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin', 'sales'], true);
    }

    public static function deletesRecords(User $user): bool
    {
        return in_array($user->role, ['super_admin', 'admin'], true);
    }
}
