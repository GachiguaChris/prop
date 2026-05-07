@extends('layouts.app')
@section('title', 'Invoices')
@section('content')
<div class="page-header">
    <h1>Invoices</h1>
    <a href="{{ route('invoices.create') }}" class="btn-new">+ New Invoice</a>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Renter</th>
                    <th>Unit</th>
                    <th>Property</th>
                    <th>Period</th>
                    <th>Amount (KES)</th>
                    <th>Paid (KES)</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                @php
                    $outstanding = $inv->amount_cents - $inv->paid_cents;
                    $status = $outstanding <= 0 ? 'paid' : (now()->gt($inv->due_date) ? 'overdue' : 'pending');
                    $badge  = match($status){ 'paid'=>'badge-green','overdue'=>'badge-red',default=>'badge-yellow' };
                @endphp
                <tr>
                    <td>{{ $inv->lease->renterProfile->first_name ?? '—' }} {{ $inv->lease->renterProfile->last_name ?? '' }}</td>
                    <td>{{ $inv->lease->unit->unit_number ?? '—' }}</td>
                    <td>{{ $inv->lease->unit->property->name ?? '—' }}</td>
                    <td><span class="badge badge-blue">{{ $inv->billing_period }}</span></td>
                    <td>{{ number_format($inv->amount_cents / 100) }}</td>
                    <td style="color:#16a34a;">{{ number_format($inv->paid_cents / 100) }}</td>
                    <td style="{{ $status === 'overdue' ? 'color:#dc2626;font-weight:600;' : '' }}">
                        {{ $inv->due_date->format('M d, Y') }}
                    </td>
                    <td><span class="badge {{ $badge }}">{{ ucfirst($status) }}</span></td>
                    <td><a href="{{ route('invoices.show', $inv) }}" class="btn-secondary" style="padding:.3rem .75rem;font-size:.78rem;">View</a></td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="9">No invoices found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($invoices->hasPages())
    <div style="padding:1rem;border-top:1px solid #e2e8f0;">{{ $invoices->links() }}</div>
    @endif
</div>
@endsection
