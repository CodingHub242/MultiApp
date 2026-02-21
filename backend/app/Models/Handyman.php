<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Handyman extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category',
        'skills',
        'experience',
        'hourly_rate',
        'location',
        'latitude',
        'longitude',
        'phone',
        'id_card_path',
        'certification_paths',
        'bio',
        'is_verified',
        'rating',
        'reviews_count',
        'completed_jobs',
    ];

    protected $casts = [
        'skills' => 'array',
        'certification_paths' => 'array',
        'is_verified' => 'boolean',
        'rating' => 'decimal:1',
        'hourly_rate' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public static function categories()
    {
        return [
            'carpenter' => 'Carpenter',
            'electrician' => 'Electrician',
            'plumber' => 'Plumber',
            'painter' => 'Painter',
            'hvac' => 'HVAC Technician',
            'appliance_repair' => 'Appliance Repair',
            'general_maintenance' => 'General Maintenance',
            'landscaper' => 'Landscaper',
            'roofer' => 'Roofer',
            'mason' => 'Mason',
        ];
    }
}
