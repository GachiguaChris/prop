<?php

namespace App\Models;

use App\Traits\HasTenantScoping;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkOrder extends Model
{
    use HasUuid, HasTenantScoping;

    protected $fillable = [
        'tenant_id', 'maintenance_request_id', 'vendor_id',
        'status', 'cost_cents', 'notes', 'completed_at',
    ];

    protected $casts = ['completed_at' => 'datetime'];

    public function maintenanceRequest(): BelongsTo
    {
        return $this->belongsTo(MaintenanceRequest::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }
}
