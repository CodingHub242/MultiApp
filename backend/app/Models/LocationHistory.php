<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'place_id',
        'visited_at',
        'latitude',
        'longitude',
        'reward_claimed',
        'reward_amount',
    ];

    protected $casts = [
        'visited_at' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'reward_claimed' => 'boolean',
        'reward_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function place()
    {
        return $this->belongsTo(Place::class);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('visited_at', now()->toDateString());
    }

    public function scopeWithReward($query)
    {
        return $query->where('reward_claimed', true);
    }
}
