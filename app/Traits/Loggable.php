<?php

namespace App\Traits;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

trait Loggable
{
    protected static function bootLoggable()
    {
        static::created(function ($model) {
            self::logActivity($model, 'created');
        });

        static::updated(function ($model) {
            self::logActivity($model, 'updated');
        });

        static::deleted(function ($model) {
            self::logActivity($model, 'deleted');
        });
    }

    protected static function logActivity($model, $action)
    {
        // Skip logging if no system user during seeding
        if (app()->runningInConsole()) {
            $systemUser = User::where('email', 'system@example.com')->first();
            if (!$systemUser) return;
        }

        $modelName = class_basename($model);
        $description = ucfirst($action)." {$modelName}: ".self::getDescription($model, $action);

        // Get user ID safely
        $userId = method_exists($model, 'getActivityUserId') 
                ? $model->getActivityUserId($action)
                : (app()->runningInConsole()
                    ? User::where('email', 'system@example.com')->value('id')
                    : Auth::id());

        if (!$userId) return;

        Activity::create([
            'user_id' => $userId,
            'type' => $action,
            'model' => $modelName,
            'model_id' => $model->id,
            'description' => $description,
            'ip_address' => request()->ip()
        ]);
    }

    protected static function getDescription($model, $action)
    {
        return match($action) {
            'created' => "New {$model->getTable()} created",
            'updated' => "{$model->getTable()} updated",
            'deleted' => "{$model->getTable()} deleted",
            default => "Action performed on {$model->getTable()}"
        };
    }
}