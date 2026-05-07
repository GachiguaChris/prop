<?php

namespace App\Http\Controllers;

use App\Enums\MaintenanceStatus;
use App\Models\MaintenanceRequest;
use App\Models\Unit;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $requests = MaintenanceRequest::with('unit.property')->latest()->get();
        return view('maintenance.index', compact('requests'));
    }

    public function create()
    {
        $units = Unit::with('property')->get();
        return view('maintenance.create', compact('units'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'unit_id'     => 'required|exists:units,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:low,medium,high,urgent',
        ]);

        $data['status'] = MaintenanceStatus::Open->value;

        MaintenanceRequest::create($data);
        return redirect()->route('maintenance.index')->with('success', 'Maintenance request submitted.');
    }

    public function show(MaintenanceRequest $maintenance)
    {
        $maintenance->load('unit.property');
        return view('maintenance.show', compact('maintenance'));
    }

    public function update(Request $request, MaintenanceRequest $maintenance)
    {
        $data = $request->validate([
            'status' => 'required|in:open,assigned,in_progress,pending_inspection,closed,reopened',
        ]);

        $updates = ['status' => $data['status']];

        if ($data['status'] === MaintenanceStatus::Closed->value) {
            $updates['closed_at'] = now();
        }
        if ($data['status'] === MaintenanceStatus::Assigned->value) {
            $updates['assigned_at'] = now();
        }

        $maintenance->update($updates);
        return redirect()->route('maintenance.show', $maintenance)->with('success', 'Status updated.');
    }
}
