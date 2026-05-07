<?php

namespace App\Traits;

use App\Models\AuditLog;

trait HasAuditLog
{
    public static function bootHasAuditLog(): void
    {
        foreach (['created', 'updated', 'deleted'] as $event) {
            static::$event(function ($model) use ($event) {
                AuditLog::create([
                    'tenant_id'  => $model->tenant_id ?? null,
                    'user_id'    => auth()->id(),
                    'event'      => $event,
                    'model_type' => get_class($model),
                    'model_id'   => $model->getKey(),
                    'payload'    => $model->getDirty(),
                ]);
            });
        }
    }
}
