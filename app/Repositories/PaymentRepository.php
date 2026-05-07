<?php

namespace App\Repositories;

use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function findById(string $id): Payment
    {
        return Payment::findOrFail($id);
    }

    public function findByIdempotencyKey(string $key): ?Payment
    {
        return Payment::where('idempotency_key', $key)->first();
    }

    public function create(array $data): Payment
    {
        return Payment::create($data);
    }

    public function update(string $id, array $data): Payment
    {
        $payment = $this->findById($id);
        $payment->update($data);
        return $payment->fresh();
    }
}
