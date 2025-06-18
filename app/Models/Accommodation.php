<?php

namespace App\Models;
use App\Traits\Loggable;

use Illuminate\Database\Eloquent\Model;

class Accommodation extends Model
{
    protected $fillable = [
        'province_id',
        'name',
        'price_per_night',
        'rating',
        'amenities',
        'image_path',
        'description',
        'tips'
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