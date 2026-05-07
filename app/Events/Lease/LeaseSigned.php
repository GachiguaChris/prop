<?php

namespace App\Events\Lease;

use App\Models\Lease;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LeaseSigned
{
    use Dispatchable, SerializesModels;

    public function __construct(public readonly Lease $lease) {}
}
