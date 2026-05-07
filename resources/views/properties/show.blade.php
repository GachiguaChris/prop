@extends('layouts.app')
@section('title', $property->name)
@section('content')

<div class="page-header">
    <h1>{{ $property->name }}</h1>
    <div style="display:flex;gap:.5rem;">
        <a href="{{ route('units.create') }}?property_id={{ $property->id }}" class="btn-new">+ Add Unit</a>
        <a href="{{ route('properties.edit', $property) }}" class="btn-secondary">Edit</a>
        <a href="{{ route('properties.index') }}" class="btn-secondary">← Back</a>
    </div>
</div>

{{-- Stats --}}
<div class="stats-row">
    <div class="stat-card accent"><div class="label">Total Units</div><div class="value">{{ $stats['total'] }}</div></div>
    <div class="stat-card green"><div class="label">Occupied</div><div class="value">{{ $stats['occupied'] }}</div></div>
    <div class="stat-card yellow"><div class="label">Vacant</div><div class="value">{{ $stats['vacant'] }}</div></div>
    <div class="stat-card red"><div class="label">Under Maintenance</div><div class="value">{{ $stats['maintenance'] }}</div></div>
    <div class="stat-card green">
        <div class="label">Monthly Rent Income</div>
        <div class="value" style="font-size:1.2rem;">KES {{ number_format($stats['monthly_rent']) }}</div>
        <div class="sub">From occupied units</div>
    </div>
</div>

{{-- Property details --}}
<div class="card" style="margin-bottom:1rem;">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;">
        <div><div style="font-size:.75rem;color:#64748b;text-transform:uppercase;letter-spacing:.04em;">Type</div><div style="font-weight:500;margin-top:.25rem;">{{ ucfirst(str_replace('_',' ',$property->type->value)) }}</div></div>
        <div><div style="font-size:.75rem;color:#64748b;text-transform:uppercase;letter-spacing:.04em;">Address</div><div style="font-weight:500;margin-top:.25rem;">{{ $property->address }}</div></div>
        <div><div style="font-size:.75rem;color:#64748b;text-transform:uppercase;letter-spacing:.04em;">City</div><div style="font-weight:500;margin-top:.25rem;">{{ $property->city }}, {{ $property->country }}</div></div>
        @if($property->description)
        <div style="grid-column:1/-1;"><div style="font-size:.75rem;color:#64748b;text-transform:uppercase;letter-spacing:.04em;">Description</div><div style="margin-top:.25rem;color:#475569;">{{ $property->description }}</div></div>
        @endif
    </div>
</div>

{{-- Unit cards --}}
<div class="card-title" style="margin-bottom:.75rem;">Units</div>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1rem;">
    @forelse($property->units as $unit)
    @php
        $s = $unit->status->value;
        $borderColor = match($s){ 'occupied'=>'#22c55e','vacant'=>'#3b82f6',default=>'#f59e0b' };
        $activeLease = $unit->activeLease;
    @endphp
    <div style="background:#fff;border:1px solid #e2e8f0;border-top:3px solid {{ $borderColor }};border-radius:.75rem;padding:1.25rem;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.75rem;">
            <div>
                <div style="font-weight:700;font-size:1.05rem;">Unit {{ $unit->unit_number }}</div>
                <div style="font-size:.78rem;color:#64748b;">Floor {{ $unit->floor ?? '—' }} · {{ $unit->bedrooms }}bd / {{ $unit->bathrooms }}ba</div>
            </div>
            <span class="badge {{ $s === 'occupied' ? 'badge-green' : ($s === 'vacant' ? 'badge-blue' : 'badge-yellow') }}">
                {{ ucfirst(str_replace('_',' ',$s)) }}
            </span>
        </div>
        <div style="font-size:.875rem;color:#1e293b;font-weight:600;margin-bottom:.5rem;">
            KES {{ number_format($unit->rent_cents / 100) }}<span style="font-weight:400;color:#64748b;">/mo</span>
        </div>
        @if($activeLease)
        <div style="font-size:.78rem;color:#475569;background:#f8fafc;border-radius:.375rem;padding:.4rem .6rem;margin-bottom:.75rem;">
            👤 {{ $activeLease->renterProfile->first_name ?? '' }} {{ $activeLease->renterProfile->last_name ?? '' }}
            · Ends {{ $activeLease->ends_at->format('M Y') }}
        </div>
        @endif
        @if($unit->maintenanceRequests->count())
        <div style="font-size:.75rem;color:#dc2626;margin-bottom:.5rem;">
            ⚠️ {{ $unit->maintenanceRequests->count() }} open maintenance request(s)
        </div>
        @endif
        <div style="display:flex;gap:.4rem;margin-top:.5rem;">
            <a href="{{ route('units.show', $unit) }}" class="btn-secondary" style="flex:1;text-align:center;padding:.35rem;font-size:.78rem;">View</a>
            <a href="{{ route('units.edit', $unit) }}" class="btn-secondary" style="padding:.35rem .7rem;font-size:.78rem;">Edit</a>
            @if($s === 'vacant')
            <a href="{{ route('leases.create') }}?unit_id={{ $unit->id }}" class="btn-new" style="padding:.35rem .7rem;font-size:.78rem;">Lease</a>
            @endif
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1;text-align:center;padding:2rem;color:#94a3b8;">
        No units yet. <a href="{{ route('units.create') }}?property_id={{ $property->id }}" style="color:#2563eb;">Add the first unit</a>.
    </div>
    @endforelse
</div>
@endsection
