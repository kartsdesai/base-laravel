<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // User permissions
            ['name' => 'View Users', 'slug' => 'users.view', 'description' => 'View user list'],
            ['name' => 'Create Users', 'slug' => 'users.create', 'description' => 'Create new users'],
            ['name' => 'Edit Users', 'slug' => 'users.edit', 'description' => 'Edit user details'],
            ['name' => 'Delete Users', 'slug' => 'users.delete', 'description' => 'Delete users'],

            // Role permissions
            ['name' => 'View Roles', 'slug' => 'roles.view', 'description' => 'View role list'],
            ['name' => 'Create Roles', 'slug' => 'roles.create', 'description' => 'Create new roles'],
            ['name' => 'Edit Roles', 'slug' => 'roles.edit', 'description' => 'Edit roles'],
            ['name' => 'Delete Roles', 'slug' => 'roles.delete', 'description' => 'Delete roles'],

            // Notification permissions
            ['name' => 'View Notifications', 'slug' => 'notifications.view', 'description' => 'View notifications'],
            ['name' => 'Create Notifications', 'slug' => 'notifications.create', 'description' => 'Create notifications'],
            ['name' => 'Edit Notifications', 'slug' => 'notifications.edit', 'description' => 'Edit notifications'],
            ['name' => 'Delete Notifications', 'slug' => 'notifications.delete', 'description' => 'Delete notifications'],
            ['name' => 'Publish Notifications', 'slug' => 'notifications.publish', 'description' => 'Publish notifications'],

            // Email template permissions
            ['name' => 'View Email Templates', 'slug' => 'email-templates.view', 'description' => 'View email templates'],
            ['name' => 'Create Email Templates', 'slug' => 'email-templates.create', 'description' => 'Create email templates'],
            ['name' => 'Edit Email Templates', 'slug' => 'email-templates.edit', 'description' => 'Edit email templates'],
            ['name' => 'Delete Email Templates', 'slug' => 'email-templates.delete', 'description' => 'Delete email templates'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
        }
    }
}
