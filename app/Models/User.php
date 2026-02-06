<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

<<<<<<< HEAD
=======
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
>>>>>>> aa976b8ceb30a32ced7f165f3886fbaff8b03ab4
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_picture',
<<<<<<< HEAD
        'unit_id',
        'is_admin',
    ];

=======
        'role',
        'unit_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
>>>>>>> aa976b8ceb30a32ced7f165f3886fbaff8b03ab4
    protected $hidden = [
        'password',
        'remember_token',
    ];

<<<<<<< HEAD
=======
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
>>>>>>> aa976b8ceb30a32ced7f165f3886fbaff8b03ab4
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
<<<<<<< HEAD
            'is_admin' => 'boolean',
        ];
    }

=======
        ];
    }

    /**
     * Get the unit that the user belongs to.
     */
>>>>>>> aa976b8ceb30a32ced7f165f3886fbaff8b03ab4
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

<<<<<<< HEAD
    public function isAdmin(): bool
    {
        return $this->is_admin == 1;
    }

    public function isUser(): bool
    {
        return $this->is_admin == 0;
    }

    public function hasRole(string $role): bool
    {
        if ($role === 'admin') {
            return $this->is_admin == 1;
        }
        return $this->is_admin == 0;
    }

    /**
     * Determine if the user has verified their email address.
     * Admins bypass email verification.
     *
     * @return bool
     */
    public function hasVerifiedEmail(): bool
    {
        // Skip email verification for admin users
        if ($this->is_admin == 1) {
            return true;
        }

        return !is_null($this->email_verified_at);
=======
    /**
     * Check if user is an admin.
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a regular user.
     *
     * @return bool
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Check if user has a specific role.
     *
     * @param string $role
     * @return bool
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
>>>>>>> aa976b8ceb30a32ced7f165f3886fbaff8b03ab4
    }
}