<?php

namespace App\Policies;

use App\Models\EmailTemplate;
use App\Models\User;

class EmailTemplatePolicy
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

    public function view(User $user, EmailTemplate $model): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, EmailTemplate $model): bool
    {
        return $user->isAdmin() || $user->id === $model->created_by;
    }

    public function delete(User $user, EmailTemplate $model): bool
    {
        return $user->isAdmin() || $user->id === $model->created_by;
    }
}
