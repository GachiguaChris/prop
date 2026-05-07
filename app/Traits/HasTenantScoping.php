<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

trait HasTenantScoping
{
    public static function bootHasTenantScoping(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            $tenantId = static::resolveTenantId();

            if (! $tenantId) {
                throw new RuntimeException('No tenant context active. Cannot query ' . static::class);
            }

            $builder->where((new static())->getTable() . '.tenant_id', $tenantId);
        });

        static::creating(function ($model) {
            if (empty($model->tenant_id)) {
                $model->tenant_id = static::resolveTenantId();
            }
        });
    }

    protected static function resolveTenantId(): ?string
    {
        // 1. Explicitly set via middleware (e.g. API or jobs)
        if (app()->bound('currentTenantId')) {
            $id = app()->make('currentTenantId');
            if ($id) return $id;
        }

        // 2. Resolve from the authenticated web user
        if (Auth::check() && Auth::user()->tenant_id) {
            return Auth::user()->tenant_id;
        }

        return null;
    }
}
