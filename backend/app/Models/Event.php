<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'organizer_id',
        'name',
        'description',
        'venue',
        'date',
        'time',
        'ticket_price',
        'discount_price',
        'discount_code',
        'total_tickets',
        'available_tickets',
        'image',
        'is_featured',
        'latitude',
        'longitude',
        'category',
    ];

    protected $casts = [
        'date' => 'date',
        'ticket_price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'total_tickets' => 'integer',
        'available_tickets' => 'integer',
        'is_featured' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('available_tickets', '>', 0);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now()->toDateString());
    }

    public function hasDiscount()
    {
        return !is_null($this->discount_price) && $this->discount_price < $this->ticket_price;
    }

    public function getDiscountPercentage()
    {
        if (!$this->hasDiscount()) {
            return 0;
        }
        return round((($this->ticket_price - $this->discount_price) / $this->ticket_price) * 100);
    }
}
