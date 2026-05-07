<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Traits\HasAuditLog;
use App\Traits\HasTenantScoping;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasUuid, HasTenantScoping, HasAuditLog;

    protected $fillable = [
        'tenant_id', 'lease_id', 'invoice_id', 'renter_profile_id',
        'amount_cents', 'status', 'gateway', 'gateway_reference',
        'idempotency_key', 'paid_at',
    ];

    protected $casts = [
        'status'  => PaymentStatus::class,
        'paid_at' => 'datetime',
    ];

    public function lease(): BelongsTo
    {
        return $this->belongsTo(Lease::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
