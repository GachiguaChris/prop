@extends('layouts.app')
@section('title', 'Units')
@section('content')

<div class="page-header">
    <h1>Units</h1>
    <a href="{{ route('units.create') }}" class="btn-new">+ New Unit</a>
</div>

<div class="stats-row">
    <div class="stat-card accent"><div class="label">Total Units</div><div class="value">{{ $summary['total'] }}</div></div>
    <div class="stat-card green"><div class="label">Occupied</div><div class="value">{{ $summary['occupied'] }}</div></div>
    <div class="stat-card yellow"><div class="label">Vacant</div><div class="value">{{ $summary['vacant'] }}</div></div>
    <div class="stat-card red"><div class="label">Under Maintenance</div><div class="value">{{ $summary['maintenance'] }}</div></div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Unit</th><th>Property</th><th>Floor</th><th>Beds/Bath</th><th>Rent (KES)</th><th>Current Renter</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($units as $unit)
                @php $s = $unit->status->value; @endphp
                <tr>
                    <td><a href="{{ route('units.show', $unit) }}" style="color:#2563eb;font-weight:600;">{{ $unit->unit_number }}</a></td>
                    <td><a href="{{ route('properties.show', $unit->property) }}" style="color:#475569;">{{ $unit->property->name ?? '—' }}</a></td>
                    <td>{{ $unit->floor ?? '—' }}</td>
                    <td>{{ $unit->bedrooms }}bd / {{ $unit->bathrooms }}ba</td>
                    <td style="font-weight:500;">{{ number_format($unit->rent_cents / 100) }}</td>
                    <td>
                        @if($unit->activeLease)
                            <a href="{{ route('renters.show', $unit->activeLease->renterProfile) }}" style="color:#2563eb;font-size:.85rem;">
                                {{ $unit->activeLease->renterProfile->first_name ?? '' }} {{ $unit->activeLease->renterProfile->last_name ?? '' }}
                            </a>
                        @else
                            <span style="color:#94a3b8;font-size:.85rem;">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $s === 'vacant' ? 'badge-green' : ($s === 'occupied' ? 'badge-blue' : 'badge-yellow') }}">
                            {{ ucfirst(str_replace('_',' ',$s)) }}
                        </span>
                    </td>
                    <td style="display:flex;gap:.4rem;">
                        <a href="{{ route('units.show', $unit) }}" class="btn-secondary" style="padding:.3rem .6rem;font-size:.78rem;">View</a>
                        <a href="{{ route('units.edit', $unit) }}" class="btn-secondary" style="padding:.3rem .6rem;font-size:.78rem;">Edit</a>
                        @if($s === 'vacant')
                        <a href="{{ route('leases.create') }}?unit_id={{ $unit->id }}" class="btn-new" style="padding:.3rem .6rem;font-size:.78rem;">Lease</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="8">No units found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($units->hasPages())
    <div style="padding:1rem;border-top:1px solid #e2e8f0;">{{ $units->links() }}</div>
    @endif
</div>
@endsection
