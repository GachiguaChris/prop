@extends('layouts.app')
@section('title', 'Property Manager Dashboard')
@section('content')

<div class="stats-row">
    <div class="stat-card accent">
        <div class="label">Properties</div>
        <div class="value">{{ $stats['properties'] }}</div>
    </div>
    <div class="stat-card accent">
        <div class="label">Total Units</div>
        <div class="value">{{ $stats['units'] }}</div>
        <div class="sub">{{ $stats['vacant_units'] }} vacant</div>
    </div>
    <div class="stat-card green">
        <div class="label">Active Leases</div>
        <div class="value">{{ $stats['active_leases'] }}</div>
    </div>
    <div class="stat-card yellow">
        <div class="label">Expiring (30 days)</div>
        <div class="value">{{ $stats['expiring_leases'] }}</div>
        <div class="sub">Needs renewal</div>
    </div>
    <div class="stat-card red">
        <div class="label">Open Maintenance</div>
        <div class="value">{{ $stats['open_maintenance'] }}</div>
    </div>
</div>

<div class="grid-2" style="margin-bottom:1rem;">
    <div class="card">
        <div class="card-title">⚠️ Leases Expiring Soon</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Renter</th><th>Unit</th><th>Expires</th></tr></thead>
                <tbody>
                    @forelse($expiringLeases as $l)
                    <tr>
                        <td>{{ $l->renterProfile->first_name ?? '—' }} {{ $l->renterProfile->last_name ?? '' }}</td>
                        <td>{{ $l->unit->unit_number ?? '—' }} — {{ $l->unit->property->name ?? '' }}</td>
                        <td style="color:#dc2626;font-weight:600;">{{ $l->ends_at->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr class="empty-row"><td colspan="3">No leases expiring soon.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-title">🚪 Vacant Units</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Unit</th><th>Property</th><th>Rent (KES)</th></tr></thead>
                <tbody>
                    @forelse($vacantUnits as $u)
                    <tr>
                        <td><a href="{{ route('units.show', $u) }}" style="color:#2563eb;">{{ $u->unit_number }}</a></td>
                        <td>{{ $u->property->name ?? '—' }}</td>
                        <td>{{ number_format($u->rent_cents / 100) }}</td>
                    </tr>
                    @empty
                    <tr class="empty-row"><td colspan="3">No vacant units.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-title">🔧 Open Maintenance Requests</div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Issue</th><th>Unit</th><th>Property</th><th>Priority</th><th>Status</th><th>Submitted</th></tr></thead>
            <tbody>
                @forelse($openMaintenance as $m)
                @php
                    $sc = match($m->status->value){ 'open'=>'badge-red','assigned','in_progress'=>'badge-yellow',default=>'badge-gray' };
                    $pc = match($m->priority){ 'high','urgent'=>'badge-red','medium'=>'badge-yellow',default=>'badge-gray' };
                @endphp
                <tr>
                    <td><a href="{{ route('maintenance.show', $m) }}" style="color:#2563eb;">{{ $m->title }}</a></td>
                    <td>{{ $m->unit->unit_number ?? '—' }}</td>
                    <td>{{ $m->unit->property->name ?? '—' }}</td>
                    <td><span class="badge {{ $pc }}">{{ ucfirst($m->priority) }}</span></td>
                    <td><span class="badge {{ $sc }}">{{ ucfirst(str_replace('_',' ',$m->status->value)) }}</span></td>
                    <td style="color:#64748b;font-size:.8rem;">{{ $m->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="6">No open maintenance requests.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
