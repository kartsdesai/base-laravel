<?php

namespace App\Providers;

use App\Models\EmailTemplate;
use App\Models\Notification;
use App\Models\Role;
use App\Models\User;
use App\Policies\EmailTemplatePolicy;
use App\Policies\NotificationPolicy;
use App\Policies\RolePolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Role::class => RolePolicy::class,
        Notification::class => NotificationPolicy::class,
        EmailTemplate::class => EmailTemplatePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define gates for role checks
        Gate::define('access-admin', function (User $user) {
            return $user->isAdmin();
        });
    }
}
