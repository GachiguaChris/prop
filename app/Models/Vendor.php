<?php

namespace App\Models;

use App\Traits\HasTenantScoping;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    use HasUuid, HasTenantScoping;

    protected $fillable = [
        'tenant_id', 'name', 'email', 'phone',
        'specialisation', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }
}
