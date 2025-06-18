<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Loggable;

class Attraction extends Model
{
    // In Accommodation.php
    protected $fillable = [
        'province_id',
        'name',
        'description',
        'type',
        'entry_fee',
        'opening_hours',
        'image_path',
        'visitor_rating',
        'tips' // Remove accommodation-specific fields
    ];

    use Loggable;
    

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    

public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }
    
}
