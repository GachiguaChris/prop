@extends('layouts.app')
@section('title', 'New Inspection')
@section('content')
<div class="page-header">
    <h1>New Inspection</h1>
    <a href="{{ route('inspections.index') }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card" style="max-width:760px;">
    <form method="POST" action="{{ route('inspections.store') }}">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Unit</label>
                <select name="unit_id" required>
                    <option value="">Select unit</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}" {{ old('unit_id', request('unit_id')) == $unit->id ? 'selected' : '' }}>
                            {{ $unit->unit_number }} — {{ $unit->property->name ?? '' }}
                        </option>
                    @endforeach
                </select>
                @error('unit_id')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Inspection Type</label>
                <select name="type" required>
                    @foreach($types as $type)
                        <option value="{{ $type->value }}" {{ old('type') == $type->value ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_',' ',$type->value)) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Conducted By</label>
                <input type="text" name="conducted_by" value="{{ old('conducted_by', auth()->user()->name) }}" required>
            </div>
            <div class="form-group">
                <label>Date</label>
                <input type="date" name="conducted_at" value="{{ old('conducted_at', now()->toDateString()) }}" required>
            </div>
        </div>
        <div class="form-group">
            <label>General Notes</label>
            <textarea name="notes" placeholder="Overall inspection notes...">{{ old('notes') }}</textarea>
        </div>

        {{-- Checklist items --}}
        <div style="border-top:1px solid #e2e8f0;padding-top:1.25rem;margin-top:.5rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                <div style="font-weight:600;font-size:.95rem;">Inspection Checklist</div>
                <button type="button" onclick="addItem()" class="btn-secondary" style="font-size:.8rem;padding:.35rem .85rem;">+ Add Item</button>
            </div>
            <div id="items-container">
                @foreach(old('items', [['area'=>'Living Room','condition'=>'good','notes'=>''],['area'=>'Kitchen','condition'=>'good','notes'=>''],['area'=>'Bedroom','condition'=>'good','notes'=>''],['area'=>'Bathroom','condition'=>'good','notes'=>'']]) as $i => $item)
                <div class="item-row" style="display:grid;grid-template-columns:1fr 140px 1fr auto;gap:.5rem;margin-bottom:.5rem;align-items:start;">
                    <input type="text" name="items[{{ $i }}][area]" value="{{ $item['area'] }}" placeholder="Area (e.g. Kitchen)" style="padding:.5rem .75rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.85rem;font-family:inherit;">
                    <select name="items[{{ $i }}][condition]" style="padding:.5rem .75rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.85rem;font-family:inherit;background:#fff;">
                        <option value="good"    {{ ($item['condition']??'') === 'good'    ? 'selected':'' }}>Good</option>
                        <option value="fair"    {{ ($item['condition']??'') === 'fair'    ? 'selected':'' }}>Fair</option>
                        <option value="poor"    {{ ($item['condition']??'') === 'poor'    ? 'selected':'' }}>Poor</option>
                        <option value="damaged" {{ ($item['condition']??'') === 'damaged' ? 'selected':'' }}>Damaged</option>
                    </select>
                    <input type="text" name="items[{{ $i }}][notes]" value="{{ $item['notes'] ?? '' }}" placeholder="Notes (optional)" style="padding:.5rem .75rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.85rem;font-family:inherit;">
                    <button type="button" onclick="this.closest('.item-row').remove()" style="padding:.5rem .6rem;background:#fee2e2;color:#dc2626;border:none;border-radius:.5rem;cursor:pointer;font-size:.85rem;">✕</button>
                </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn-submit" style="margin-top:1.25rem;">Save Inspection</button>
    </form>
</div>

@push('scripts')
<script>
let idx = {{ count(old('items', [0,0,0,0])) }};
function addItem() {
    const c = document.getElementById('items-container');
    c.insertAdjacentHTML('beforeend', `
        <div class="item-row" style="display:grid;grid-template-columns:1fr 140px 1fr auto;gap:.5rem;margin-bottom:.5rem;align-items:start;">
            <input type="text" name="items[${idx}][area]" placeholder="Area (e.g. Balcony)" style="padding:.5rem .75rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.85rem;font-family:inherit;">
            <select name="items[${idx}][condition]" style="padding:.5rem .75rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.85rem;font-family:inherit;background:#fff;">
                <option value="good">Good</option>
                <option value="fair">Fair</option>
                <option value="poor">Poor</option>
                <option value="damaged">Damaged</option>
            </select>
            <input type="text" name="items[${idx}][notes]" placeholder="Notes (optional)" style="padding:.5rem .75rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.85rem;font-family:inherit;">
            <button type="button" onclick="this.closest('.item-row').remove()" style="padding:.5rem .6rem;background:#fee2e2;color:#dc2626;border:none;border-radius:.5rem;cursor:pointer;font-size:.85rem;">✕</button>
        </div>`);
    idx++;
}
</script>
@endpush
@endsection
