<?php

namespace App\Contracts;

interface RoleRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Find role by slug
     *
     * @param string $slug
     * @return mixed
     */
    public function findBySlug(string $slug);

    /**
     * Get roles with pagination
     *
     * @param int $perPage
     * @param string|null $search
     * @return mixed
     */
    public function getPaginated(int $perPage = 15, ?string $search = null);

    /**
     * Assign permission to role
     *
     * @param int $roleId
     * @param int|string $permission
     * @return bool
     */
    public function assignPermission(int $roleId, $permission): bool;

    /**
     * Remove permission from role
     *
     * @param int $roleId
     * @param int|string $permission
     * @return bool
     */
    public function removePermission(int $roleId, $permission): bool;

    /**
     * Sync permissions for role
     *
     * @param int $roleId
     * @param array $permissionIds
     * @return bool
     */
    public function syncPermissions(int $roleId, array $permissionIds): bool;
}
