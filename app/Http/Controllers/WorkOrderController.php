<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Models\Vendor;
use App\Models\WorkOrder;
use Illuminate\Http\Request;

class WorkOrderController extends Controller
{
    public function index()
    {
        $workOrders = WorkOrder::with('maintenanceRequest.unit.property', 'vendor')
            ->latest()->paginate(20);
        return view('work-orders.index', compact('workOrders'));
    }

    public function create()
    {
        $maintenance = MaintenanceRequest::with('unit.property')
            ->whereNotIn('status', ['closed'])->get();
        $vendors = Vendor::where('is_active', true)->orderBy('name')->get();
        return view('work-orders.create', compact('maintenance', 'vendors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'maintenance_request_id' => 'required|exists:maintenance_requests,id',
            'vendor_id'              => 'nullable|exists:vendors,id',
            'status'                 => 'required|in:pending,in_progress,completed,cancelled',
            'cost_cents'             => 'nullable|integer|min:0',
            'notes'                  => 'nullable|string',
            'completed_at'           => 'nullable|date',
        ]);

        $data['cost_cents'] = ($data['cost_cents'] ?? 0) * 100;

        WorkOrder::create($data);
        return redirect()->route('work-orders.index')->with('success', 'Work order created.');
    }

    public function show(WorkOrder $workOrder)
    {
        $workOrder->load('maintenanceRequest.unit.property', 'vendor');
        return view('work-orders.show', compact('workOrder'));
    }

    public function edit(WorkOrder $workOrder)
    {
        $maintenance = MaintenanceRequest::with('unit.property')->get();
        $vendors     = Vendor::where('is_active', true)->orderBy('name')->get();
        return view('work-orders.edit', compact('workOrder', 'maintenance', 'vendors'));
    }

    public function update(Request $request, WorkOrder $workOrder)
    {
        $data = $request->validate([
            'vendor_id'    => 'nullable|exists:vendors,id',
            'status'       => 'required|in:pending,in_progress,completed,cancelled',
            'cost_cents'   => 'nullable|integer|min:0',
            'notes'        => 'nullable|string',
            'completed_at' => 'nullable|date',
        ]);

        $data['cost_cents'] = ($data['cost_cents'] ?? 0) * 100;

        if ($data['status'] === 'completed' && empty($data['completed_at'])) {
            $data['completed_at'] = now();
        }

        $workOrder->update($data);
        return redirect()->route('work-orders.show', $workOrder)->with('success', 'Work order updated.');
    }
}
