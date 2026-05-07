<?php

namespace App\Http\Controllers;

use App\Enums\LeaseStatus;
use App\Models\Lease;
use App\Models\RenterProfile;
use App\Models\Unit;
use Illuminate\Http\Request;

class LeaseController extends Controller
{
    public function index()
    {
        $leases = Lease::with('unit.property', 'renterProfile')->latest()->get();
        return view('leases.index', compact('leases'));
    }

    public function create()
    {
        $units   = Unit::where('status', 'vacant')->get();
        $renters = RenterProfile::all();
        return view('leases.create', compact('units', 'renters'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'unit_id'           => 'required|exists:units,id',
            'renter_profile_id' => 'required|exists:renter_profiles,id',
            'rent_cents'        => 'required|integer|min:1',
            'deposit_cents'     => 'required|integer|min:0',
            'starts_at'         => 'required|date',
            'ends_at'           => 'required|date|after:starts_at',
        ]);

        $data['status'] = LeaseStatus::Active->value;
        $data['signed_at'] = now();

        $lease = Lease::create($data);

        Unit::find($data['unit_id'])->update(['status' => 'occupied']);

        return redirect()->route('leases.index')->with('success', 'Lease created.');
    }

    public function show(Lease $lease)
    {
        $lease->load('unit.property', 'renterProfile', 'payments', 'invoices');
        return view('leases.show', compact('lease'));
    }

    public function destroy(Lease $lease)
    {
        $lease->update(['status' => LeaseStatus::Terminated->value, 'terminated_at' => now()]);
        $lease->unit->update(['status' => 'vacant']);
        return redirect()->route('leases.index')->with('success', 'Lease terminated.');
    }
}
