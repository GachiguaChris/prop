@extends('layouts.app')
@section('title', 'Reports')
@section('content')

{{-- Year filter --}}
<div class="page-header">
    <h1>Reports & Analytics</h1>
    <form method="GET" action="{{ route('reports.index') }}" style="display:flex;gap:.5rem;align-items:center;">
        <select name="year" onchange="this.form.submit()" style="padding:.5rem .85rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.875rem;font-family:inherit;">
            @foreach(range(now()->year, now()->year - 3) as $y)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
    </form>
</div>

{{-- Summary cards --}}
<div class="stats-row">
    <div class="stat-card green">
        <div class="label">Total Revenue {{ $year }}</div>
        <div class="value" style="font-size:1.3rem;">KES {{ number_format($summary['total_revenue']) }}</div>
    </div>
    <div class="stat-card accent">
        <div class="label">Properties</div>
        <div class="value">{{ $summary['total_properties'] }}</div>
    </div>
    <div class="stat-card accent">
        <div class="label">Occupancy Rate</div>
        <div class="value">{{ $summary['occupancy_rate'] }}%</div>
    </div>
    <div class="stat-card green">
        <div class="label">Active Leases</div>
        <div class="value">{{ $summary['active_leases'] }}</div>
    </div>
</div>

{{-- Revenue chart --}}
<div class="card" style="margin-bottom:1rem;">
    <div class="card-title">Monthly Revenue — {{ $year }}</div>
    @php $maxRevenue = $revenueByMonth->max('total') ?: 1; @endphp
    <div style="display:flex;align-items:flex-end;gap:.5rem;height:180px;padding:.5rem 0;">
        @foreach($revenueByMonth as $row)
        @php $height = max(4, round(($row['total'] / $maxRevenue) * 160)); @endphp
        <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:.35rem;">
            <div style="font-size:.7rem;color:#64748b;">
                {{ $row['total'] > 0 ? number_format($row['total'] / 1000, 0).'K' : '' }}
            </div>
            <div style="width:100%;background:{{ $row['total'] > 0 ? '#3b82f6' : '#e2e8f0' }};border-radius:.25rem .25rem 0 0;height:{{ $height }}px;transition:height .3s;"></div>
            <div style="font-size:.72rem;color:#64748b;font-weight:500;">{{ $row['month'] }}</div>
        </div>
        @endforeach
    </div>
</div>

<div class="grid-2">
    {{-- Maintenance breakdown --}}
    <div class="card">
        <div class="card-title">Maintenance Breakdown</div>
        @php
            $mStatuses = ['open'=>'badge-red','assigned'=>'badge-yellow','in_progress'=>'badge-yellow','pending_inspection'=>'badge-blue','closed'=>'badge-green','reopened'=>'badge-red'];
        @endphp
        @forelse($maintenanceStats as $status => $count)
        <div style="display:flex;justify-content:space-between;align-items:center;padding:.6rem 0;border-bottom:1px solid #f1f5f9;">
            <span class="badge {{ $mStatuses[$status] ?? 'badge-gray' }}">{{ ucfirst(str_replace('_',' ',$status)) }}</span>
            <span style="font-weight:700;font-size:1.1rem;">{{ $count }}</span>
        </div>
        @empty
        <p style="color:#94a3b8;font-size:.875rem;">No maintenance data.</p>
        @endforelse
    </div>

    {{-- Top renters --}}
    <div class="card">
        <div class="card-title">Top Renters by Payment — {{ $year }}</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Renter</th><th>Total Paid (KES)</th></tr></thead>
                <tbody>
                    @forelse($topRenters as $row)
                    <tr>
                        <td>{{ $row->lease->renterProfile->first_name ?? '—' }} {{ $row->lease->renterProfile->last_name ?? '' }}</td>
                        <td style="font-weight:600;color:#16a34a;">{{ number_format($row->total / 100) }}</td>
                    </tr>
                    @empty
                    <tr class="empty-row"><td colspan="2">No payment data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
