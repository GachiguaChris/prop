<?php

namespace App\Providers;

use App\Repositories\Contracts\LeaseRepositoryInterface;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Repositories\Contracts\PropertyRepositoryInterface;
use App\Repositories\LeaseRepository;
use App\Repositories\PaymentRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PropertyRepositoryInterface::class, PropertyRepository::class);
        $this->app->bind(LeaseRepositoryInterface::class, LeaseRepository::class);
        $this->app->bind(PaymentRepositoryInterface::class, PaymentRepository::class);

        // Tenant context — stored as a plain value, overwritten per-request by SetTenantFromUser middleware
        app()->bind('currentTenantId', fn() => null);
    }

    public function boot(): void {}
}
