<?php

namespace App\Repositories;

use App\Models\MaintenanceRequest;
use Illuminate\Pagination\LengthAwarePaginator;

class MaintenanceRepository
{
    public function all(array $filters = []): LengthAwarePaginator
    {
        return MaintenanceRequest::query()
            ->when($filters['status'] ?? null, fn($q, $s) => $q->where('status', $s))
            ->when($filters['unit_id'] ?? null, fn($q, $u) => $q->where('unit_id', $u))
            ->latest()
            ->paginate(15);
    }

    public function findById(string $id): MaintenanceRequest
    {
        return MaintenanceRequest::findOrFail($id);
    }

    public function create(array $data): MaintenanceRequest
    {
        return MaintenanceRequest::create($data);
    }

    public function update(string $id, array $data): MaintenanceRequest
    {
        $request = $this->findById($id);
        $request->update($data);
        return $request->fresh();
    }
}
