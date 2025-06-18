<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Loggable;

class Review extends Model
{
    protected $fillable = [
        'user_name', 
        'content', 
        'rating',
        'reviewable_id',
        'reviewable_type'
    ];
    
    use Loggable;
    
    public function reviewable()
    {
        return $this->morphTo();
    }
}