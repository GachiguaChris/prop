<?php

namespace App\Providers;

use App\Events\Lease\LeaseSigned;
use App\Events\Lease\LeaseTerminated;
use App\Events\Payment\PaymentReceived;
use App\Listeners\Lease\OnLeaseSignedUpdateUnit;
use App\Listeners\Lease\OnLeaseTerminatedVacateUnit;
use App\Listeners\Payment\OnPaymentReceivedUpdateLedger;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        LeaseSigned::class => [
            OnLeaseSignedUpdateUnit::class,
        ],
        LeaseTerminated::class => [
            OnLeaseTerminatedVacateUnit::class,
        ],
        PaymentReceived::class => [
            OnPaymentReceivedUpdateLedger::class,
        ],
    ];
}
