@extends('layouts.app')
@section('title', 'Invoice')
@section('content')
@php
    $outstanding = $invoice->amount_cents - $invoice->paid_cents;
    $status = $outstanding <= 0 ? 'paid' : (now()->gt($invoice->due_date) ? 'overdue' : 'pending');
    $badge  = match($status){ 'paid'=>'badge-green','overdue'=>'badge-red',default=>'badge-yellow' };
@endphp
<div class="page-header">
    <h1>Invoice — {{ $invoice->billing_period }}</h1>
    <div style="display:flex;gap:.5rem;align-items:center;">
        <span class="badge {{ $badge }}" style="font-size:.85rem;padding:.3rem .9rem;">{{ ucfirst($status) }}</span>
        <a href="{{ route('invoices.index') }}" class="btn-secondary">← Back</a>
    </div>
</div>

<div class="detail-grid" style="margin-bottom:1.5rem;">
    <div class="card detail-item">
        <div class="label">Renter</div>
        <div class="value">{{ $invoice->lease->renterProfile->first_name ?? '—' }} {{ $invoice->lease->renterProfile->last_name ?? '' }}</div>
    </div>
    <div class="card detail-item">
        <div class="label">Unit / Property</div>
        <div class="value">{{ $invoice->lease->unit->unit_number ?? '—' }} — {{ $invoice->lease->unit->property->name ?? '' }}</div>
    </div>
    <div class="card detail-item">
        <div class="label">Invoice Amount</div>
        <div class="value">KES {{ number_format($invoice->amount_cents / 100) }}</div>
    </div>
    <div class="card detail-item">
        <div class="label">Paid</div>
        <div class="value" style="color:#16a34a;">KES {{ number_format($invoice->paid_cents / 100) }}</div>
    </div>
    <div class="card detail-item">
        <div class="label">Outstanding</div>
        <div class="value" style="color:{{ $outstanding > 0 ? '#dc2626' : '#16a34a' }};font-weight:700;">
            KES {{ number_format($outstanding / 100) }}
        </div>
    </div>
    <div class="card detail-item">
        <div class="label">Due Date</div>
        <div class="value" style="{{ $status === 'overdue' ? 'color:#dc2626;' : '' }}">
            {{ $invoice->due_date->format('M d, Y') }}
        </div>
    </div>
</div>

<div class="card">
    <div class="card-title">Payments Against This Invoice</div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Date</th><th>Amount (KES)</th><th>Gateway</th><th>Reference</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($invoice->payments as $p)
                <tr>
                    <td>{{ $p->paid_at?->format('M d, Y') ?? '—' }}</td>
                    <td style="color:#16a34a;font-weight:600;">{{ number_format($p->amount_cents / 100) }}</td>
                    <td>{{ ucfirst($p->gateway) }}</td>
                    <td style="font-size:.78rem;color:#64748b;">{{ $p->gateway_reference ?? '—' }}</td>
                    <td><span class="badge badge-green">{{ ucfirst($p->status->value) }}</span></td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="5">No payments recorded against this invoice.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
