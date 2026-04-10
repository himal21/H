<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable fields.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'mobile',
        'address',
    ];

    /**
     * Hidden attributes.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casts.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Check if the user is admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // User has many cart items
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    // User has many orders
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
