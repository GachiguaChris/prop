@extends('layouts.app')
@section('title', 'New Invoice')
@section('content')
<div class="page-header">
    <h1>New Invoice</h1>
    <a href="{{ route('invoices.index') }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('invoices.store') }}">
        @csrf
        <div class="form-group">
            <label>Lease / Renter</label>
            <select name="lease_id" required>
                <option value="">Select active lease</option>
                @foreach($leases as $lease)
                    <option value="{{ $lease->id }}" {{ old('lease_id') == $lease->id ? 'selected' : '' }}>
                        {{ $lease->renterProfile->first_name ?? '' }} {{ $lease->renterProfile->last_name ?? '' }}
                        — Unit {{ $lease->unit->unit_number ?? '' }}
                        (KES {{ number_format($lease->rent_cents / 100) }}/mo)
                    </option>
                @endforeach
            </select>
            @error('lease_id')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Billing Period (YYYY-MM)</label>
                <input type="month" name="billing_period" value="{{ old('billing_period', now()->format('Y-m')) }}" required>
                @error('billing_period')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Due Date</label>
                <input type="date" name="due_date" value="{{ old('due_date', now()->addDays(7)->toDateString()) }}" required>
            </div>
        </div>
        <div class="form-group">
            <label>Amount (cents — e.g. 3500000 = KES 35,000)</label>
            <input type="number" name="amount_cents" value="{{ old('amount_cents') }}" min="1" required>
            @error('amount_cents')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn-submit">Create Invoice</button>
    </form>
</div>
@endsection
