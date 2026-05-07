<?php

namespace App\Services\Storage;

use App\Models\Document;
use App\Enums\DocumentCategory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StorageService
{
    private const MAX_FILE_SIZE_BYTES = 20 * 1024 * 1024; // 20 MB

    public function store(UploadedFile $file, DocumentCategory $category, string $tenantId, string $uploadedBy): Document
    {
        if ($file->getSize() > self::MAX_FILE_SIZE_BYTES) {
            throw new \InvalidArgumentException('File exceeds the 20 MB size limit.');
        }

        $path = "quarantine/{$tenantId}/" . Str::uuid() . '.' . $file->getClientOriginalExtension();

        Storage::disk('s3')->put($path, file_get_contents($file), 'private');

        return Document::create([
            'tenant_id'     => $tenantId,
            'category'      => $category,
            'original_name' => $file->getClientOriginalName(),
            'storage_path'  => $path,
            'mime_type'     => $file->getMimeType(),
            'size_bytes'    => $file->getSize(),
            'scan_status'   => 'pending',
            'uploaded_by'   => $uploadedBy,
        ]);
    }

    public function temporaryUrl(Document $document, int $minutes = 15): string
    {
        if ($document->scan_status !== 'clean') {
            throw new \RuntimeException('File is not available: scan pending or failed.');
        }

        return Storage::disk('s3')->temporaryUrl($document->storage_path, now()->addMinutes($minutes));
    }
}
