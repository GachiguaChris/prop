<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Maintenance\AssignMaintenanceRequest;
use App\Http\Requests\Maintenance\StoreMaintenanceRequest;
use App\Services\Maintenance\MaintenanceService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class MaintenanceController extends Controller
{
    public function __construct(private readonly MaintenanceService $service) {}

    public function store(StoreMaintenanceRequest $request): JsonResponse
    {
        $req = $this->service->createRequest(
            array_merge($request->validated(), ['tenant_id' => app('currentTenantId')])
        );
        return ApiResponse::success($req, 'Maintenance request created', 201);
    }

    public function assign(AssignMaintenanceRequest $request, string $id): JsonResponse
    {
        return ApiResponse::success(
            $this->service->assignRequest($id, $request->validated('vendor_id')),
            'Request assigned'
        );
    }

    public function close(string $id): JsonResponse
    {
        return ApiResponse::success($this->service->closeRequest($id), 'Request closed');
    }
}
