@extends('layouts.app')
@section('title', 'New Unit')
@section('content')
<div class="page-header">
    <h1>New Unit</h1>
    <a href="{{ route('units.index') }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('units.store') }}">
        @csrf
        <div class="form-group">
            <label>Property</label>
            <select name="property_id" required>
                <option value="">Select property</option>
                @foreach($properties as $p)
                    <option value="{{ $p->id }}" {{ old('property_id', request('property_id')) == $p->id ? 'selected' : '' }}>
                        {{ $p->name }}
                    </option>
                @endforeach
            </select>
            @error('property_id')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Unit Number</label>
                <input type="text" name="unit_number" value="{{ old('unit_number') }}" required placeholder="e.g. A1, 101">
            </div>
            <div class="form-group">
                <label>Floor</label>
                <input type="number" name="floor" value="{{ old('floor') }}" placeholder="e.g. 1">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Bedrooms</label>
                <input type="number" name="bedrooms" value="{{ old('bedrooms', 1) }}" min="0" required>
            </div>
            <div class="form-group">
                <label>Bathrooms</label>
                <input type="number" name="bathrooms" value="{{ old('bathrooms', 1) }}" min="0" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Monthly Rent (KES)</label>
                <input type="number" id="rent_kes" placeholder="e.g. 35000" min="0"
                    oninput="document.getElementById('rent_cents').value = this.value * 100">
                <input type="hidden" name="rent_cents" id="rent_cents" value="{{ old('rent_cents') }}" required>
                <div style="font-size:.75rem;color:#64748b;margin-top:.25rem;">Enter amount in KES — stored as cents automatically</div>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" {{ old('status', 'vacant') == $status->value ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_',' ',$status->value)) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" placeholder="Optional notes about this unit">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="btn-submit">Create Unit</button>
    </form>
</div>

@push('scripts')
<script>
// If editing and rent_cents already set, show KES value
const cents = document.getElementById('rent_cents').value;
if (cents) document.getElementById('rent_kes').value = cents / 100;
</script>
@endpush
@endsection
