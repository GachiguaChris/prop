<?php

namespace App\Services\Property;

use App\Repositories\PropertyRepository;
use App\Repositories\UnitRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Property;
use App\Models\Unit;

class PropertyService
{
    public function __construct(
        private readonly PropertyRepository $properties,
        private readonly UnitRepository $units,
    ) {}

    public function listProperties(array $filters = []): LengthAwarePaginator
    {
        return $this->properties->all($filters);
    }

    public function createProperty(array $data): Property
    {
        return $this->properties->create($data);
    }

    public function updateProperty(string $id, array $data): Property
    {
        return $this->properties->update($id, $data);
    }

    public function deleteProperty(string $id): void
    {
        $this->properties->delete($id);
    }

    public function listUnits(string $propertyId): LengthAwarePaginator
    {
        return $this->units->forProperty($propertyId);
    }

    public function createUnit(string $propertyId, array $data): Unit
    {
        return $this->units->create(array_merge($data, ['property_id' => $propertyId]));
    }

    public function updateUnit(string $unitId, array $data): Unit
    {
        return $this->units->update($unitId, $data);
    }
}
