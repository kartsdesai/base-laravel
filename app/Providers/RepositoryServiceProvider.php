<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(\App\Contracts\UserRepositoryInterface::class, \App\Repositories\UserRepository::class);
        $this->app->bind(\App\Contracts\RoleRepositoryInterface::class, \App\Repositories\RoleRepository::class);
        $this->app->bind(\App\Contracts\NotificationRepositoryInterface::class, \App\Repositories\NotificationRepository::class);
        $this->app->bind(\App\Contracts\EmailTemplateRepositoryInterface::class, \App\Repositories\EmailTemplateRepository::class);
        $this->app->bind(\App\Contracts\AuditLogRepositoryInterface::class, \App\Repositories\AuditLogRepository::class);

        $this->app->bind(\App\Contracts\AuthServiceInterface::class, \App\Services\AuthService::class);
    }

    public function boot(): void
    {
        //
    }
}
