<?php

namespace App\Http\Controllers;

use App\Enums\PropertyType;
use App\Enums\UnitStatus;
use App\Models\Property;
use App\Models\Unit;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::withCount([
            'units',
            'units as vacant_count'    => fn($q) => $q->where('status', UnitStatus::Vacant),
            'units as occupied_count'  => fn($q) => $q->where('status', UnitStatus::Occupied),
            'units as maintenance_count' => fn($q) => $q->where('status', UnitStatus::UnderMaintenance),
        ])->latest()->get();

        $totals = [
            'properties' => $properties->count(),
            'units'      => $properties->sum('units_count'),
            'vacant'     => $properties->sum('vacant_count'),
            'occupied'   => $properties->sum('occupied_count'),
        ];

        return view('properties.index', compact('properties', 'totals'));
    }

    public function create()
    {
        return view('properties.create', ['types' => PropertyType::cases()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'address'     => 'required|string',
            'city'        => 'required|string|max:100',
            'country'     => 'required|string|max:100',
            'type'        => 'required|in:residential,commercial,mixed_use',
            'description' => 'nullable|string',
        ]);

        $property = Property::create($data);
        return redirect()->route('properties.show', $property)->with('success', 'Property created.');
    }

    public function show(Property $property)
    {
        $property->load([
            'units.activeLease.renterProfile',
            'units.maintenanceRequests' => fn($q) => $q->where('status', '!=', 'closed'),
        ]);

        $stats = [
            'total'       => $property->units->count(),
            'vacant'      => $property->units->where('status', UnitStatus::Vacant)->count(),
            'occupied'    => $property->units->where('status', UnitStatus::Occupied)->count(),
            'maintenance' => $property->units->where('status', UnitStatus::UnderMaintenance)->count(),
            'monthly_rent'=> $property->units->where('status', UnitStatus::Occupied)->sum('rent_cents') / 100,
        ];

        return view('properties.show', compact('property', 'stats'));
    }

    public function edit(Property $property)
    {
        return view('properties.edit', ['property' => $property, 'types' => PropertyType::cases()]);
    }

    public function update(Request $request, Property $property)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'address'     => 'required|string',
            'city'        => 'required|string|max:100',
            'country'     => 'required|string|max:100',
            'type'        => 'required|in:residential,commercial,mixed_use',
            'description' => 'nullable|string',
        ]);

        $property->update($data);
        return redirect()->route('properties.show', $property)->with('success', 'Property updated.');
    }

    public function destroy(Property $property)
    {
        $property->delete();
        return redirect()->route('properties.index')->with('success', 'Property deleted.');
    }
}
