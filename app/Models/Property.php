<?php

namespace App\Models;

use App\Enums\PropertyType;
use App\Traits\HasAuditLog;
use App\Traits\HasSoftDelete;
use App\Traits\HasTenantScoping;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    use HasUuid, HasTenantScoping, HasSoftDelete, HasAuditLog;

    protected $fillable = ['tenant_id', 'name', 'address', 'city', 'country', 'type', 'description'];

    protected $casts = ['type' => PropertyType::class];

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }
}
