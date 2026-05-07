@extends('layouts.app')
@section('title', 'Lease Details')
@section('content')
@php
    $s = $lease->status->value;
    $totalPaid = $lease->payments->sum('amount_cents');
    $monthsActive = max(1, $lease->starts_at->diffInMonths(now()));
    $expectedPaid = $lease->rent_cents * $monthsActive;
    $pct = $expectedPaid > 0 ? min(100, round(($totalPaid / $expectedPaid) * 100)) : 0;
@endphp

<div class="page-header">
    <h1>Lease — {{ $lease->renterProfile->first_name ?? '' }} {{ $lease->renterProfile->last_name ?? '' }}</h1>
    <div style="display:flex;gap:.5rem;">
        @if($s === 'active')
            <a href="{{ route('payments.create') }}?lease_id={{ $lease->id }}" class="btn-new">+ Record Payment</a>
            <form method="POST" action="{{ route('leases.destroy', $lease) }}" onsubmit="return confirm('Terminate this lease?')">
                @csrf @method('DELETE')
                <button class="btn-danger">Terminate</button>
            </form>
        @endif
        <a href="{{ route('leases.index') }}" class="btn-secondary">← Back</a>
    </div>
</div>

<div class="detail-grid" style="margin-bottom:1.5rem;">
    <div class="card detail-item">
        <div class="label">Status</div>
        <div class="value">
            <span class="badge {{ $s === 'active' ? 'badge-green' : ($s === 'terminated' ? 'badge-red' : 'badge-gray') }}">
                {{ ucfirst($s) }}
            </span>
        </div>
    </div>
    <div class="card detail-item">
        <div class="label">Unit / Property</div>
        <div class="value">
            <a href="{{ route('units.show', $lease->unit) }}" style="color:#2563eb;">{{ $lease->unit->unit_number ?? '—' }}</a>
            — {{ $lease->unit->property->name ?? '' }}
        </div>
    </div>
    <div class="card detail-item">
        <div class="label">Renter</div>
        <div class="value">
            <a href="{{ route('renters.show', $lease->renterProfile) }}" style="color:#2563eb;">
                {{ $lease->renterProfile->first_name ?? '—' }} {{ $lease->renterProfile->last_name ?? '' }}
            </a>
        </div>
    </div>
    <div class="card detail-item"><div class="label">Monthly Rent</div><div class="value">KES {{ number_format($lease->rent_cents / 100) }}</div></div>
    <div class="card detail-item"><div class="label">Deposit</div><div class="value">KES {{ number_format($lease->deposit_cents / 100) }}</div></div>
    <div class="card detail-item"><div class="label">Start Date</div><div class="value">{{ $lease->starts_at->format('M d, Y') }}</div></div>
    <div class="card detail-item">
        <div class="label">End Date</div>
        <div class="value" style="{{ $lease->ends_at->isPast() && $s === 'active' ? 'color:#dc2626;' : '' }}">
            {{ $lease->ends_at->format('M d, Y') }}
            @if($s === 'active') <small style="color:#64748b;">({{ $lease->ends_at->diffForHumans() }})</small> @endif
        </div>
    </div>
    <div class="card detail-item"><div class="label">Signed</div><div class="value">{{ $lease->signed_at?->format('M d, Y') ?? '—' }}</div></div>
</div>

{{-- Payment progress --}}
<div class="card" style="margin-bottom:1rem;">
    <div style="display:flex;justify-content:space-between;margin-bottom:.75rem;">
        <div class="card-title" style="margin:0;">Payment Progress</div>
        <div style="font-size:.875rem;color:#64748b;">
            KES {{ number_format($totalPaid / 100) }} of KES {{ number_format($expectedPaid / 100) }} expected
        </div>
    </div>
    <div style="background:#f1f5f9;border-radius:9999px;height:10px;overflow:hidden;">
        <div style="background:{{ $pct >= 100 ? '#22c55e' : ($pct >= 60 ? '#3b82f6' : '#f59e0b') }};width:{{ $pct }}%;height:100%;border-radius:9999px;transition:width .5s;"></div>
    </div>
    <div style="font-size:.78rem;color:#64748b;margin-top:.4rem;">{{ $pct }}% paid ({{ $lease->payments->count() }} payments)</div>
</div>

<div class="card">
    <div class="card-title">Payment History</div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Date</th><th>Amount (KES)</th><th>Gateway</th><th>Reference</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($lease->payments as $payment)
                <tr>
                    <td>{{ $payment->paid_at?->format('M d, Y') ?? '—' }}</td>
                    <td style="font-weight:600;color:#16a34a;">{{ number_format($payment->amount_cents / 100) }}</td>
                    <td><span class="badge badge-blue">{{ ucfirst($payment->gateway) }}</span></td>
                    <td style="font-size:.78rem;color:#64748b;">{{ $payment->gateway_reference ?? '—' }}</td>
                    <td><span class="badge badge-green">{{ ucfirst($payment->status->value) }}</span></td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="5">No payments recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
