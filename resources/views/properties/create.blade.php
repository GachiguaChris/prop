@extends('layouts.app')
@section('title', 'New Property')
@section('content')
<div class="page-header">
    <h1>New Property</h1>
    <a href="{{ route('properties.index') }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('properties.store') }}">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Property Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Type</label>
                <select name="type" required>
                    <option value="">Select type</option>
                    @foreach($types as $type)
                        <option value="{{ $type->value }}" {{ old('type') == $type->value ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $type->value)) }}
                        </option>
                    @endforeach
                </select>
                @error('type')<div class="field-error">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" value="{{ old('address') }}" required>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" value="{{ old('city') }}" required>
            </div>
            <div class="form-group">
                <label>Country</label>
                <input type="text" name="country" value="{{ old('country', 'Kenya') }}" required>
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="btn-submit">Create Property</button>
    </form>
</div>
@endsection
