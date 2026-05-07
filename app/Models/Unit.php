<?php

namespace App\Models;

use App\Enums\UnitStatus;
use App\Traits\HasAuditLog;
use App\Traits\HasSoftDelete;
use App\Traits\HasTenantScoping;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Unit extends Model
{
    use HasUuid, HasTenantScoping, HasSoftDelete, HasAuditLog;

    protected $fillable = [
        'tenant_id', 'property_id', 'unit_number', 'floor',
        'bedrooms', 'bathrooms', 'rent_cents', 'status', 'description',
    ];

    protected $casts = ['status' => UnitStatus::class];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function activeLease(): HasOne
    {
        return $this->hasOne(Lease::class)->where('status', \App\Enums\LeaseStatus::Active);
    }

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class);
    }

    public function maintenanceRequests(): HasMany
    {
        return $this->hasMany(\App\Models\MaintenanceRequest::class);
    }
}
