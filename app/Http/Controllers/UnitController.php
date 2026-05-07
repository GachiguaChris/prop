<?php

namespace App\Http\Controllers;

use App\Enums\LeaseStatus;
use App\Enums\UnitStatus;
use App\Models\Property;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::with('property', 'activeLease.renterProfile')
            ->latest()->paginate(25);

        $summary = [
            'total'       => Unit::count(),
            'vacant'      => Unit::where('status', UnitStatus::Vacant)->count(),
            'occupied'    => Unit::where('status', UnitStatus::Occupied)->count(),
            'maintenance' => Unit::where('status', UnitStatus::UnderMaintenance)->count(),
        ];

        return view('units.index', compact('units', 'summary'));
    }

    public function create()
    {
        $properties = Property::orderBy('name')->get();
        $statuses   = UnitStatus::cases();
        return view('units.create', compact('properties', 'statuses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'unit_number' => 'required|string|max:50',
            'floor'       => 'nullable|integer',
            'bedrooms'    => 'required|integer|min:0',
            'bathrooms'   => 'required|integer|min:0',
            'rent_cents'  => 'required|integer|min:0',
            'status'      => 'required|in:vacant,occupied,under_maintenance',
            'description' => 'nullable|string',
        ]);

        $unit = Unit::create($data);
        return redirect()->route('units.show', $unit)->with('success', 'Unit created.');
    }

    public function show(Unit $unit)
    {
        $unit->load([
            'property',
            'leases.renterProfile',
            'leases.payments',
            'maintenanceRequests' => fn($q) => $q->latest()->limit(5),
        ]);

        $totalRevenue = $unit->leases->flatMap->payments->sum('amount_cents') / 100;
        $activeLease  = $unit->leases->firstWhere('status', LeaseStatus::Active);

        return view('units.show', compact('unit', 'totalRevenue', 'activeLease'));
    }

    public function edit(Unit $unit)
    {
        $properties = Property::orderBy('name')->get();
        $statuses   = UnitStatus::cases();
        return view('units.edit', compact('unit', 'properties', 'statuses'));
    }

    public function update(Request $request, Unit $unit)
    {
        $data = $request->validate([
            'unit_number' => 'required|string|max:50',
            'floor'       => 'nullable|integer',
            'bedrooms'    => 'required|integer|min:0',
            'bathrooms'   => 'required|integer|min:0',
            'rent_cents'  => 'required|integer|min:0',
            'status'      => 'required|in:vacant,occupied,under_maintenance',
            'description' => 'nullable|string',
        ]);

        $unit->update($data);
        return redirect()->route('units.show', $unit)->with('success', 'Unit updated.');
    }

    public function updateStatus(Request $request, Unit $unit)
    {
        $request->validate(['status' => 'required|in:vacant,occupied,under_maintenance']);
        $unit->update(['status' => $request->status]);
        return back()->with('success', 'Unit status updated.');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();
        return redirect()->route('units.index')->with('success', 'Unit deleted.');
    }
}
