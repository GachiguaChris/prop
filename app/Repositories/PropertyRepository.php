<?php

namespace App\Repositories;

use App\Models\Property;
use App\Repositories\Contracts\PropertyRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class PropertyRepository implements PropertyRepositoryInterface
{
    public function all(array $filters = []): LengthAwarePaginator
    {
        return Property::query()
            ->when($filters['search'] ?? null, fn($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($filters['type'] ?? null, fn($q, $t) => $q->where('type', $t))
            ->paginate($filters['per_page'] ?? 15);
    }

    public function findById(string $id): Property
    {
        return Property::findOrFail($id);
    }

    public function create(array $data): Property
    {
        return Property::create($data);
    }

    public function update(string $id, array $data): Property
    {
        $property = $this->findById($id);
        $property->update($data);
        return $property->fresh();
    }

    public function delete(string $id): void
    {
        $this->findById($id)->delete();
    }
}
