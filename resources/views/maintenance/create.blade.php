@extends('layouts.app')
@section('title', 'New Maintenance Request')
@section('content')
<div class="page-header">
    <h1>New Maintenance Request</h1>
    <a href="{{ route('maintenance.index') }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('maintenance.store') }}">
        @csrf
        <div class="form-group">
            <label>Unit</label>
            <select name="unit_id" required>
                <option value="">Select unit</option>
                @foreach($units as $unit)
                    <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                        {{ $unit->unit_number }} — {{ $unit->property->name ?? '' }}
                    </option>
                @endforeach
            </select>
            @error('unit_id')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title') }}" required>
            @error('title')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Priority</label>
            <select name="priority" required>
                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ old('priority','medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
            </select>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" required>{{ old('description') }}</textarea>
            @error('description')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn-submit">Submit Request</button>
    </form>
</div>
@endsection
