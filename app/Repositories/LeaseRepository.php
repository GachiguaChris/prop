<?php

namespace App\Repositories;

use App\Enums\LeaseStatus;
use App\Models\Lease;
use App\Repositories\Contracts\LeaseRepositoryInterface;

class LeaseRepository implements LeaseRepositoryInterface
{
    public function findById(string $id): Lease
    {
        return Lease::findOrFail($id);
    }

    public function create(array $data): Lease
    {
        return Lease::create($data);
    }

    public function update(string $id, array $data): Lease
    {
        $lease = $this->findById($id);
        $lease->update($data);
        return $lease->fresh();
    }

    public function activeLeaseForUnit(string $unitId): ?Lease
    {
        return Lease::where('unit_id', $unitId)
            ->where('status', LeaseStatus::Active)
            ->lockForUpdate()
            ->first();
    }
}
