@extends('layouts.app')
@section('title', 'Unit ' . $unit->unit_number)
@section('content')
@php $s = $unit->status->value; @endphp

<div class="page-header">
    <h1>Unit {{ $unit->unit_number }} — {{ $unit->property->name ?? '' }}</h1>
    <div style="display:flex;gap:.5rem;align-items:center;">
        @if($s === 'vacant')
            <a href="{{ route('leases.create') }}?unit_id={{ $unit->id }}" class="btn-new">+ Create Lease</a>
        @endif
        <a href="{{ route('inspections.create') }}?unit_id={{ $unit->id }}" class="btn-secondary">+ Inspection</a>
        <a href="{{ route('maintenance.create') }}?unit_id={{ $unit->id }}" class="btn-secondary">+ Maintenance</a>
        <a href="{{ route('units.edit', $unit) }}" class="btn-secondary">Edit</a>
        <a href="{{ route('properties.show', $unit->property) }}" class="btn-secondary">← Property</a>
    </div>
</div>

{{-- Stats --}}
<div class="stats-row">
    <div class="stat-card {{ $s === 'occupied' ? 'green' : ($s === 'vacant' ? 'accent' : 'yellow') }}">
        <div class="label">Status</div>
        <div class="value" style="font-size:1.2rem;">{{ ucfirst(str_replace('_',' ',$s)) }}</div>
    </div>
    <div class="stat-card accent">
        <div class="label">Monthly Rent</div>
        <div class="value" style="font-size:1.2rem;">KES {{ number_format($unit->rent_cents / 100) }}</div>
    </div>
    <div class="stat-card green">
        <div class="label">Total Revenue</div>
        <div class="value" style="font-size:1.2rem;">KES {{ number_format($totalRevenue) }}</div>
        <div class="sub">All time</div>
    </div>
    <div class="stat-card accent">
        <div class="label">Beds / Baths</div>
        <div class="value" style="font-size:1.2rem;">{{ $unit->bedrooms }} / {{ $unit->bathrooms }}</div>
    </div>
    <div class="stat-card accent">
        <div class="label">Floor</div>
        <div class="value" style="font-size:1.2rem;">{{ $unit->floor ?? '—' }}</div>
    </div>
</div>

{{-- Quick status change --}}
<div class="card" style="margin-bottom:1rem;">
    <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
        <span style="font-size:.875rem;font-weight:500;color:#374151;">Quick Status Change:</span>
        <form method="POST" action="{{ route('units.status', $unit) }}" style="display:flex;gap:.5rem;align-items:center;">
            @csrf @method('PATCH')
            <select name="status" style="padding:.4rem .75rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.85rem;font-family:inherit;">
                <option value="vacant"            {{ $s === 'vacant'            ? 'selected':'' }}>Vacant</option>
                <option value="occupied"          {{ $s === 'occupied'          ? 'selected':'' }}>Occupied</option>
                <option value="under_maintenance" {{ $s === 'under_maintenance' ? 'selected':'' }}>Under Maintenance</option>
            </select>
            <button type="submit" class="btn-submit" style="padding:.4rem 1rem;font-size:.85rem;">Update</button>
        </form>
        @if($unit->description)
        <span style="font-size:.85rem;color:#64748b;margin-left:auto;">{{ $unit->description }}</span>
        @endif
    </div>
</div>

{{-- Active lease --}}
@if($activeLease)
<div class="card" style="margin-bottom:1rem;border-left:4px solid #22c55e;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;">
        <div>
            <div class="card-title" style="margin-bottom:.5rem;">Active Lease</div>
            <div style="font-size:.875rem;color:#475569;">
                Renter: <a href="{{ route('renters.show', $activeLease->renterProfile) }}" style="color:#2563eb;font-weight:500;">
                    {{ $activeLease->renterProfile->first_name ?? '' }} {{ $activeLease->renterProfile->last_name ?? '' }}
                </a>
            </div>
            <div style="font-size:.875rem;color:#475569;margin-top:.25rem;">
                {{ $activeLease->starts_at->format('M d, Y') }} → {{ $activeLease->ends_at->format('M d, Y') }}
                <span style="color:{{ $activeLease->ends_at->diffInDays() < 30 ? '#dc2626' : '#64748b' }};">
                    ({{ $activeLease->ends_at->diffForHumans() }})
                </span>
            </div>
        </div>
        <div style="text-align:right;">
            <div style="font-size:1.25rem;font-weight:700;color:#16a34a;">KES {{ number_format($activeLease->rent_cents / 100) }}/mo</div>
            <a href="{{ route('leases.show', $activeLease) }}" class="btn-secondary" style="margin-top:.5rem;display:inline-block;font-size:.8rem;">View Lease</a>
        </div>
    </div>
</div>
@endif

<div class="grid-2">
    {{-- Lease history --}}
    <div class="card">
        <div class="card-title">Lease History</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Renter</th><th>Period</th><th>Rent</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($unit->leases as $lease)
                    @php $ls = $lease->status->value; @endphp
                    <tr>
                        <td>
                            <a href="{{ route('leases.show', $lease) }}" style="color:#2563eb;">
                                {{ $lease->renterProfile->first_name ?? '—' }} {{ $lease->renterProfile->last_name ?? '' }}
                            </a>
                        </td>
                        <td style="font-size:.78rem;color:#64748b;">
                            {{ $lease->starts_at->format('M Y') }} – {{ $lease->ends_at->format('M Y') }}
                        </td>
                        <td>{{ number_format($lease->rent_cents / 100) }}</td>
                        <td><span class="badge {{ $ls === 'active' ? 'badge-green' : ($ls === 'terminated' ? 'badge-red' : 'badge-gray') }}">{{ ucfirst($ls) }}</span></td>
                    </tr>
                    @empty
                    <tr class="empty-row"><td colspan="4">No lease history.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Maintenance history --}}
    <div class="card">
        <div class="card-title">Recent Maintenance</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Issue</th><th>Priority</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                    @forelse($unit->maintenanceRequests as $m)
                    @php
                        $ms = $m->status->value;
                        $mc = match($ms){ 'open'=>'badge-red','assigned','in_progress'=>'badge-yellow','closed'=>'badge-green',default=>'badge-gray' };
                    @endphp
                    <tr>
                        <td><a href="{{ route('maintenance.show', $m) }}" style="color:#2563eb;">{{ $m->title }}</a></td>
                        <td><span class="badge {{ match($m->priority){ 'high','urgent'=>'badge-red','medium'=>'badge-yellow',default=>'badge-gray' } }}">{{ ucfirst($m->priority) }}</span></td>
                        <td><span class="badge {{ $mc }}">{{ ucfirst(str_replace('_',' ',$ms)) }}</span></td>
                        <td style="font-size:.78rem;color:#64748b;">{{ $m->created_at->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr class="empty-row"><td colspan="4">No maintenance requests.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:.75rem;">
            <a href="{{ route('maintenance.create') }}?unit_id={{ $unit->id }}" style="color:#2563eb;font-size:.85rem;">+ Submit request</a>
        </div>
    </div>
</div>
@endsection
