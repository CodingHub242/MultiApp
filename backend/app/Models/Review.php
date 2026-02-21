<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'handyman_id',
        'user_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function handyman()
    {
        return $this->belongsTo(Handyman::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
