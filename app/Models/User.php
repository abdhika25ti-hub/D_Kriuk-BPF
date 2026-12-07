<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_OWNER = 'owner';
    public const ROLE_KASIR = 'kasir';
    public const ROLE_DAPUR = 'dapur';

    public const ROLES = [
        self::ROLE_OWNER => 'Owner',
        self::ROLE_KASIR => 'Kasir',
        self::ROLE_DAPUR => 'Petugas Dapur',
    ];

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_active',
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
            'is_active' => 'boolean',
        ];
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst((string) $this->role);
    }

    /** Halaman awal setelah login, sesuai role. */
    public function homeRoute(): string
    {
        return match ($this->role) {
            self::ROLE_OWNER => route('owner.dashboard'),
            self::ROLE_DAPUR => route('dapur.dashboard'),
            default => route('kasir.index'),
        };
    }
}
