@extends('layouts.app')
@section('title', 'Maintenance')
@section('content')
<div class="page-header">
    <h1>Maintenance Requests</h1>
    <a href="{{ route('maintenance.create') }}" class="btn-new">+ New Request</a>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Title</th><th>Unit</th><th>Property</th><th>Priority</th><th>Status</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($requests as $req)
                @php
                    $s = $req->status->value;
                    $badgeClass = match($s) {
                        'open' => 'badge-red',
                        'assigned', 'in_progress' => 'badge-yellow',
                        'closed' => 'badge-green',
                        default => 'badge-gray',
                    };
                    $pClass = match($req->priority) { 'high','urgent' => 'badge-red', 'medium' => 'badge-yellow', default => 'badge-gray' };
                @endphp
                <tr>
                    <td><a href="{{ route('maintenance.show', $req) }}" style="color:#2563eb;font-weight:500;">{{ $req->title }}</a></td>
                    <td>{{ $req->unit->unit_number ?? '—' }}</td>
                    <td>{{ $req->unit->property->name ?? '—' }}</td>
                    <td><span class="badge {{ $pClass }}">{{ ucfirst($req->priority) }}</span></td>
                    <td><span class="badge {{ $badgeClass }}">{{ ucfirst(str_replace('_',' ',$s)) }}</span></td>
                    <td>{{ $req->created_at->format('M d, Y') }}</td>
                    <td><a href="{{ route('maintenance.show', $req) }}" class="btn-secondary">View</a></td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="7">No maintenance requests.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
