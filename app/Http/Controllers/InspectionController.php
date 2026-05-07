<?php

namespace App\Http\Controllers;

use App\Enums\InspectionType;
use App\Models\Inspection;
use App\Models\Unit;
use Illuminate\Http\Request;

class InspectionController extends Controller
{
    public function index()
    {
        $inspections = Inspection::with('unit.property')->withCount('items')->latest('conducted_at')->paginate(20);
        return view('inspections.index', compact('inspections'));
    }

    public function create()
    {
        $units = Unit::with('property')->orderBy('unit_number')->get();
        $types = InspectionType::cases();
        return view('inspections.create', compact('units', 'types'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'unit_id'      => 'required|exists:units,id',
            'type'         => 'required|in:move_in,move_out,periodic',
            'conducted_by' => 'required|string|max:255',
            'conducted_at' => 'required|date',
            'notes'        => 'nullable|string',
            'items'        => 'nullable|array',
            'items.*.area'      => 'required_with:items|string|max:100',
            'items.*.condition' => 'required_with:items|in:good,fair,poor,damaged',
            'items.*.notes'     => 'nullable|string',
        ]);

        $inspection = Inspection::create([
            'unit_id'      => $data['unit_id'],
            'type'         => $data['type'],
            'conducted_by' => $data['conducted_by'],
            'conducted_at' => $data['conducted_at'],
            'notes'        => $data['notes'] ?? null,
        ]);

        foreach ($data['items'] ?? [] as $item) {
            $inspection->items()->create([
                'area'      => $item['area'],
                'condition' => $item['condition'],
                'notes'     => $item['notes'] ?? null,
            ]);
        }

        return redirect()->route('inspections.show', $inspection)->with('success', 'Inspection recorded.');
    }

    public function show(Inspection $inspection)
    {
        $inspection->load('unit.property', 'items');
        return view('inspections.show', compact('inspection'));
    }
}
