<?php

namespace App\Services;

use App\Contracts\AuthServiceInterface;
use App\Contracts\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService implements AuthServiceInterface
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function register(array $data)
    {
        if ($this->userRepository->emailExists($data['email'])) {
            throw new \InvalidArgumentException('Email already exists.');
        }

        $user = $this->userRepository->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'status' => 'active',
        ]);

        // Assign default 'user' role
        $user->assignRole('user');

        return $user;
    }

    public function login(string $email, string $password, bool $remember = false): bool
    {
        $credentials = ['email' => $email, 'password' => $password];

        if (!Auth::attempt($credentials, $remember)) {
            return false;
        }

        $user = Auth::user();

        if ($user->isBanned()) {
            Auth::logout();
            return false;
        }

        return true;
    }

    public function logout(): bool
    {
        Auth::logout();
        return true;
    }

    public function validateCredentials(string $email, string $password): bool
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            return false;
        }

        return Hash::check($password, $user->password);
    }
}
