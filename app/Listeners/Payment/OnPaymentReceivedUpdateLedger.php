<?php

namespace App\Listeners\Payment;

use App\Enums\AccountCode;
use App\Enums\AccountEntryType;
use App\Events\Payment\PaymentReceived;
use App\Models\AccountEntry;

class OnPaymentReceivedUpdateLedger
{
    public function handle(PaymentReceived $event): void
    {
        AccountEntry::create([
            'tenant_id'      => $event->payment->tenant_id,
            'type'           => AccountEntryType::Credit,
            'account_code'   => AccountCode::RentIncome,
            'amount_cents'   => $event->payment->amount_cents,
            'description'    => 'Rent payment received',
            'reference_type' => \App\Models\Payment::class,
            'reference_id'   => $event->payment->id,
            'recorded_at'    => now(),
        ]);
    }
}
