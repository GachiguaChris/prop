@extends('layouts.app')
@section('title', 'Edit Renter')
@section('content')
<div class="page-header">
    <h1>Edit — {{ $renter->first_name }} {{ $renter->last_name }}</h1>
    <a href="{{ route('renters.show', $renter) }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('renters.update', $renter) }}">
        @csrf @method('PUT')
        <div class="form-row">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" value="{{ old('first_name', $renter->first_name) }}" required>
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" value="{{ old('last_name', $renter->last_name) }}" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $renter->email) }}">
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $renter->phone) }}">
            </div>
        </div>
        <div class="form-group">
            <label>National ID</label>
            <input type="text" name="national_id" value="{{ old('national_id', $renter->national_id) }}">
        </div>
        <button type="submit" class="btn-submit">Save Changes</button>
    </form>
</div>
@endsection
