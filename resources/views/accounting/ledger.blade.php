@extends('layouts.app')
@section('title', 'Account Ledger')
@section('content')
<div class="page-header">
    <h1>Account Ledger</h1>
    <a href="{{ route('accounting.index') }}" class="btn-secondary">← Journal</a>
</div>

<div class="stats-row">
    <div class="stat-card green">
        <div class="label">Total Income</div>
        <div class="value" style="font-size:1.3rem;">KES {{ number_format($totalIncome / 100) }}</div>
    </div>
    <div class="stat-card red">
        <div class="label">Total Expenses</div>
        <div class="value" style="font-size:1.3rem;">KES {{ number_format($totalExpense / 100) }}</div>
    </div>
    <div class="stat-card {{ ($totalIncome - $totalExpense) >= 0 ? 'green' : 'red' }}">
        <div class="label">Net Position</div>
        <div class="value" style="font-size:1.3rem;">KES {{ number_format(($totalIncome - $totalExpense) / 100) }}</div>
    </div>
</div>

<div class="card">
    <div class="card-title">Balance by Account</div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Account Code</th><th>Total Credits (KES)</th><th>Total Debits (KES)</th><th>Balance (KES)</th></tr></thead>
            <tbody>
                @forelse($accounts as $row)
                @php $bal = $row->credits - $row->debits; @endphp
                <tr>
                    <td><span class="badge badge-blue">{{ str_replace('_',' ',$row->account_code) }}</span></td>
                    <td style="color:#16a34a;font-weight:500;">{{ number_format($row->credits / 100) }}</td>
                    <td style="color:#dc2626;font-weight:500;">{{ number_format($row->debits / 100) }}</td>
                    <td style="font-weight:700;color:{{ $bal >= 0 ? '#16a34a' : '#dc2626' }};">
                        {{ $bal >= 0 ? '+' : '' }}{{ number_format($bal / 100) }}
                    </td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="4">No accounting entries yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
