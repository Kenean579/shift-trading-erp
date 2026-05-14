<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        static::created(function ($model) {
            static::logActivity($model, 'created', null, $model->getAttributes());
        });

        static::updated(function ($model) {
            $oldValues = array_intersect_key($model->getOriginal(), $model->getDirty());
            $newValues = $model->getDirty();
            
            if (empty($newValues)) return;

            static::logActivity($model, 'updated', $oldValues, $newValues);
        });

        static::deleted(function ($model) {
            static::logActivity($model, 'deleted', $model->getAttributes(), null);
        });
    }

    protected static function logActivity($model, $action, $oldValues, $newValues)
    {
        $userId = Auth::id();
        if (!$userId && !app()->runningInConsole()) return; // Only log console/seeders if you want to, otherwise skip if no user

        ActivityLog::create([
            'user_id' => $userId,
            'action' => $action,
            'entity_type' => get_class($model),
            'entity_id' => $model->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'created_at' => now(),
        ]);
    }
}
