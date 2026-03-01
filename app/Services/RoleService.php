<?php

namespace App\Services;

use App\Contracts\RoleRepositoryInterface;

class RoleService
{
    public function __construct(
        private RoleRepositoryInterface $roleRepository
    ) {}

    /**
     * Create role with permissions
     *
     * @param array $data
     * @param array $permissionIds
     * @return \App\Models\Role
     */
    public function createWithPermissions(array $data, array $permissionIds = [])
    {
        $role = $this->roleRepository->create([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
        ]);

        if (!empty($permissionIds)) {
            $role->permissions()->sync($permissionIds);
        }

        return $role;
    }

    /**
     * Update role with permissions
     *
     * @param int $roleId
     * @param array $data
     * @param array|null $permissionIds
     * @return bool
     */
    public function updateWithPermissions(int $roleId, array $data, ?array $permissionIds = null): bool
    {
        $this->roleRepository->update($roleId, $data);

        if ($permissionIds !== null) {
            $this->roleRepository->syncPermissions($roleId, $permissionIds);
        }

        return true;
    }

    /**
     * Get paginated roles
     *
     * @param int $perPage
     * @param string|null $search
     * @return mixed
     */
    public function getPaginated(int $perPage = 15, ?string $search = null)
    {
        return $this->roleRepository->getPaginated($perPage, $search);
    }

    /**
     * Get role with permissions
     *
     * @param int $roleId
     * @return \App\Models\Role
     */
    public function getWithPermissions(int $roleId)
    {
        return $this->roleRepository->findOrFail($roleId)->load('permissions');
    }

    /**
     * Delete role
     *
     * @param int $roleId
     * @return bool
     */
    public function delete(int $roleId): bool
    {
        return $this->roleRepository->delete($roleId);
    }
}
