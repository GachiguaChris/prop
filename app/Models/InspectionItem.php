<?php

namespace App\Models;

use App\Traits\HasTenantScoping;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionItem extends Model
{
    use HasUuid, HasTenantScoping;

    protected $fillable = [
        'tenant_id', 'inspection_id', 'area', 'condition',
        'notes', 'photo_paths',
    ];

    protected $casts = ['photo_paths' => 'array'];

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(Inspection::class);
    }
}
