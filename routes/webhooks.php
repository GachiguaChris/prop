<?php

use App\Http\Controllers\Api\V1\PaymentController;
use Illuminate\Support\Facades\Route;

// Excluded from CSRF and auth — verified by IP whitelist middleware
Route::middleware(['mpesa.whitelist'])->group(function () {
    Route::post('webhooks/mpesa', [PaymentController::class, 'mpesaCallback']);
});
