<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'avatar_url',
        'bio',
        'city',
        'budget_preference',
        'role',
        'is_verified',
        'is_suspended',
        'interests',
        'preferences',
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
            'interests' => 'array',
            'preferences' => 'array',
            'is_verified' => 'boolean',
            'is_suspended' => 'boolean',
        ];
    }

    public function hostedPlans()
    {
        return $this->hasMany(Plan::class, 'host_id');
    }

    public function planParticipations()
    {
        return $this->hasMany(PlanParticipant::class);
    }

    public function collections()
    {
        return $this->hasMany(Collection::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function userNotifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function blockedUsers()
    {
        return $this->hasMany(UserBlock::class, 'user_id');
    }
}
