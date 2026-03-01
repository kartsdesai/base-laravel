<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmailTemplateController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    // Redirect to dashboard if authenticated, otherwise to login
    return auth()->check() ? redirect()->route('admin.dashboard') : redirect()->route('login');
})->name('home');

// Convenient aliases for auth pages (no prefix)
Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.submit');
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.submit');


// Authentication routes
Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register.form');
    Route::post('register', [AuthController::class, 'register'])->name('register');

    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login.form');
    Route::post('login', [AuthController::class, 'login'])->name('login');

    Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
});

// Admin routes - Protected with auth middleware
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    // User Management
    Route::resource('users', UserController::class);
    Route::patch('users/{id}/toggle-status', [UserController::class, 'toggleStatus'])
        ->name('users.toggle-status');

    // Role Management
    Route::resource('roles', RoleController::class);

    // Notification Management
    Route::resource('notifications', NotificationController::class);
    Route::patch('notifications/{id}/publish', [NotificationController::class, 'publish'])
        ->name('notifications.publish');
    Route::patch('notifications/{id}/unpublish', [NotificationController::class, 'unpublish'])
        ->name('notifications.unpublish');

    // Email Template Management
    Route::resource('email-templates', EmailTemplateController::class);
});

