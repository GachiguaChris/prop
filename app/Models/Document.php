<?php

namespace App\Models;

use App\Enums\DocumentCategory;
use App\Traits\HasSoftDelete;
use App\Traits\HasTenantScoping;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasUuid, HasTenantScoping, HasSoftDelete;

    protected $fillable = [
        'tenant_id', 'category', 'model_type', 'model_id',
        'original_name', 'storage_path', 'mime_type', 'size_bytes',
        'scan_status', 'uploaded_by',
    ];

    protected $casts = ['category' => DocumentCategory::class];
}
