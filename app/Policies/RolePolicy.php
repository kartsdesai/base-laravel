<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;

class RolePolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Role $model): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Role $model): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Role $model): bool
    {
        return $user->isAdmin();
    }

    public function assignPermission(User $user): bool
    {
        return $user->isAdmin();
    }
}
