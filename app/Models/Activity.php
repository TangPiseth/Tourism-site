<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'model',
        'model_id',
        'description',
        'ip_address'
    ];

    // Add user relationship
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getIconAttribute()
    {
        return match($this->type) {
            'created' => 'plus-circle',
            'updated' => 'edit',
            'deleted' => 'trash-alt',
            default => 'circle'
        };
    }

    public function getTypeColorAttribute()
    {
        return match($this->type) {
            'created' => 'success',
            'updated' => 'warning',
            'deleted' => 'danger',
            default => 'primary'
        };
    }
}