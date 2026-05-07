<?php

namespace App\Services\Accounting;

use App\Enums\AccountCode;
use App\Enums\AccountEntryType;
use App\Models\AccountEntry;
use App\Models\Invoice;
use App\Models\Payment;

class LedgerService
{
    public function recordPaymentCredit(Payment $payment): void
    {
        AccountEntry::create([
            'tenant_id'      => $payment->tenant_id,
            'type'           => AccountEntryType::Credit,
            'account_code'   => AccountCode::RentIncome,
            'amount_cents'   => $payment->amount_cents,
            'description'    => 'Rent payment received',
            'reference_type' => Payment::class,
            'reference_id'   => $payment->id,
            'recorded_at'    => now(),
        ]);
    }

    public function recordInvoiceDebit(Invoice $invoice): void
    {
        AccountEntry::create([
            'tenant_id'      => $invoice->tenant_id,
            'type'           => AccountEntryType::Debit,
            'account_code'   => AccountCode::AccountsReceivable,
            'amount_cents'   => $invoice->amount_cents,
            'description'    => "Invoice {$invoice->id} for period {$invoice->billing_period}",
            'reference_type' => Invoice::class,
            'reference_id'   => $invoice->id,
            'recorded_at'    => now(),
        ]);
    }

    public function reverseEntry(string $entryId, string $reason): AccountEntry
    {
        $original = AccountEntry::findOrFail($entryId);

        return AccountEntry::create([
            'tenant_id'      => $original->tenant_id,
            'type'           => $original->type === AccountEntryType::Credit
                                    ? AccountEntryType::Debit
                                    : AccountEntryType::Credit,
            'account_code'   => $original->account_code,
            'amount_cents'   => $original->amount_cents,
            'description'    => "Reversal of entry {$entryId}: {$reason}",
            'reference_type' => AccountEntry::class,
            'reference_id'   => $original->id,
            'recorded_at'    => now(),
        ]);
    }
}
