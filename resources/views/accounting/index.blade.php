@extends('layouts.app')
@section('title', 'Accounting')
@section('content')
<div class="page-header">
    <h1>Accounting Journal</h1>
    <div style="display:flex;gap:.75rem;align-items:center;">
        <a href="{{ route('accounting.ledger') }}" class="btn-secondary">📒 Ledger</a>
        <form method="GET" style="display:flex;gap:.5rem;align-items:center;">
            <input type="month" name="month" value="{{ $month }}" style="padding:.45rem .75rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.85rem;font-family:inherit;" onchange="this.form.submit()">
        </form>
    </div>
</div>

<div class="stats-row">
    <div class="stat-card green">
        <div class="label">Credits (Income)</div>
        <div class="value" style="font-size:1.3rem;">KES {{ number_format($monthlyCredits / 100) }}</div>
        <div class="sub">{{ \Carbon\Carbon::parse($month)->format('F Y') }}</div>
    </div>
    <div class="stat-card red">
        <div class="label">Debits (Expense)</div>
        <div class="value" style="font-size:1.3rem;">KES {{ number_format($monthlyDebits / 100) }}</div>
    </div>
    <div class="stat-card {{ ($monthlyCredits - $monthlyDebits) >= 0 ? 'green' : 'red' }}">
        <div class="label">Net</div>
        <div class="value" style="font-size:1.3rem;">KES {{ number_format(($monthlyCredits - $monthlyDebits) / 100) }}</div>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Date</th><th>Type</th><th>Account</th><th>Description</th><th>Reference</th><th>Amount (KES)</th></tr>
            </thead>
            <tbody>
                @forelse($entries as $entry)
                <tr>
                    <td style="font-size:.8rem;color:#64748b;">{{ \Carbon\Carbon::parse($entry->recorded_at)->format('M d, Y H:i') }}</td>
                    <td>
                        <span class="badge {{ $entry->type->value === 'credit' ? 'badge-green' : 'badge-red' }}">
                            {{ ucfirst($entry->type->value) }}
                        </span>
                    </td>
                    <td><span class="badge badge-blue">{{ str_replace('_',' ',$entry->account_code->value) }}</span></td>
                    <td>{{ $entry->description }}</td>
                    <td style="font-size:.75rem;color:#64748b;">{{ $entry->reference_type ? class_basename($entry->reference_type).' #'.substr($entry->reference_id,0,8) : '—' }}</td>
                    <td style="font-weight:600;color:{{ $entry->type->value === 'credit' ? '#16a34a' : '#dc2626' }};">
                        {{ $entry->type->value === 'credit' ? '+' : '-' }}{{ number_format($entry->amount_cents / 100) }}
                    </td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="6">No entries for this period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($entries->hasPages())
    <div style="padding:1rem;border-top:1px solid #e2e8f0;">{{ $entries->links() }}</div>
    @endif
</div>
@endsection
