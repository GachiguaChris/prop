<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;

class MpesaCallbackRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'Body.stkCallback.CheckoutRequestID'  => ['required', 'string'],
            'Body.stkCallback.ResultCode'          => ['required', 'integer'],
            'Body.stkCallback.ResultDesc'          => ['required', 'string'],
        ];
    }

    public function validated($key = null, $default = null): array
    {
        $callback = $this->input('Body.stkCallback', []);
        return [
            'CheckoutRequestID'  => $callback['CheckoutRequestID'] ?? null,
            'ResultCode'         => $callback['ResultCode'] ?? null,
            'MpesaReceiptNumber' => data_get($callback, 'CallbackMetadata.Item.0.Value'),
        ];
    }
}
