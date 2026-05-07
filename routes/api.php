<?php

use App\Http\Controllers\Api\V1\LeaseController;
use App\Http\Controllers\Api\V1\MaintenanceController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\PropertyController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:api', 'tenant.active', 'throttle:api'])->prefix('v1')->group(function () {

    // Properties & Units
    Route::apiResource('properties', PropertyController::class);
    Route::get('properties/{property}/units', [PropertyController::class, 'units']);
    Route::post('properties/{property}/units', [PropertyController::class, 'storeUnit']);
    Route::put('units/{unit}', [PropertyController::class, 'updateUnit']);

    // Leases
    Route::post('leases', [LeaseController::class, 'store']);
    Route::post('leases/{lease}/sign', [LeaseController::class, 'sign']);
    Route::post('leases/{lease}/terminate', [LeaseController::class, 'terminate']);

    // Payments
    Route::post('payments', [PaymentController::class, 'initiate'])
        ->middleware('idempotency');

    // Maintenance
    Route::post('maintenance', [MaintenanceController::class, 'store']);
    Route::post('maintenance/{request}/assign', [MaintenanceController::class, 'assign']);
    Route::post('maintenance/{request}/close', [MaintenanceController::class, 'close']);
});
