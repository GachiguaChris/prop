<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Property\StorePropertyRequest;
use App\Http\Requests\Property\UpdatePropertyRequest;
use App\Http\Requests\Unit\StoreUnitRequest;
use App\Http\Requests\Unit\UpdateUnitRequest;
use App\Services\Property\PropertyService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class PropertyController extends Controller
{
    public function __construct(private readonly PropertyService $service) {}

    public function index(): JsonResponse
    {
        return ApiResponse::paginated($this->service->listProperties(request()->all()), 'Properties fetched');
    }

    public function store(StorePropertyRequest $request): JsonResponse
    {
        $property = $this->service->createProperty(
            array_merge($request->validated(), ['tenant_id' => app('currentTenantId')])
        );
        return ApiResponse::success($property, 'Property created', 201);
    }

    public function show(string $id): JsonResponse
    {
        return ApiResponse::success(app(\App\Repositories\PropertyRepository::class)->findById($id));
    }

    public function update(UpdatePropertyRequest $request, string $id): JsonResponse
    {
        return ApiResponse::success($this->service->updateProperty($id, $request->validated()), 'Property updated');
    }

    public function destroy(string $id): JsonResponse
    {
        $this->service->deleteProperty($id);
        return ApiResponse::success(null, 'Property deleted');
    }

    public function units(string $propertyId): JsonResponse
    {
        return ApiResponse::paginated($this->service->listUnits($propertyId), 'Units fetched');
    }

    public function storeUnit(StoreUnitRequest $request, string $propertyId): JsonResponse
    {
        $unit = $this->service->createUnit($propertyId, array_merge(
            $request->validated(), ['tenant_id' => app('currentTenantId')]
        ));
        return ApiResponse::success($unit, 'Unit created', 201);
    }

    public function updateUnit(UpdateUnitRequest $request, string $unitId): JsonResponse
    {
        return ApiResponse::success($this->service->updateUnit($unitId, $request->validated()), 'Unit updated');
    }
}
