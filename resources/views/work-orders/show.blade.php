@extends('layouts.app')
@section('title', 'Work Order')
@section('content')
@php $wc = match($workOrder->status){ 'completed'=>'badge-green','in_progress'=>'badge-yellow','cancelled'=>'badge-red',default=>'badge-gray' }; @endphp
<div class="page-header">
    <h1>Work Order</h1>
    <div style="display:flex;gap:.5rem;">
        <span class="badge {{ $wc }}" style="font-size:.85rem;padding:.3rem .9rem;">{{ ucfirst(str_replace('_',' ',$workOrder->status)) }}</span>
        <a href="{{ route('work-orders.edit', $workOrder) }}" class="btn-secondary">Edit</a>
        <a href="{{ route('work-orders.index') }}" class="btn-secondary">← Back</a>
    </div>
</div>
<div class="detail-grid">
    <div class="card detail-item"><div class="label">Issue</div><div class="value">{{ $workOrder->maintenanceRequest->title ?? '—' }}</div></div>
    <div class="card detail-item"><div class="label">Unit</div><div class="value">{{ $workOrder->maintenanceRequest->unit->unit_number ?? '—' }} — {{ $workOrder->maintenanceRequest->unit->property->name ?? '' }}</div></div>
    <div class="card detail-item"><div class="label">Vendor</div><div class="value">{{ $workOrder->vendor->name ?? 'Unassigned' }}</div></div>
    <div class="card detail-item"><div class="label">Cost</div><div class="value">{{ $workOrder->cost_cents > 0 ? 'KES '.number_format($workOrder->cost_cents/100) : '—' }}</div></div>
    <div class="card detail-item"><div class="label">Completed</div><div class="value">{{ $workOrder->completed_at?->format('M d, Y') ?? '—' }}</div></div>
    <div class="card detail-item"><div class="label">Created</div><div class="value">{{ $workOrder->created_at->format('M d, Y') }}</div></div>
</div>
@if($workOrder->notes)
<div class="card" style="margin-top:1rem;">
    <div class="card-title">Notes</div>
    <p style="color:#475569;line-height:1.7;">{{ $workOrder->notes }}</p>
</div>
@endif
@endsection
