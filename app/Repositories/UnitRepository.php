<?php

namespace App\Repositories;

use App\Models\Unit;
use Illuminate\Pagination\LengthAwarePaginator;

class UnitRepository
{
    public function forProperty(string $propertyId): LengthAwarePaginator
    {
        return Unit::where('property_id', $propertyId)->paginate(20);
    }

    public function findById(string $id): Unit
    {
        return Unit::findOrFail($id);
    }

    public function create(array $data): Unit
    {
        return Unit::create($data);
    }

    public function update(string $id, array $data): Unit
    {
        $unit = $this->findById($id);
        $unit->update($data);
        return $unit->fresh();
    }
}
