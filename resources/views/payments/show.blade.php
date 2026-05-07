@extends('layouts.app')
@section('title', 'Payment Details')
@section('content')
<div class="page-header">
    <h1>Payment Details</h1>
    <a href="{{ route('payments.index') }}" class="btn-secondary">← Back</a>
</div>
<div class="detail-grid">
    <div class="card detail-item"><div class="label">Renter</div><div class="value">{{ $payment->lease->renterProfile->first_name ?? '' }} {{ $payment->lease->renterProfile->last_name ?? '' }}</div></div>
    <div class="card detail-item"><div class="label">Unit</div><div class="value">{{ $payment->lease->unit->unit_number ?? '—' }} — {{ $payment->lease->unit->property->name ?? '' }}</div></div>
    <div class="card detail-item"><div class="label">Amount</div><div class="value" style="color:#16a34a;font-weight:700;">KES {{ number_format($payment->amount_cents / 100) }}</div></div>
    <div class="card detail-item"><div class="label">Gateway</div><div class="value">{{ ucfirst($payment->gateway) }}</div></div>
    <div class="card detail-item"><div class="label">Reference</div><div class="value">{{ $payment->gateway_reference ?? '—' }}</div></div>
    <div class="card detail-item"><div class="label">Paid At</div><div class="value">{{ $payment->paid_at?->format('M d, Y H:i') ?? '—' }}</div></div>
    <div class="card detail-item"><div class="label">Status</div><div class="value"><span class="badge badge-green">{{ ucfirst($payment->status->value) }}</span></div></div>
</div>
@endsection
