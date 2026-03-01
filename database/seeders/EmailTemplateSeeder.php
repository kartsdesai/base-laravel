<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class EmailTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Welcome Email',
                'slug' => 'welcome',
                'subject' => 'Welcome to {{app_name}}',
                'body' => '
                    <h2>Welcome {{name}}!</h2>
                    <p>Thank you for joining {{app_name}}. Your account has been successfully created.</p>
                    <p>Email: {{email}}</p>
                    <p>You can now log in to your account and start using our platform.</p>
                    <p>Best regards,<br/>{{app_name}} Team</p>
                ',
                'description' => 'Sent to new users after registration',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'name' => 'Password Reset',
                'slug' => 'password-reset',
                'subject' => 'Reset Your Password - {{app_name}}',
                'body' => '
                    <h2>Password Reset Request</h2>
                    <p>Hi {{name}},</p>
                    <p>We received a request to reset your password. Click the link below to proceed:</p>
                    <p><a href="{{reset_link}}">Reset Password</a></p>
                    <p>This link expires in 24 hours.</p>
                    <p>If you didn\'t request this, please ignore this email.</p>
                    <p>Best regards,<br/>{{app_name}} Team</p>
                ',
                'description' => 'Sent when user requests password reset',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'name' => 'Account Status Changed',
                'slug' => 'account-status-changed',
                'subject' => 'Your Account Status Has Changed',
                'body' => '
                    <h2>Account Status Update</h2>
                    <p>Hi {{name}},</p>
                    <p>Your account status has been changed to: <strong>{{status}}</strong></p>
                    <p>If you have any questions, please contact our support team.</p>
                    <p>Best regards,<br/>{{app_name}} Team</p>
                ',
                'description' => 'Sent when user account status is changed',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'name' => 'Contact Form Submission',
                'slug' => 'contact-form-submission',
                'subject' => 'New Contact Form Submission',
                'body' => '
                    <h2>New Contact Form Submission</h2>
                    <p><strong>Name:</strong> {{name}}</p>
                    <p><strong>Email:</strong> {{email}}</p>
                    <p><strong>Subject:</strong> {{subject}}</p>
                    <p><strong>Message:</strong></p>
                    <p>{{message}}</p>
                ',
                'description' => 'Sent to admin when someone submits contact form',
                'is_active' => true,
                'created_by' => 1,
            ],
        ];

        foreach ($templates as $template) {
            EmailTemplate::firstOrCreate(
                ['slug' => $template['slug']],
                $template
            );
        }
    }
}
