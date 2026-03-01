<?php

use App\Models\User;
use Illuminate\Pagination\Paginator;

if (!function_exists('flash')) {
    /**
     * Flash a message to the session
     *
     * @param string $message
     * @param string $type
     * @return void
     */
    function flash(string $message, string $type = 'info'): void
    {
        session()->flash('flash_message', $message);
        session()->flash('flash_type', $type);
    }
}

if (!function_exists('get_flash_message')) {
    /**
     * Get flashed message from session
     *
     * @return array|null
     */
    function get_flash_message(): ?array
    {
        if (session()->has('flash_message')) {
            return [
                'message' => session()->get('flash_message'),
                'type' => session()->get('flash_type', 'info'),
            ];
        }
        return null;
    }
}

if (!function_exists('user_status_badge')) {
    /**
     * Generate status badge HTML
     *
     * @param string $status
     * @return string
     */
    function user_status_badge(string $status): string
    {
        $colors = [
            'active' => 'success',
            'inactive' => 'warning',
            'banned' => 'danger',
        ];

        $color = $colors[$status] ?? 'secondary';
        return "<span class=\"badge badge-{$color}\">" . ucfirst($status) . "</span>";
    }
}

if (!function_exists('format_datetime')) {
    /**
     * Format datetime
     *
     * @param \DateTime|string|null $date
     * @param string $format
     * @return string
     */
    function format_datetime($date, string $format = 'd M Y, H:i'): string
    {
        if (!$date) {
            return 'N/A';
        }

        return \Carbon\Carbon::parse($date)->format($format);
    }
}

if (!function_exists('auth_user')) {
    /**
     * Get authenticated user
     *
     * @return User|null
     */
    function auth_user(): ?User
    {
        return auth()->user();
    }
}

if (!function_exists('is_admin')) {
    /**
     * Check if user is admin
     *
     * @param User|null $user
     * @return bool
     */
    function is_admin(?User $user = null): bool
    {
        $user = $user ?? auth()->user();
        return $user && $user->hasRole('admin');
    }
}

if (!function_exists('paginate_query')) {
    /**
     * Paginate query with default settings
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    function paginate_query($query, int $perPage = 15)
    {
        return $query->paginate($perPage);
    }
}
