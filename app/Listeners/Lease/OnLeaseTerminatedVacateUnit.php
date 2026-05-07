<?php

namespace App\Listeners\Lease;

use App\Enums\UnitStatus;
use App\Events\Lease\LeaseTerminated;

class OnLeaseTerminatedVacateUnit
{
    public function handle(LeaseTerminated $event): void
    {
        $event->lease->unit->update(['status' => UnitStatus::Vacant]);
    }
}
