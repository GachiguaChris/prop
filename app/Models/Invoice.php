<?php

namespace App\Models;

use App\Traits\HasAuditLog;
use App\Traits\HasTenantScoping;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasUuid, HasTenantScoping, HasAuditLog;

    protected $fillable = [
        'tenant_id', 'lease_id', 'renter_profile_id',
        'amount_cents', 'paid_cents', 'due_date', 'billing_period',
    ];

    protected $casts = ['due_date' => 'date'];

    public function lease(): BelongsTo
    {
        return $this->belongsTo(Lease::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getOutstandingCentsAttribute(): int
    {
        return $this->amount_cents - $this->paid_cents;
    }
}
