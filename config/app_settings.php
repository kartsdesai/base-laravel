<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Application Settings
    |--------------------------------------------------------------------------
    |
    | Central configuration for application-wide settings
    |
    */

    'site_name' => env('APP_NAME', 'Laravel Starter'),
    'site_url' => env('APP_URL', 'http://localhost'),
    'admin_email' => env('ADMIN_EMAIL', 'admin@example.com'),
    'support_email' => env('SUPPORT_EMAIL', 'support@example.com'),

    /*
    |--------------------------------------------------------------------------
    | Feature Flags
    |--------------------------------------------------------------------------
    */

    'features' => [
        'user_registration' => env('FEATURE_USER_REGISTRATION', true),
        'email_verification' => env('FEATURE_EMAIL_VERIFICATION', false),
        'two_factor_auth' => env('FEATURE_TWO_FACTOR_AUTH', false),
        'api_enabled' => env('FEATURE_API_ENABLED', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Settings
    |--------------------------------------------------------------------------
    */

    'security' => [
        'max_login_attempts' => env('MAX_LOGIN_ATTEMPTS', 5),
        'lockout_duration' => env('LOCKOUT_DURATION', 15), // minutes
        'password_min_length' => env('PASSWORD_MIN_LENGTH', 8),
        'session_timeout' => env('SESSION_TIMEOUT', 120), // minutes
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */

    'pagination' => [
        'per_page' => env('PAGINATION_PER_PAGE', 15),
        'max_page' => env('PAGINATION_MAX_PAGE', 100),
    ],

    /*
    |--------------------------------------------------------------------------
    | File Upload
    |--------------------------------------------------------------------------
    */

    'uploads' => [
        'max_file_size' => env('MAX_FILE_SIZE', 10485760), // 10MB in bytes
        'allowed_extensions' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'gif'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Email Configuration
    |--------------------------------------------------------------------------
    */

    'email' => [
        'from_name' => env('MAIL_FROM_NAME', 'Laravel Starter'),
        'from_address' => env('MAIL_FROM_ADDRESS', 'noreply@example.com'),
    ],
];
