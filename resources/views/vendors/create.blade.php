@extends('layouts.app')
@section('title', 'Add Vendor')
@section('content')
<div class="page-header">
    <h1>Add Vendor</h1>
    <a href="{{ route('vendors.index') }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('vendors.store') }}">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Vendor Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Nairobi Plumbers Ltd">
                @error('name')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Specialisation</label>
                <input type="text" name="specialisation" value="{{ old('specialisation') }}" placeholder="e.g. Plumbing, Electrical">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+254...">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}">
            </div>
        </div>
        <div class="form-group">
            <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                Active vendor
            </label>
        </div>
        <button type="submit" class="btn-submit">Add Vendor</button>
    </form>
</div>
@endsection
