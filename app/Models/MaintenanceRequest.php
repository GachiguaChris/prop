<?php

namespace App\Models;

use App\Enums\MaintenanceStatus;
use App\Traits\HasAuditLog;
use App\Traits\HasSoftDelete;
use App\Traits\HasTenantScoping;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MaintenanceRequest extends Model
{
    use HasUuid, HasTenantScoping, HasSoftDelete, HasAuditLog;

    protected $fillable = [
        'tenant_id', 'unit_id', 'renter_profile_id', 'title',
        'description', 'status', 'priority', 'photo_paths',
        'assigned_at', 'closed_at',
    ];

    protected $casts = [
        'status'      => MaintenanceStatus::class,
        'photo_paths' => 'array',
        'assigned_at' => 'datetime',
        'closed_at'   => 'datetime',
    ];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function workOrder(): HasOne
    {
        return $this->hasOne(WorkOrder::class);
    }
}
