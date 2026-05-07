<?php

namespace App\Services\Payment;

use App\Enums\PaymentStatus;
use App\Events\Payment\PaymentFailed;
use App\Events\Payment\PaymentReceived;
use App\Exceptions\PaymentGatewayException;
use App\Models\Payment;
use App\Repositories\PaymentRepository;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(
        private readonly PaymentRepository $payments,
        private readonly MpesaService $mpesa,
    ) {}

    public function initiatePayment(array $data): Payment
    {
        $existing = $this->payments->findByIdempotencyKey($data['idempotency_key']);
        if ($existing) {
            return $existing;
        }

        return DB::transaction(function () use ($data) {
            $payment = $this->payments->create(array_merge($data, [
                'status' => PaymentStatus::Pending,
            ]));

            if ($data['gateway'] === 'mpesa') {
                $this->mpesa->initiateStk($payment);
            }

            return $payment;
        });
    }

    public function handleMpesaCallback(array $payload): void
    {
        $payment = $this->payments->findByIdempotencyKey($payload['CheckoutRequestID']);

        if (! $payment) {
            return;
        }

        if ($payload['ResultCode'] === 0) {
            $this->payments->update($payment->id, [
                'status'            => PaymentStatus::Completed,
                'gateway_reference' => $payload['MpesaReceiptNumber'],
                'paid_at'           => now(),
            ]);
            event(new PaymentReceived($payment->fresh()));
        } else {
            $this->payments->update($payment->id, ['status' => PaymentStatus::Failed]);
            event(new PaymentFailed($payment->fresh()));
        }
    }
}
