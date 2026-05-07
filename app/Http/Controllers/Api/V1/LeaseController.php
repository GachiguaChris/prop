<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lease\StoreLeaseRequest;
use App\Http\Requests\Lease\TerminateLeaseRequest;
use App\Services\Lease\LeaseService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class LeaseController extends Controller
{
    public function __construct(private readonly LeaseService $service) {}

    public function store(StoreLeaseRequest $request): JsonResponse
    {
        $lease = $this->service->createLease(
            array_merge($request->validated(), ['tenant_id' => app('currentTenantId')])
        );
        return ApiResponse::success($lease, 'Lease created', 201);
    }

    public function sign(string $id): JsonResponse
    {
        return ApiResponse::success($this->service->signLease($id), 'Lease signed');
    }

    public function terminate(TerminateLeaseRequest $request, string $id): JsonResponse
    {
        return ApiResponse::success(
            $this->service->terminateLease($id, $request->validated('reason')),
            'Lease terminated'
        );
    }
}
