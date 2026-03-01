<?php

namespace App\Constants;

class AppConstants
{
    // User statuses
    public const USER_STATUS_ACTIVE = 'active';
    public const USER_STATUS_INACTIVE = 'inactive';
    public const USER_STATUS_BANNED = 'banned';

    public const USER_STATUSES = [
        self::USER_STATUS_ACTIVE => 'Active',
        self::USER_STATUS_INACTIVE => 'Inactive',
        self::USER_STATUS_BANNED => 'Banned',
    ];

    // Role identifiers
    public const ROLE_ADMIN = 'admin';
    public const ROLE_USER = 'user';
    public const ROLE_MODERATOR = 'moderator';

    public const DEFAULT_ROLES = [
        self::ROLE_ADMIN => 'Administrator',
        self::ROLE_USER => 'User',
        self::ROLE_MODERATOR => 'Moderator',
    ];

    // Notification types
    public const NOTIFICATION_TYPE_INFO = 'info';
    public const NOTIFICATION_TYPE_WARNING = 'warning';
    public const NOTIFICATION_TYPE_ERROR = 'error';
    public const NOTIFICATION_TYPE_SUCCESS = 'success';

    public const NOTIFICATION_TYPES = [
        self::NOTIFICATION_TYPE_INFO => 'Information',
        self::NOTIFICATION_TYPE_WARNING => 'Warning',
        self::NOTIFICATION_TYPE_ERROR => 'Error',
        self::NOTIFICATION_TYPE_SUCCESS => 'Success',
    ];

    // Notification status
    public const NOTIFICATION_STATUS_ACTIVE = 'active';
    public const NOTIFICATION_STATUS_INACTIVE = 'inactive';

    public const NOTIFICATION_STATUSES = [
        self::NOTIFICATION_STATUS_ACTIVE => 'Active',
        self::NOTIFICATION_STATUS_INACTIVE => 'Inactive',
    ];

    // Pagination
    public const PAGINATION_DEFAULT = 15;
    public const PAGINATION_MAX = 100;

    // Cache duration (in minutes)
    public const CACHE_ROLES = 60;
    public const CACHE_PERMISSIONS = 60;
    public const CACHE_USERS = 30;
}
