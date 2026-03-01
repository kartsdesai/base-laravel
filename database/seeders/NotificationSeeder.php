<?php

namespace Database\Seeders;

use App\Models\Notification;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $notifications = [
            [
                'title' => 'Welcome to the Platform',
                'message' => 'Welcome to our new admin panel. This is a fully functional starter template.',
                'type' => 'info',
                'status' => 'active',
                'published_at' => now(),
                'created_by' => 1,
            ],
            [
                'title' => 'System Update Available',
                'message' => 'A new system update is available. Please upgrade at your earliest convenience.',
                'type' => 'warning',
                'status' => 'inactive',
                'created_by' => 1,
            ],
            [
                'title' => 'Setup Complete',
                'message' => 'Your system has been successfully set up. All modules are ready to use.',
                'type' => 'success',
                'status' => 'active',
                'published_at' => now(),
                'created_by' => 1,
            ],
        ];

        foreach ($notifications as $notification) {
            Notification::firstOrCreate(
                ['title' => $notification['title']],
                $notification
            );
        }
    }
}
