<?php

namespace App\Listeners\Lease;

use App\Enums\UnitStatus;
use App\Events\Lease\LeaseSigned;

class OnLeaseSignedUpdateUnit
{
    public function handle(LeaseSigned $event): void
    {
        $event->lease->unit->update(['status' => UnitStatus::Occupied]);
    }
}
