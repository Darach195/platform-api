<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Admin extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function canDeleteUsers(): bool
    {
        return in_array($this->role, ['super_admin', 'admin']);
    }

    public function canManageContent(): bool
    {
        return in_array($this->role, ['super_admin', 'admin', 'moderator']);
    }

    public function canViewAnalytics(): bool
    {
        return in_array($this->role, ['super_admin', 'admin', 'analyst']);
    }
}