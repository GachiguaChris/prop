@extends('layouts.app')
@section('title', 'Maintenance Dashboard')
@section('content')

<div class="stats-row">
    <div class="stat-card red">
        <div class="label">Open</div>
        <div class="value">{{ $stats['open'] }}</div>
        <div class="sub">Unassigned</div>
    </div>
    <div class="stat-card yellow">
        <div class="label">Assigned</div>
        <div class="value">{{ $stats['assigned'] }}</div>
    </div>
    <div class="stat-card yellow">
        <div class="label">In Progress</div>
        <div class="value">{{ $stats['in_progress'] }}</div>
    </div>
    <div class="stat-card green">
        <div class="label">Closed This Month</div>
        <div class="value">{{ $stats['closed_this_month'] }}</div>
    </div>
</div>

<div class="card">
    <div class="card-title">All Active Requests</div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Issue</th><th>Unit</th><th>Property</th><th>Priority</th><th>Status</th><th>Submitted</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($requests as $m)
                @php
                    $sc = match($m->status->value){ 'open'=>'badge-red','assigned','in_progress'=>'badge-yellow','pending_inspection'=>'badge-blue',default=>'badge-gray' };
                    $pc = match($m->priority){ 'urgent'=>'badge-red','high'=>'badge-red','medium'=>'badge-yellow',default=>'badge-gray' };
                @endphp
                <tr>
                    <td style="font-weight:500;">{{ $m->title }}</td>
                    <td>{{ $m->unit->unit_number ?? '—' }}</td>
                    <td>{{ $m->unit->property->name ?? '—' }}</td>
                    <td><span class="badge {{ $pc }}">{{ ucfirst($m->priority) }}</span></td>
                    <td><span class="badge {{ $sc }}">{{ ucfirst(str_replace('_',' ',$m->status->value)) }}</span></td>
                    <td style="color:#64748b;font-size:.8rem;">{{ $m->created_at->format('M d') }}</td>
                    <td>
                        <a href="{{ route('maintenance.show', $m) }}" class="btn-secondary" style="padding:.3rem .75rem;font-size:.78rem;">Update</a>
                    </td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="7">No active maintenance requests. 🎉</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
