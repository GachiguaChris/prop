@extends('layouts.app')
@section('title', 'Edit Vendor')
@section('content')
<div class="page-header">
    <h1>Edit — {{ $vendor->name }}</h1>
    <a href="{{ route('vendors.index') }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('vendors.update', $vendor) }}">
        @csrf @method('PUT')
        <div class="form-row">
            <div class="form-group">
                <label>Vendor Name</label>
                <input type="text" name="name" value="{{ old('name', $vendor->name) }}" required>
            </div>
            <div class="form-group">
                <label>Specialisation</label>
                <input type="text" name="specialisation" value="{{ old('specialisation', $vendor->specialisation) }}">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $vendor->phone) }}">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $vendor->email) }}">
            </div>
        </div>
        <div class="form-group">
            <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;">
                <input type="checkbox" name="is_active" value="1" {{ $vendor->is_active ? 'checked' : '' }}>
                Active vendor
            </label>
        </div>
        <button type="submit" class="btn-submit">Save Changes</button>
    </form>
</div>
@endsection
