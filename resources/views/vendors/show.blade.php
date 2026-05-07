@extends('layouts.app')
@section('title', $vendor->name)
@section('content')
<div class="page-header">
    <h1>{{ $vendor->name }}</h1>
    <div style="display:flex;gap:.5rem;">
        <span class="badge {{ $vendor->is_active ? 'badge-green' : 'badge-gray' }}">{{ $vendor->is_active ? 'Active' : 'Inactive' }}</span>
        <a href="{{ route('vendors.edit', $vendor) }}" class="btn-secondary">Edit</a>
        <a href="{{ route('vendors.index') }}" class="btn-secondary">← Back</a>
    </div>
</div>

<div class="detail-grid" style="margin-bottom:1.5rem;">
    <div class="card detail-item"><div class="label">Specialisation</div><div class="value">{{ $vendor->specialisation ?? '—' }}</div></div>
    <div class="card detail-item"><div class="label">Phone</div><div class="value">{{ $vendor->phone ?? '—' }}</div></div>
    <div class="card detail-item"><div class="label">Email</div><div class="value">{{ $vendor->email ?? '—' }}</div></div>
    <div class="card detail-item">
        <div class="label">Total Work Orders</div>
        <div class="value">{{ $vendor->workOrders->count() }}</div>
    </div>
    @php $totalCost = $vendor->workOrders->sum('cost_cents'); @endphp
    <div class="card detail-item">
        <div class="label">Total Cost</div>
        <div class="value">KES {{ number_format($totalCost / 100) }}</div>
    </div>
</div>

<div class="card">
    <div class="card-title">Work Order History</div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Issue</th><th>Unit</th><th>Property</th><th>Status</th><th>Cost (KES)</th><th>Completed</th></tr></thead>
            <tbody>
                @forelse($vendor->workOrders as $wo)
                @php $ws = $wo->status; $wc = match($ws){ 'completed'=>'badge-green','in_progress'=>'badge-yellow','cancelled'=>'badge-red',default=>'badge-gray' }; @endphp
                <tr>
                    <td>{{ $wo->maintenanceRequest->title ?? '—' }}</td>
                    <td>{{ $wo->maintenanceRequest->unit->unit_number ?? '—' }}</td>
                    <td>{{ $wo->maintenanceRequest->unit->property->name ?? '—' }}</td>
                    <td><span class="badge {{ $wc }}">{{ ucfirst(str_replace('_',' ',$ws)) }}</span></td>
                    <td>{{ $wo->cost_cents > 0 ? number_format($wo->cost_cents / 100) : '—' }}</td>
                    <td style="color:#64748b;font-size:.85rem;">{{ $wo->completed_at?->format('M d, Y') ?? '—' }}</td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="6">No work orders assigned yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
