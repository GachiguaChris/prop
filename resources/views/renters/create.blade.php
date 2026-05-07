@extends('layouts.app')
@section('title', 'New Renter')
@section('content')
<div class="page-header">
    <h1>New Renter Profile</h1>
    <a href="{{ route('renters.index') }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('renters.store') }}">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" value="{{ old('first_name') }}" required>
                @error('first_name')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" value="{{ old('last_name') }}" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}">
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+254...">
            </div>
        </div>
        <div class="form-group">
            <label>National ID</label>
            <input type="text" name="national_id" value="{{ old('national_id') }}">
        </div>
        <button type="submit" class="btn-submit">Create Renter</button>
    </form>
</div>
@endsection
