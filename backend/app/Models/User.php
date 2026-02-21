<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'avatar',
        'is_verified',
        'wallet_balance',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_verified' => 'boolean',
        'wallet_balance' => 'decimal:2',
    ];

    public function handyman()
    {
        return $this->hasOne(Handyman::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'seller_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function locationHistory()
    {
        return $this->hasMany(LocationHistory::class);
    }

    public function favorites()
    {
        return $this->belongsToMany(Place::class, 'favorites', 'user_id', 'place_id');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isHandyman()
    {
        return $this->role === 'handyman';
    }
}
