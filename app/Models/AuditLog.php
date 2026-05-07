<?php

namespace App\Models;

use App\Traits\HasTenantScoping;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    use HasUuid, HasTenantScoping;

    public $timestamps = false;

    protected $fillable = [
        'tenant_id', 'user_id', 'event',
        'model_type', 'model_id', 'payload', 'created_at',
    ];

    protected $casts = ['payload' => 'array'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
