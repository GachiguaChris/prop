@extends('layouts.app')
@section('title', 'New Lease')
@section('content')
<div class="page-header">
    <h1>New Lease</h1>
    <a href="{{ route('leases.index') }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('leases.store') }}">
        @csrf
        <div class="form-group">
            <label>Unit</label>
            <select name="unit_id" required>
                <option value="">Select vacant unit</option>
                @foreach($units as $unit)
                    <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                        {{ $unit->unit_number }} — {{ $unit->property->name ?? '' }} (KES {{ number_format($unit->rent_cents/100) }})
                    </option>
                @endforeach
            </select>
            @error('unit_id')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Renter</label>
            <select name="renter_profile_id" required>
                <option value="">Select renter</option>
                @foreach($renters as $renter)
                    <option value="{{ $renter->id }}" {{ old('renter_profile_id') == $renter->id ? 'selected' : '' }}>
                        {{ $renter->first_name }} {{ $renter->last_name }} — {{ $renter->email }}
                    </option>
                @endforeach
            </select>
            @error('renter_profile_id')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Rent (cents)</label>
                <input type="number" name="rent_cents" value="{{ old('rent_cents') }}" min="1" required>
            </div>
            <div class="form-group">
                <label>Deposit (cents)</label>
                <input type="number" name="deposit_cents" value="{{ old('deposit_cents', 0) }}" min="0" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Start Date</label>
                <input type="date" name="starts_at" value="{{ old('starts_at') }}" required>
            </div>
            <div class="form-group">
                <label>End Date</label>
                <input type="date" name="ends_at" value="{{ old('ends_at') }}" required>
            </div>
        </div>
        <button type="submit" class="btn-submit">Create Lease</button>
    </form>
</div>
@endsection
