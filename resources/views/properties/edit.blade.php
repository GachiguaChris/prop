@extends('layouts.app')
@section('title', 'Edit Property')
@section('content')
<div class="page-header">
    <h1>Edit Property</h1>
    <a href="{{ route('properties.index') }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('properties.update', $property) }}">
        @csrf @method('PUT')
        <div class="form-row">
            <div class="form-group">
                <label>Property Name</label>
                <input type="text" name="name" value="{{ old('name', $property->name) }}" required>
            </div>
            <div class="form-group">
                <label>Type</label>
                <select name="type" required>
                    @foreach($types as $type)
                        <option value="{{ $type->value }}" {{ $property->type->value == $type->value ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $type->value)) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" value="{{ old('address', $property->address) }}" required>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" value="{{ old('city', $property->city) }}" required>
            </div>
            <div class="form-group">
                <label>Country</label>
                <input type="text" name="country" value="{{ old('country', $property->country) }}" required>
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description', $property->description) }}</textarea>
        </div>
        <button type="submit" class="btn-submit">Update Property</button>
    </form>
</div>
@endsection
