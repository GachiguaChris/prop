<?php

namespace App\Http\Controllers;

use App\Models\RenterProfile;
use Illuminate\Http\Request;

class RenterController extends Controller
{
    public function index()
    {
        $renters = RenterProfile::with('leases')->latest()->get();
        return view('renters.index', compact('renters'));
    }

    public function create()
    {
        return view('renters.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'email'       => 'nullable|email|max:255',
            'phone'       => 'nullable|string|max:20',
            'national_id' => 'nullable|string|max:50',
        ]);

        $data['kyc_status'] = 'pending';
        RenterProfile::create($data);
        return redirect()->route('renters.index')->with('success', 'Renter profile created.');
    }

    public function show(RenterProfile $renter)
    {
        $renter->load('leases.unit.property', 'leases.payments');
        return view('renters.show', compact('renter'));
    }

    public function edit(RenterProfile $renter)
    {
        return view('renters.edit', compact('renter'));
    }

    public function update(Request $request, RenterProfile $renter)
    {
        $data = $request->validate([
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'email'       => 'nullable|email|max:255',
            'phone'       => 'nullable|string|max:20',
            'national_id' => 'nullable|string|max:50',
        ]);

        $renter->update($data);
        return redirect()->route('renters.show', $renter)->with('success', 'Renter updated.');
    }

    public function updateKyc(Request $request, RenterProfile $renter)
    {
        $request->validate(['kyc_status' => 'required|in:pending,submitted,verified,rejected']);
        $renter->update(['kyc_status' => $request->kyc_status]);
        return back()->with('success', 'KYC status updated.');
    }
}
