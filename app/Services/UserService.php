<?php

namespace App\Services;

use App\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    /**
     * Create a new user with roles
     *
     * @param array $data
     * @param array $roles
     * @return \App\Models\User
     */
    public function createWithRoles(array $data, array $roles = [])
    {
        $user = $this->userRepository->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'status' => $data['status'] ?? 'active',
            'bio' => $data['bio'] ?? null,
            'avatar' => $data['avatar'] ?? null,
        ]);

        if (!empty($roles)) {
            $user->syncRoles($roles);
        }

        return $user;
    }

    /**
     * Update user with roles
     *
     * @param int $userId
     * @param array $data
     * @param array|null $roles
     * @return bool
     */
    public function updateWithRoles(int $userId, array $data, ?array $roles = null): bool
    {
        // If password is provided, hash it
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $this->userRepository->update($userId, $data);

        if ($roles !== null) {
            $user = $this->userRepository->find($userId);
            $user->syncRoles($roles);
        }

        return true;
    }

    /**
     * Get users with pagination and filters
     *
     * @param int $perPage
     * @param string|null $search
     * @param string|null $status
     * @return mixed
     */
    public function getPaginated(int $perPage = 15, ?string $search = null, ?string $status = null)
    {
        return $this->userRepository->getPaginated($perPage, $search, $status);
    }

    /**
     * Toggle user status
     *
     * @param int $userId
     * @param string $status
     * @return bool
     */
    public function toggleStatus(int $userId, string $status): bool
    {
        return $this->userRepository->update($userId, ['status' => $status]);
    }

    /**
     * Delete user
     *
     * @param int $userId
     * @return bool
     */
    public function delete(int $userId): bool
    {
        return $this->userRepository->delete($userId);
    }

    /**
     * Permanently delete user
     *
     * @param int $userId
     * @return bool
     */
    public function forceDelete(int $userId): bool
    {
        return $this->userRepository->forceDelete($userId);
    }

    /**
     * Restore deleted user
     *
     * @param int $userId
     * @return bool
     */
    public function restore(int $userId): bool
    {
        return $this->userRepository->restore($userId);
    }
}
