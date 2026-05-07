@extends('layouts.app')
@section('title', 'Audit Log')
@section('content')
<div class="page-header">
    <h1>Audit Log</h1>
</div>

<div class="card" style="margin-bottom:1rem;">
    <form method="GET" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:flex-end;">
        <div class="form-group" style="margin:0;flex:1;min-width:140px;">
            <label style="font-size:.78rem;">Event</label>
            <select name="event" style="padding:.45rem .75rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.85rem;font-family:inherit;background:#fff;">
                <option value="">All events</option>
                <option value="created"  {{ request('event') === 'created'  ? 'selected':'' }}>Created</option>
                <option value="updated"  {{ request('event') === 'updated'  ? 'selected':'' }}>Updated</option>
                <option value="deleted"  {{ request('event') === 'deleted'  ? 'selected':'' }}>Deleted</option>
            </select>
        </div>
        <div class="form-group" style="margin:0;flex:1;min-width:140px;">
            <label style="font-size:.78rem;">Model</label>
            <input type="text" name="model" value="{{ request('model') }}" placeholder="e.g. Property, Lease" style="padding:.45rem .75rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.85rem;font-family:inherit;">
        </div>
        <div class="form-group" style="margin:0;flex:1;min-width:140px;">
            <label style="font-size:.78rem;">User</label>
            <select name="user_id" style="padding:.45rem .75rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.85rem;font-family:inherit;background:#fff;">
                <option value="">All users</option>
                @foreach($users as $u)
                <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected':'' }}>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-submit" style="padding:.5rem 1.25rem;">Filter</button>
        <a href="{{ route('audit.index') }}" class="btn-secondary">Reset</a>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Time</th><th>User</th><th>Event</th><th>Model</th><th>Record ID</th><th>Changes</th></tr></thead>
            <tbody>
                @forelse($logs as $log)
                @php
                    $ec = match($log->event){ 'created'=>'badge-green','deleted'=>'badge-red',default=>'badge-yellow' };
                @endphp
                <tr>
                    <td style="font-size:.78rem;color:#64748b;white-space:nowrap;">{{ \Carbon\Carbon::parse($log->created_at)->format('M d, Y H:i') }}</td>
                    <td style="font-size:.82rem;">{{ $log->user->name ?? 'System' }}</td>
                    <td><span class="badge {{ $ec }}">{{ ucfirst($log->event) }}</span></td>
                    <td style="font-size:.8rem;color:#475569;">{{ class_basename($log->model_type) }}</td>
                    <td style="font-size:.72rem;color:#94a3b8;font-family:monospace;">{{ substr($log->model_id, 0, 12) }}…</td>
                    <td style="font-size:.75rem;color:#64748b;max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        @if($log->payload)
                            {{ collect($log->payload)->keys()->join(', ') }}
                        @else —
                        @endif
                    </td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="6">No audit entries found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
    <div style="padding:1rem;border-top:1px solid #e2e8f0;">{{ $logs->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
