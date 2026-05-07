@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')

<div class="stats-row">
    <div class="stat-card accent">
        <div class="label">Properties</div>
        <div class="value">{{ $stats['properties'] }}</div>
        <div class="sub">Total managed</div>
    </div>
    <div class="stat-card accent">
        <div class="label">Units</div>
        <div class="value">{{ $stats['units'] }}</div>
        <div class="sub">{{ $stats['vacant_units'] }} vacant · {{ $stats['occupied_units'] }} occupied</div>
    </div>
    <div class="stat-card green">
        <div class="label">Active Leases</div>
        <div class="value">{{ $stats['active_leases'] }}</div>
        <div class="sub">Currently running</div>
    </div>
    <div class="stat-card green">
        <div class="label">Revenue This Month</div>
        <div class="value" style="font-size:1.3rem;">KES {{ number_format($stats['monthly_revenue']) }}</div>
        <div class="sub">{{ $stats['total_payments'] ?? '' }} payments</div>
    </div>
    <div class="stat-card red">
        <div class="label">Open Maintenance</div>
        <div class="value">{{ $stats['open_maintenance'] }}</div>
        <div class="sub">Pending resolution</div>
    </div>
    <div class="stat-card yellow">
        <div class="label">Total Renters</div>
        <div class="value">{{ $stats['total_renters'] }}</div>
        <div class="sub">Registered profiles</div>
    </div>
</div>

<div class="grid-2" style="margin-bottom:1rem;">
    <div class="card">
        <div class="card-title">Recent Payments</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Renter</th><th>Amount (KES)</th><th>Date</th></tr></thead>
                <tbody>
                    @forelse($recentPayments as $p)
                    <tr>
                        <td>{{ $p->lease->renterProfile->first_name ?? '—' }} {{ $p->lease->renterProfile->last_name ?? '' }}</td>
                        <td style="color:#16a34a;font-weight:600;">{{ number_format($p->amount_cents / 100) }}</td>
                        <td style="color:#64748b;font-size:.8rem;">{{ $p->paid_at?->format('M d, Y') ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr class="empty-row"><td colspan="3">No payments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Open Maintenance</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Issue</th><th>Unit</th><th>Priority</th></tr></thead>
                <tbody>
                    @forelse($openMaintenance as $m)
                    @php $pc = match($m->priority){ 'high','urgent'=>'badge-red','medium'=>'badge-yellow',default=>'badge-gray' }; @endphp
                    <tr>
                        <td>{{ $m->title }}</td>
                        <td style="color:#64748b;">{{ $m->unit->unit_number ?? '—' }}</td>
                        <td><span class="badge {{ $pc }}">{{ ucfirst($m->priority) }}</span></td>
                    </tr>
                    @empty
                    <tr class="empty-row"><td colspan="3">No open requests.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-title">Recent Leases</div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Renter</th><th>Unit</th><th>Property</th><th>Rent (KES)</th><th>Ends</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($recentLeases as $l)
                @php $s = $l->status->value; @endphp
                <tr>
                    <td>{{ $l->renterProfile->first_name ?? '—' }} {{ $l->renterProfile->last_name ?? '' }}</td>
                    <td>{{ $l->unit->unit_number ?? '—' }}</td>
                    <td>{{ $l->unit->property->name ?? '—' }}</td>
                    <td>{{ number_format($l->rent_cents / 100) }}</td>
                    <td>{{ $l->ends_at->format('M d, Y') }}</td>
                    <td><span class="badge {{ $s === 'active' ? 'badge-green' : 'badge-gray' }}">{{ ucfirst($s) }}</span></td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="6">No leases found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
