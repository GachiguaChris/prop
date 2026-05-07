@extends('layouts.app')
@section('title', 'My Portal')
@section('content')

@if(!$profile)
    <div class="card" style="text-align:center;padding:3rem;">
        <div style="font-size:3rem;margin-bottom:1rem;">🏡</div>
        <h2 style="margin-bottom:.5rem;">No renter profile linked</h2>
        <p style="color:#64748b;">Contact your property manager to link your account.</p>
    </div>
@else

@if($activeLease)
<div class="stats-row">
    <div class="stat-card accent">
        <div class="label">My Unit</div>
        <div class="value" style="font-size:1.4rem;">{{ $activeLease->unit->unit_number }}</div>
        <div class="sub">{{ $activeLease->unit->property->name ?? '' }}</div>
    </div>
    <div class="stat-card green">
        <div class="label">Monthly Rent</div>
        <div class="value" style="font-size:1.3rem;">KES {{ number_format($activeLease->rent_cents / 100) }}</div>
    </div>
    <div class="stat-card accent">
        <div class="label">Lease Ends</div>
        <div class="value" style="font-size:1.2rem;">{{ $activeLease->ends_at->format('M d, Y') }}</div>
        <div class="sub">{{ $activeLease->ends_at->diffForHumans() }}</div>
    </div>
    <div class="stat-card {{ $activeLease->ends_at->diffInDays() < 30 ? 'red' : 'yellow' }}">
        <div class="label">Days Remaining</div>
        <div class="value">{{ max(0, $activeLease->ends_at->diffInDays()) }}</div>
    </div>
</div>
@else
<div class="alert alert-error" style="margin-bottom:1.5rem;">You have no active lease at the moment.</div>
@endif

<div class="grid-2">
    <div class="card">
        <div class="card-title">My Recent Payments</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Amount (KES)</th><th>Gateway</th><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($recentPayments as $p)
                    <tr>
                        <td style="font-weight:600;color:#16a34a;">{{ number_format($p->amount_cents / 100) }}</td>
                        <td>{{ ucfirst($p->gateway) }}</td>
                        <td style="color:#64748b;font-size:.8rem;">{{ $p->paid_at?->format('M d, Y') ?? '—' }}</td>
                        <td><span class="badge badge-green">{{ ucfirst($p->status->value) }}</span></td>
                    </tr>
                    @empty
                    <tr class="empty-row"><td colspan="4">No payments recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-title">My Maintenance Requests</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Issue</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                    @forelse($myMaintenance as $m)
                    @php $sc = match($m->status->value){ 'open'=>'badge-red','assigned','in_progress'=>'badge-yellow','closed'=>'badge-green',default=>'badge-gray' }; @endphp
                    <tr>
                        <td>{{ $m->title }}</td>
                        <td><span class="badge {{ $sc }}">{{ ucfirst(str_replace('_',' ',$m->status->value)) }}</span></td>
                        <td style="color:#64748b;font-size:.8rem;">{{ $m->created_at->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr class="empty-row"><td colspan="3">No requests submitted.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:1rem;">
            <a href="{{ route('maintenance.create') }}" class="btn-new" style="font-size:.85rem;">+ Submit New Request</a>
        </div>
    </div>
</div>
@endif
@endsection
