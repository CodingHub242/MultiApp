<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'name',
        'description',
        'category',
        'price',
        'images',
        'condition',
        'is_verified',
        'is_sold',
        'views',
    ];

    protected $casts = [
        'images' => 'array',
        'price' => 'decimal:2',
        'is_verified' => 'boolean',
        'is_sold' => 'boolean',
        'views' => 'integer',
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true)->where('is_sold', false);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public static function categories()
    {
        return [
            'electronics' => 'Electronics',
            'vehicles' => 'Vehicles',
            'furniture' => 'Furniture',
            'clothing' => 'Clothing',
            'jewelry' => 'Jewelry',
            'home_garden' => 'Home & Garden',
            'sports' => 'Sports',
            'books' => 'Books',
            'other' => 'Other',
        ];
    }
}
