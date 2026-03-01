<?php

namespace App\Repositories;

use App\Contracts\RoleRepositoryInterface;
use App\Models\Role;

class RoleRepository extends BaseRepository implements RoleRepositoryInterface
{
    public function __construct(Role $model)
    {
        parent::__construct($model);
    }

    public function findBySlug(string $slug)
    {
        return $this->model->where('slug', $slug)->first();
    }

    public function getPaginated(int $perPage = 15, ?string $search = null)
    {
        $query = $this->model->query();

        if ($search) {
            $query->search($search);
        }

        return $query->paginate($perPage);
    }

    public function assignPermission(int $roleId, $permission): bool
    {
        $role = $this->findOrFail($roleId);
        $role->assignPermission($permission);
        return true;
    }

    public function removePermission(int $roleId, $permission): bool
    {
        $role = $this->findOrFail($roleId);
        $role->removePermission($permission);
        return true;
    }

    public function syncPermissions(int $roleId, array $permissionIds): bool
    {
        $role = $this->findOrFail($roleId);
        $role->permissions()->sync($permissionIds);
        return true;
    }
}
