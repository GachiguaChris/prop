<?php

namespace App\Services\Lease;

use App\Enums\LeaseStatus;
use App\Events\Lease\LeaseCreated;
use App\Events\Lease\LeaseSigned;
use App\Events\Lease\LeaseTerminated;
use App\Exceptions\UnitNotAvailableException;
use App\Models\Lease;
use App\Repositories\LeaseRepository;
use Illuminate\Support\Facades\DB;

class LeaseService
{
    public function __construct(private readonly LeaseRepository $leases) {}

    public function createLease(array $data): Lease
    {
        return DB::transaction(function () use ($data) {
            $existing = $this->leases->activeLeaseForUnit($data['unit_id']);

            if ($existing) {
                throw new UnitNotAvailableException("Unit {$data['unit_id']} already has an active lease.");
            }

            $lease = $this->leases->create(array_merge($data, ['status' => LeaseStatus::Draft]));
            event(new LeaseCreated($lease));
            return $lease;
        });
    }

    public function signLease(string $id): Lease
    {
        $lease = $this->leases->update($id, [
            'status'    => LeaseStatus::Active,
            'signed_at' => now(),
        ]);
        event(new LeaseSigned($lease));
        return $lease;
    }

    public function terminateLease(string $id, string $reason): Lease
    {
        $lease = $this->leases->update($id, [
            'status'        => LeaseStatus::Terminated,
            'terminated_at' => now(),
        ]);
        event(new LeaseTerminated($lease));
        return $lease;
    }
}
