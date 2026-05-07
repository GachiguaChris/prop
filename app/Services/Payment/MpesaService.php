<?php

namespace App\Services\Payment;

use App\Models\Payment;
use Illuminate\Support\Facades\Http;

class MpesaService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('mpesa.env') === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }

    public function initiateStk(Payment $payment): array
    {
        $token     = $this->getAccessToken();
        $timestamp = now()->format('YmdHis');
        $password  = base64_encode(config('mpesa.shortcode') . config('mpesa.passkey') . $timestamp);

        $response = Http::withToken($token)->post("{$this->baseUrl}/mpesa/stkpush/v1/processrequest", [
            'BusinessShortCode' => config('mpesa.shortcode'),
            'Password'          => $password,
            'Timestamp'         => $timestamp,
            'TransactionType'   => 'CustomerPayBillOnline',
            'Amount'            => (int) ceil($payment->amount_cents / 100),
            'PartyA'            => $payment->phone,
            'PartyB'            => config('mpesa.shortcode'),
            'PhoneNumber'       => $payment->phone,
            'CallBackURL'       => config('mpesa.callback_url'),
            'AccountReference'  => $payment->id,
            'TransactionDesc'   => 'Rent Payment',
        ]);

        if (! $response->successful()) {
            throw new \App\Exceptions\PaymentGatewayException('M-Pesa STK push failed: ' . $response->body());
        }

        return $response->json();
    }

    private function getAccessToken(): string
    {
        $response = Http::withBasicAuth(config('mpesa.consumer_key'), config('mpesa.consumer_secret'))
            ->get("{$this->baseUrl}/oauth/v1/generate?grant_type=client_credentials");

        return $response->json('access_token');
    }
}
