@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
<div class="page-header">
    <h1>My Profile</h1>
</div>

<div class="grid-2">
    {{-- Profile info --}}
    <div class="form-card" style="max-width:100%;">
        <div class="card-title">Account Information</div>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Role</label>
                <input type="text" value="{{ $user->getRoleNames()->join(', ') ?: 'No role assigned' }}" disabled style="background:#f8fafc;color:#64748b;">
            </div>
            <div class="form-group">
                <label>Member Since</label>
                <input type="text" value="{{ $user->created_at->format('M d, Y') }}" disabled style="background:#f8fafc;color:#64748b;">
            </div>
            <button type="submit" class="btn-submit">Update Profile</button>
        </form>
    </div>

    {{-- Password change --}}
    <div class="form-card" style="max-width:100%;">
        <div class="card-title">Change Password</div>
        <form method="POST" action="{{ route('profile.password') }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="current_password" required>
                @error('current_password')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="password" required>
                @error('password')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn-submit">Change Password</button>
        </form>
    </div>
</div>
@endsection
