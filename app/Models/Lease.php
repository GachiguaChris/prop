<?php

namespace App\Models;

use App\Enums\LeaseStatus;
use App\Traits\HasAuditLog;
use App\Traits\HasSoftDelete;
use App\Traits\HasTenantScoping;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lease extends Model
{
    use HasUuid, HasTenantScoping, HasSoftDelete, HasAuditLog;

    protected $fillable = [
        'tenant_id', 'unit_id', 'renter_profile_id',
        'status', 'rent_cents', 'deposit_cents',
        'starts_at', 'ends_at', 'signed_at', 'terminated_at',
    ];

    protected $casts = [
        'status'        => LeaseStatus::class,
        'starts_at'     => 'date',
        'ends_at'       => 'date',
        'signed_at'     => 'datetime',
        'terminated_at' => 'datetime',
    ];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function renterProfile(): BelongsTo
    {
        return $this->belongsTo(RenterProfile::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
