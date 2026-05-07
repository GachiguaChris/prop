@extends('layouts.app')
@section('title', 'Accountant Dashboard')
@section('content')

<div class="stats-row">
    <div class="stat-card green">
        <div class="label">Revenue This Month</div>
        <div class="value" style="font-size:1.3rem;">KES {{ number_format($stats['monthly_revenue']) }}</div>
        <div class="sub">{{ $stats['total_payments'] }} payments</div>
    </div>
    <div class="stat-card green">
        <div class="label">Revenue This Year</div>
        <div class="value" style="font-size:1.3rem;">KES {{ number_format($stats['yearly_revenue']) }}</div>
    </div>
    <div class="stat-card red">
        <div class="label">Pending Invoices</div>
        <div class="value">{{ $stats['pending_invoices'] }}</div>
        <div class="sub">Awaiting payment</div>
    </div>
</div>

<div class="grid-2" style="margin-bottom:1rem;">
    <div class="card">
        <div class="card-title">Recent Payments</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Renter</th><th>Unit</th><th>Amount (KES)</th><th>Gateway</th><th>Date</th></tr></thead>
                <tbody>
                    @forelse($recentPayments as $p)
                    <tr>
                        <td>{{ $p->lease->renterProfile->first_name ?? '—' }} {{ $p->lease->renterProfile->last_name ?? '' }}</td>
                        <td>{{ $p->lease->unit->unit_number ?? '—' }}</td>
                        <td style="color:#16a34a;font-weight:600;">{{ number_format($p->amount_cents / 100) }}</td>
                        <td><span class="badge badge-blue">{{ ucfirst($p->gateway) }}</span></td>
                        <td style="color:#64748b;font-size:.8rem;">{{ $p->paid_at?->format('M d, Y') ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr class="empty-row"><td colspan="5">No payments recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-title">⚠️ Pending Invoices</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Renter</th><th>Unit</th><th>Due</th><th>Balance (KES)</th></tr></thead>
                <tbody>
                    @forelse($pendingInvoices as $inv)
                    <tr>
                        <td>{{ $inv->lease->renterProfile->first_name ?? '—' }} {{ $inv->lease->renterProfile->last_name ?? '' }}</td>
                        <td>{{ $inv->lease->unit->unit_number ?? '—' }}</td>
                        <td style="color:#dc2626;">{{ \Carbon\Carbon::parse($inv->due_date)->format('M d, Y') }}</td>
                        <td style="font-weight:600;">{{ number_format(($inv->amount_cents - $inv->paid_cents) / 100) }}</td>
                    </tr>
                    @empty
                    <tr class="empty-row"><td colspan="4">No pending invoices.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
