<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'emp_id',
        'name',
        'email',
        'password',
        'role',
        'company_ids',
        'unit_ids',
        'permissions',
        'can_modify_masters',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'company_ids' => 'array',
            'unit_ids' => 'array',
            'permissions' => 'array',
            'can_modify_masters' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function sessions()
    {
        return $this->hasMany(UserSession::class);
    }

    public function loginAttempts()
    {
        return $this->hasMany(LoginAttempt::class);
    }
}
