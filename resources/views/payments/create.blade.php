@extends('layouts.app')
@section('title', 'Record Payment')
@section('content')
<div class="page-header">
    <h1>Record Payment</h1>
    <a href="{{ route('payments.index') }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('payments.store') }}">
        @csrf

        <div class="form-group">
            <label>Lease / Renter</label>
            <select name="lease_id" id="lease_id" required onchange="fillAmount(this)">
                <option value="">Select active lease</option>
                @foreach($leases as $lease)
                    <option value="{{ $lease->id }}"
                        data-rent="{{ $lease->rent_cents }}"
                        {{ (old('lease_id', $selectedLeaseId) == $lease->id) ? 'selected' : '' }}>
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
                <label>Amount (KES)</label>
                <input type="number" name="amount_cents" id="amount_cents"
                    value="{{ old('amount_cents') }}" min="1" required
                    placeholder="e.g. 3500000 = KES 35,000">
                @error('amount_cents')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Gateway</label>
                <select name="gateway" required>
                    <option value="mpesa"  {{ old('gateway','mpesa') === 'mpesa' ? 'selected':'' }}>M-Pesa</option>
                    <option value="cash"   {{ old('gateway') === 'cash'  ? 'selected':'' }}>Cash</option>
                    <option value="bank"   {{ old('gateway') === 'bank'  ? 'selected':'' }}>Bank Transfer</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Phone (M-Pesa)</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+254...">
            </div>
            <div class="form-group">
                <label>Payment Date</label>
                <input type="date" name="paid_at" value="{{ old('paid_at', now()->toDateString()) }}" required>
            </div>
        </div>

        <button type="submit" class="btn-submit">Record Payment</button>
    </form>
</div>

@push('scripts')
<script>
function fillAmount(select) {
    const rent = select.options[select.selectedIndex]?.dataset?.rent;
    if (rent) document.getElementById('amount_cents').value = rent;
}
// Auto-fill on page load if lease pre-selected
document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('lease_id');
    if (sel.value) fillAmount(sel);
});
</script>
@endpush
@endsection
