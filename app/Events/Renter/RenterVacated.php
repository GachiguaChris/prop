<?php

namespace App\Events\Renter;

use App\Models\RenterProfile;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RenterVacated
{
    use Dispatchable, SerializesModels;

    public function __construct(public readonly RenterProfile $renter) {}
}
