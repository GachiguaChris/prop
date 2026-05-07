<?php

namespace App\Models;

use App\Enums\InspectionType;
use App\Traits\HasTenantScoping;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inspection extends Model
{
    use HasUuid, HasTenantScoping;

    protected $fillable = [
        'tenant_id', 'unit_id', 'lease_id', 'type',
        'conducted_by', 'conducted_at', 'notes',
    ];

    protected $casts = [
        'type'         => InspectionType::class,
        'conducted_at' => 'datetime',
    ];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InspectionItem::class);
    }
}
