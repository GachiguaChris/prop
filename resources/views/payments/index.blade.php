@extends('layouts.app')
@section('title', 'Payments')
@section('content')
<div class="page-header">
    <h1>Payments</h1>
    <a href="{{ route('payments.create') }}" class="btn-new">+ Record Payment</a>
</div>

@php $monthTotal = $payments->getCollection()->filter(fn($p) => $p->paid_at && $p->paid_at->isCurrentMonth())->sum('amount_cents'); @endphp
@if($monthTotal > 0)
<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:.5rem;padding:.75rem 1.25rem;margin-bottom:1rem;font-size:.875rem;color:#166534;">
    💰 This month: <strong>KES {{ number_format($monthTotal / 100) }}</strong> collected
</div>
@endif

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Renter</th>
                    <th>Unit</th>
                    <th>Property</th>
                    <th>Amount (KES)</th>
                    <th>Gateway</th>
                    <th>Reference</th>
                    <th>Paid At</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->lease->renterProfile->first_name ?? '—' }} {{ $payment->lease->renterProfile->last_name ?? '' }}</td>
                    <td>{{ $payment->lease->unit->unit_number ?? '—' }}</td>
                    <td>{{ $payment->lease->unit->property->name ?? '—' }}</td>
                    <td style="font-weight:600;color:#16a34a;">{{ number_format($payment->amount_cents / 100) }}</td>
                    <td><span class="badge badge-blue">{{ ucfirst($payment->gateway) }}</span></td>
                    <td style="font-size:.78rem;color:#64748b;">{{ $payment->gateway_reference ?? '—' }}</td>
                    <td style="font-size:.85rem;">{{ $payment->paid_at?->format('M d, Y') ?? '—' }}</td>
                    <td>
                        @php $ps = $payment->status->value; @endphp
                        <span class="badge {{ $ps === 'completed' ? 'badge-green' : ($ps === 'failed' ? 'badge-red' : 'badge-yellow') }}">
                            {{ ucfirst($ps) }}
                        </span>
                    </td>
                    <td><a href="{{ route('payments.show', $payment) }}" class="btn-secondary" style="padding:.3rem .75rem;font-size:.78rem;">View</a></td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="9">No payments recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())
    <div style="padding:1rem;border-top:1px solid #e2e8f0;">{{ $payments->links() }}</div>
    @endif
</div>
@endsection
