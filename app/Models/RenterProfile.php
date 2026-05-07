<?php

namespace App\Models;

use App\Enums\KycStatus;
use App\Traits\HasAuditLog;
use App\Traits\HasSoftDelete;
use App\Traits\HasTenantScoping;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RenterProfile extends Model
{
    use HasUuid, HasTenantScoping, HasSoftDelete, HasAuditLog;

    protected $fillable = [
        'tenant_id', 'user_id', 'first_name', 'last_name',
        'email', 'phone', 'national_id', 'kyc_status',
        'emergency_contacts', 'id_document_path',
    ];

    protected $casts = [
        'kyc_status'         => KycStatus::class,
        'emergency_contacts' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class, 'renter_profile_id');
    }
}
