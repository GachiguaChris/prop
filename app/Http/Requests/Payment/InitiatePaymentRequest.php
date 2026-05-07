<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;

class InitiatePaymentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'lease_id'        => ['required', 'uuid', 'exists:leases,id'],
            'invoice_id'      => ['nullable', 'uuid', 'exists:invoices,id'],
            'amount_cents'    => ['required', 'integer', 'min:1'],
            'gateway'         => ['required', 'string', 'in:mpesa,stripe'],
            'phone'           => ['required_if:gateway,mpesa', 'nullable', 'string'],
            'idempotency_key' => ['required', 'string', 'max:100'],
        ];
    }
}
