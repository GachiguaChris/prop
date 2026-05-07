<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Lease;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('lease.renterProfile', 'lease.unit.property')
            ->latest()->paginate(20);
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $leases = Lease::with('renterProfile', 'unit')->where('status', 'active')->get();
        return view('invoices.create', compact('leases'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lease_id'       => 'required|exists:leases,id',
            'amount_cents'   => 'required|integer|min:1',
            'due_date'       => 'required|date',
            'billing_period' => 'required|string|max:7', // e.g. 2024-11
        ]);

        $lease = Lease::find($data['lease_id']);
        $data['renter_profile_id'] = $lease->renter_profile_id;
        $data['paid_cents'] = 0;

        Invoice::create($data);
        return redirect()->route('invoices.index')->with('success', 'Invoice created.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('lease.renterProfile', 'lease.unit.property', 'payments');
        return view('invoices.show', compact('invoice'));
    }
}
