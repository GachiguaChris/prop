<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Models\Lease;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('lease.renterProfile', 'lease.unit.property')
            ->latest()->paginate(20);
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $leases          = Lease::with('renterProfile', 'unit')->where('status', 'active')->get();
        $selectedLeaseId = request('lease_id');
        return view('payments.create', compact('leases', 'selectedLeaseId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lease_id'     => 'required|exists:leases,id',
            'amount_cents' => 'required|integer|min:1',
            'gateway'      => 'required|in:mpesa,cash,bank',
            'phone'        => 'nullable|string|max:20',
            'paid_at'      => 'required|date',
        ]);

        $lease = Lease::find($data['lease_id']);

        Payment::create([
            'lease_id'          => $data['lease_id'],
            'renter_profile_id' => $lease->renter_profile_id,
            'amount_cents'      => $data['amount_cents'],
            'status'            => PaymentStatus::Completed->value,
            'gateway'           => $data['gateway'],
            'gateway_reference' => strtoupper(Str::random(10)),
            'phone'             => $data['phone'] ?? null,
            'idempotency_key'   => (string) Str::uuid(),
            'paid_at'           => $data['paid_at'],
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load('lease.renterProfile', 'lease.unit.property');
        return view('payments.show', compact('payment'));
    }
}
