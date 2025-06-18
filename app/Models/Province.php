<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Loggable;

class Province extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
        'highlights',
        'climate_change_impact',
        'visitor_rating',
        'weather',
        'travel_tips',
        'transportation_options',
        'local_cuisine',
        'cultural_events',
        'safety_tips',
        'emergency_numbers',
        'local_language',
        'population'
    ];

    use Loggable;
    

    public function attractions()
    {
        return $this->hasMany(Attraction::class);
        
    }

     public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function accommodations()
{
    return $this->hasMany(Accommodation::class);
}
}
