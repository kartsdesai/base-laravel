<?php

namespace App\Contracts;

interface AuthServiceInterface
{
    /**
     * Register a new user
     *
     * @param array $data
     * @return \App\Models\User
     */
    public function register(array $data);

    /**
     * Login user
     *
     * @param string $email
     * @param string $password
     * @param bool $remember
     * @return bool
     */
    public function login(string $email, string $password, bool $remember = false): bool;

    /**
     * Logout user
     *
     * @return bool
     */
    public function logout(): bool;

    /**
     * Check if credentials are valid
     *
     * @param string $email
     * @param string $password
     * @return bool
     */
    public function validateCredentials(string $email, string $password): bool;
}
