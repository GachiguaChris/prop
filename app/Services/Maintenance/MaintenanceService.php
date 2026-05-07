<?php

namespace App\Services\Maintenance;

use App\Enums\MaintenanceStatus;
use App\Events\Maintenance\MaintenanceAssigned;
use App\Events\Maintenance\MaintenanceClosed;
use App\Events\Maintenance\MaintenanceRequested;
use App\Models\MaintenanceRequest;
use App\Repositories\MaintenanceRepository;

class MaintenanceService
{
    public function __construct(private readonly MaintenanceRepository $requests) {}

    public function createRequest(array $data): MaintenanceRequest
    {
        $request = $this->requests->create(array_merge($data, ['status' => MaintenanceStatus::Open]));
        event(new MaintenanceRequested($request));
        return $request;
    }

    public function assignRequest(string $id, string $vendorId): MaintenanceRequest
    {
        $request = $this->requests->update($id, [
            'status'      => MaintenanceStatus::Assigned,
            'assigned_at' => now(),
        ]);

        $request->workOrder()->create([
            'tenant_id' => $request->tenant_id,
            'vendor_id' => $vendorId,
            'status'    => 'open',
        ]);

        event(new MaintenanceAssigned($request));
        return $request;
    }

    public function closeRequest(string $id): MaintenanceRequest
    {
        $request = $this->requests->update($id, [
            'status'    => MaintenanceStatus::Closed,
            'closed_at' => now(),
        ]);
        event(new MaintenanceClosed($request));
        return $request;
    }
}
