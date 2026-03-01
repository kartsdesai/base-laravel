<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'bio',
        'avatar',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get all roles for this user
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    /**
     * Check if user has a specific role
     *
     * @param string|array $role
     * @return bool
     */
    public function hasRole($role): bool
    {
        if (is_string($role)) {
            return $this->roles()->where('slug', $role)->exists();
        }

        return $this->roles()->whereIn('slug', $role)->exists();
    }

    /**
     * Check if user has any of the given roles
     *
     * @param array $roles
     * @return bool
     */
    public function hasAnyRole(array $roles): bool
    {
        return $this->roles()->whereIn('slug', $roles)->exists();
    }

    /**
     * Check if user has all of the given roles
     *
     * @param array $roles
     * @return bool
     */
    public function hasAllRoles(array $roles): bool
    {
        return count($roles) === $this->roles()->whereIn('slug', $roles)->count();
    }

    /**
     * Assign role to user
     *
     * @param Role|string $role
     * @return $this
     */
    public function assignRole($role)
    {
        if (is_string($role) && !is_numeric($role)) {
            // treat as slug
            $role = Role::where('slug', $role)->firstOrFail();
        } elseif (is_numeric($role)) {
            // treat as id
            $role = Role::findOrFail((int) $role);
        }

        $this->roles()->syncWithoutDetaching($role);

        return $this;
    }

    /**
     * Remove role from user
     *
     * @param Role|string $role
     * @return $this
     */
    public function removeRole($role)
    {
        if (is_string($role) && !is_numeric($role)) {
            $role = Role::where('slug', $role)->firstOrFail();
        } elseif (is_numeric($role)) {
            $role = Role::findOrFail((int) $role);
        }

        $this->roles()->detach($role);

        return $this;
    }

    /**
     * Synchronize roles for the user
     *
     * @param array|\Illuminate\Database\Eloquent\Collection $roles
     * @return $this
     */
    public function syncRoles($roles)
    {
        $roleIds = [];
        foreach ($roles as $role) {
            if (is_string($role) && !is_numeric($role)) {
                // string slug
                $role = Role::where('slug', $role)->firstOrFail();
            } elseif (is_numeric($role)) {
                // numeric id
                $role = Role::findOrFail((int) $role);
            }
            $roleIds[] = $role->id;
        }

        $this->roles()->sync($roleIds);

        return $this;
    }

    /**
     * Check if user is admin
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is active
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if user is banned
     *
     * @return bool
     */
    public function isBanned(): bool
    {
        return $this->status === 'banned';
    }

    /**
     * Scope to get active users
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to get inactive users
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Scope to filter by role
     */
    public function scopeByRole(Builder $query, string $role): Builder
    {
        return $query->whereHas('roles', function ($q) use ($role) {
            $q->where('slug', $role);
        });
    }

    /**
     * Scope to search users
     */
    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where('name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%");
    }
}
