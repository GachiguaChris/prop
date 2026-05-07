@extends('layouts.app')
@section('title', 'Edit Unit')
@section('content')
<div class="page-header">
    <h1>Edit Unit — {{ $unit->unit_number }}</h1>
    <div style="display:flex;gap:.5rem;">
        <a href="{{ route('units.show', $unit) }}" class="btn-secondary">← Back</a>
    </div>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('units.update', $unit) }}">
        @csrf @method('PUT')
        <div class="form-row">
            <div class="form-group">
                <label>Unit Number</label>
                <input type="text" name="unit_number" value="{{ old('unit_number', $unit->unit_number) }}" required>
            </div>
            <div class="form-group">
                <label>Floor</label>
                <input type="number" name="floor" value="{{ old('floor', $unit->floor) }}">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Bedrooms</label>
                <input type="number" name="bedrooms" value="{{ old('bedrooms', $unit->bedrooms) }}" min="0" required>
            </div>
            <div class="form-group">
                <label>Bathrooms</label>
                <input type="number" name="bathrooms" value="{{ old('bathrooms', $unit->bathrooms) }}" min="0" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Monthly Rent (KES)</label>
                <input type="number" id="rent_kes" value="{{ old('rent_cents', $unit->rent_cents) / 100 }}" min="0"
                    oninput="document.getElementById('rent_cents').value = this.value * 100">
                <input type="hidden" name="rent_cents" id="rent_cents" value="{{ old('rent_cents', $unit->rent_cents) }}" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" {{ $unit->status->value == $status->value ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_',' ',$status->value)) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description', $unit->description) }}</textarea>
        </div>
        <div style="display:flex;gap:.75rem;">
            <button type="submit" class="btn-submit">Save Changes</button>
            <a href="{{ route('units.show', $unit) }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
