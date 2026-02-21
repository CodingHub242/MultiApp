<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category',
        'sub_category',
        'price_range',
        'latitude',
        'longitude',
        'address',
        'phone',
        'website',
        'opening_hours',
        'images',
        'rating',
        'country',
        'city',
        'is_featured',
    ];

    protected $casts = [
        'images' => 'array',
        'price_range' => 'integer',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'rating' => 'decimal:1',
        'is_featured' => 'boolean',
    ];

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites', 'place_id', 'user_id');
    }

    public function locationHistory()
    {
        return $this->hasMany(LocationHistory::class);
    }

    public function scopeTourist($query)
    {
        return $query->where('category', 'tourist');
    }

    public function scopeRestaurant($query)
    {
        return $query->where('category', 'restaurant');
    }

    public function scopeShop($query)
    {
        return $query->where('category', 'shop');
    }

    public function scopeNearby($query, $lat, $lng, $radius = 10)
    {
        return $query->selectRaw(
            "(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance",
            [$lat, $lng, $lat]
        )->having('distance', '<', $radius)->orderBy('distance');
    }
}
