@extends('layouts.app')
@section('title', 'Work Orders')
@section('content')
<div class="page-header">
    <h1>Work Orders</h1>
    <a href="{{ route('work-orders.create') }}" class="btn-new">+ New Work Order</a>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Issue</th><th>Unit</th><th>Vendor</th><th>Status</th><th>Cost (KES)</th><th>Completed</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($workOrders as $wo)
                @php $wc = match($wo->status){ 'completed'=>'badge-green','in_progress'=>'badge-yellow','cancelled'=>'badge-red',default=>'badge-gray' }; @endphp
                <tr>
                    <td><a href="{{ route('work-orders.show', $wo) }}" style="color:#2563eb;font-weight:500;">{{ $wo->maintenanceRequest->title ?? '—' }}</a></td>
                    <td>{{ $wo->maintenanceRequest->unit->unit_number ?? '—' }} — {{ $wo->maintenanceRequest->unit->property->name ?? '' }}</td>
                    <td>{{ $wo->vendor->name ?? '<span style="color:#94a3b8;">Unassigned</span>' }}</td>
                    <td><span class="badge {{ $wc }}">{{ ucfirst(str_replace('_',' ',$wo->status)) }}</span></td>
                    <td>{{ $wo->cost_cents > 0 ? number_format($wo->cost_cents / 100) : '—' }}</td>
                    <td style="font-size:.8rem;color:#64748b;">{{ $wo->completed_at?->format('M d, Y') ?? '—' }}</td>
                    <td style="display:flex;gap:.4rem;">
                        <a href="{{ route('work-orders.edit', $wo) }}" class="btn-secondary" style="padding:.3rem .6rem;font-size:.78rem;">Edit</a>
                    </td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="7">No work orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($workOrders->hasPages())
    <div style="padding:1rem;border-top:1px solid #e2e8f0;">{{ $workOrders->links() }}</div>
    @endif
</div>
@endsection
