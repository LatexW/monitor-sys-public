<?php

namespace App\Traits;

use App\Services\ActivityLogger;

trait Loggable
{
    public static function bootLoggable(): void
    {
        static::created(function ($model) {
            app(ActivityLogger::class)->logCrudOperation('create', $model, [], $model->getAttributes());
        });

        static::updated(function ($model) {
            // Determine which attributes actually changed and ignore noisy/system fields
            $dirty = array_keys($model->getDirty());
            $defaultIgnored = ['updated_at'];
            // Allow models to define additional ignored attributes via $loggableIgnoreAttributes
            $modelIgnored = property_exists($model, 'loggableIgnoreAttributes') ? (array) $model->loggableIgnoreAttributes : [];
            $ignored = array_unique(array_merge($defaultIgnored, $modelIgnored));
            $relevantChanges = array_values(array_diff($dirty, $ignored));

            if (count($relevantChanges) === 0) {
                // Skip logging if only ignored attributes changed
                return;
            }

            app(ActivityLogger::class)->logCrudOperation('update', $model, $model->getOriginal(), $model->getAttributes());
        });

        static::deleted(function ($model) {
            app(ActivityLogger::class)->logCrudOperation('delete', $model, $model->getOriginal(), []);
        });
    }
}
