<?php

namespace App\Http\Controllers\Auth;

use App\Contracts\AuthServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        private AuthServiceInterface $authService
    ) {}

    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        try {
            $this->authService->register($request->validated());
            // Auto-login the user after registration
            $this->authService->login($request->email, $request->password);
            flash('Registration successful! Welcome to your dashboard.', 'success');
            return redirect()->route('admin.dashboard');
        } catch (\Exception $e) {
            flash($e->getMessage(), 'error');
            return back()->withInput();
        }
    }

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        if (!$this->authService->login(
            $request->email,
            $request->password,
            $request->boolean('remember')
        )) {
            flash('Invalid credentials or account is banned.', 'error');
            return back()->withInput();
        }

        flash('Login successful!', 'success');
        return redirect()->route('admin.dashboard');
    }

    public function logout(): RedirectResponse
    {
        $this->authService->logout();
        flash('Logout successful!', 'success');
        return redirect()->route('auth.login.form');
    }
}
