<?php

namespace App\Policies;

use App\Models\Notification;
use App\Models\User;

class NotificationPolicy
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

    public function view(User $user, Notification $model): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Notification $model): bool
    {
        return $user->isAdmin() || $user->id === $model->created_by;
    }

    public function delete(User $user, Notification $model): bool
    {
        return $user->isAdmin() || $user->id === $model->created_by;
    }

    public function publish(User $user): bool
    {
        return $user->isAdmin();
    }
}
