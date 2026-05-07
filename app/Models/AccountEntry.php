<?php

namespace App\Models;

use App\Enums\AccountCode;
use App\Enums\AccountEntryType;
use App\Traits\HasTenantScoping;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class AccountEntry extends Model
{
    use HasUuid, HasTenantScoping;

    public $timestamps = false;

    protected $fillable = [
        'tenant_id', 'type', 'account_code', 'amount_cents',
        'description', 'reference_type', 'reference_id', 'recorded_at',
    ];

    protected $casts = [
        'type'         => AccountEntryType::class,
        'account_code' => AccountCode::class,
        'recorded_at'  => 'datetime',
    ];

    // Entries are immutable — no updates allowed
    public static function boot(): void
    {
        parent::boot();
        static::updating(fn() => throw new \LogicException('AccountEntry records are immutable.'));
    }
}
