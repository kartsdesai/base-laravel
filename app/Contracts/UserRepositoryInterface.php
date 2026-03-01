<?php

namespace App\Contracts;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Find user by email
     *
     * @param string $email
     * @return mixed
     */
    public function findByEmail(string $email);

    /**
     * Get users with pagination
     *
     * @param int $perPage
     * @param string|null $search
     * @param string|null $status
     * @return mixed
     */
    public function getPaginated(int $perPage = 15, ?string $search = null, ?string $status = null);

    /**
     * Get users by role
     *
     * @param string $role
     * @return mixed
     */
    public function getByRole(string $role);

    /**
     * Assign role to user
     *
     * @param int $userId
     * @param int|string $role
     * @return bool
     */
    public function assignRole(int $userId, $role): bool;

    /**
     * Remove role from user
     *
     * @param int $userId
     * @param int|string $role
     * @return bool
     */
    public function removeRole(int $userId, $role): bool;

    /**
     * Check if email exists
     *
     * @param string $email
     * @param int|null $excludeId
     * @return bool
     */
    public function emailExists(string $email, ?int $excludeId = null): bool;
}
