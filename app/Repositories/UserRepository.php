<?php

namespace App\Repositories;

use App\Contracts\UserRepositoryInterface;
use App\Models\User;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->first();
    }

    public function getPaginated(int $perPage = 15, ?string $search = null, ?string $status = null)
    {
        $query = $this->model->query();

        if ($search) {
            $query->search($search);
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query->paginate($perPage);
    }

    public function getByRole(string $role)
    {
        return $this->model->byRole($role)->get();
    }

    public function assignRole(int $userId, $role): bool
    {
        $user = $this->findOrFail($userId);
        $user->assignRole($role);
        return true;
    }

    public function removeRole(int $userId, $role): bool
    {
        $user = $this->findOrFail($userId);
        $user->removeRole($role);
        return true;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $query = $this->model->where('email', $email);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
