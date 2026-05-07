<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\InitiatePaymentRequest;
use App\Http\Requests\Payment\MpesaCallbackRequest;
use App\Services\Payment\PaymentService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $service) {}

    public function initiate(InitiatePaymentRequest $request): JsonResponse
    {
        $payment = $this->service->initiatePayment(
            array_merge($request->validated(), ['tenant_id' => app('currentTenantId')])
        );
        return ApiResponse::success($payment, 'Payment initiated', 202);
    }

    public function mpesaCallback(MpesaCallbackRequest $request): JsonResponse
    {
        $this->service->handleMpesaCallback($request->validated());
        return ApiResponse::success(null, 'Callback processed');
    }
}
