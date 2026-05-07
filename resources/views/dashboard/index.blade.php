@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="stats-row">
    <div class="stat-card">
        <div class="label">Total Properties</div>
        <div class="value">{{ $stats['properties'] ?? 0 }}</div>
        <div class="sub">Across all types</div>
    </div>
    <div class="stat-card">
        <div class="label">Total Units</div>
        <div class="value">{{ $stats['units'] ?? 0 }}</div>
        <div class="sub">{{ $stats['vacant_units'] ?? 0 }} vacant</div>
    </div>
    <div class="stat-card">
        <div class="label">Active Leases</div>
        <div class="value">{{ $stats['active_leases'] ?? 0 }}</div>
        <div class="sub">Currently running</div>
    </div>
    <div class="stat-card">
        <div class="label">Open Maintenance</div>
        <div class="value">{{ $stats['open_maintenance'] ?? 0 }}</div>
        <div class="sub">Pending requests</div>
    </div>
    <div class="stat-card">
        <div class="label">Payments This Month</div>
        <div class="value">{{ number_format($stats['monthly_payments'] ?? 0) }}</div>
        <div class="sub">KES collected</div>
    </div>
</div>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:1rem;">
    <div class="card">
        <div class="card-title">Recent Payments</div>
        @forelse($recentPayments ?? [] as $payment)
            <div style="display:flex; justify-content:space-between; padding:.6rem 0; border-bottom:1px solid #f1f5f9; font-size:.875rem;">
                <div>
                    <div style="font-weight:500;">{{ $payment->lease->renterProfile->user->name ?? 'N/A' }}</div>
                    <div style="color:#64748b; font-size:.78rem;">{{ $payment->created_at->format('M d, Y') }}</div>
                </div>
                <div style="font-weight:600; color:#16a34a;">KES {{ number_format($payment->amount_cents / 100) }}</div>
            </div>
        @empty
            <p style="color:#94a3b8; font-size:.875rem;">No payments recorded yet.</p>
        @endforelse
    </div>

    <div class="card">
        <div class="card-title">Open Maintenance Requests</div>
        @forelse($openMaintenance ?? [] as $request)
            <div style="display:flex; justify-content:space-between; padding:.6rem 0; border-bottom:1px solid #f1f5f9; font-size:.875rem;">
                <div>
                    <div style="font-weight:500;">{{ $request->title }}</div>
                    <div style="color:#64748b; font-size:.78rem;">Unit {{ $request->unit->unit_number ?? 'N/A' }}</div>
                </div>
                <span style="font-size:.75rem; padding:.2rem .6rem; border-radius:9999px; background:#fef9c3; color:#854d0e;">
                    {{ ucfirst($request->status->value ?? $request->status) }}
                </span>
            </div>
        @empty
            <p style="color:#94a3b8; font-size:.875rem;">No open maintenance requests.</p>
        @endforelse
    </div>
</div>
@endsection
