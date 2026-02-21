<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'categories',
        'services',
        'address',
        'phone',
        'email',
        'website',
        'images',
        'portfolio',
        'rating',
        'latitude',
        'longitude',
        'is_verified',
        'country',
        'city',
    ];

    protected $casts = [
        'categories' => 'array',
        'services' => 'array',
        'images' => 'array',
        'portfolio' => 'array',
        'rating' => 'decimal:1',
        'is_verified' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function scopeInteriorDesign($query)
    {
        return $query->whereJsonContains('categories', 'interior_design');
    }

    public function scopeConstruction($query)
    {
        return $query->whereJsonContains('categories', 'construction');
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }
}
