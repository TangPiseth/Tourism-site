<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany; // Add this
use App\Models\Activity;
use App\Traits\Loggable;
use Illuminate\Support\Facades\Auth;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'remember_token'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_admin' => 'boolean'
    ];

    // Add relationship to activities
    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    use Loggable;

    public function getActivityUserId($action)
{
    // For create actions, use the model's own ID
    return $action === 'created' ? $this->id : (Auth::id() ?? $this->id);
}
protected static function booted()
{
    static::deleting(function ($user) {
        // Delete all related activities first
        $user->activities()->delete();
    });
}
}