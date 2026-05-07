@extends('layouts.app')
@section('title', 'Settings')
@section('content')
<div class="page-header">
    <h1>Settings</h1>
</div>

<div class="grid-2" style="align-items:start;">
    {{-- User list --}}
    <div class="card">
        <div class="card-title">Team Members</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach($users as $u)
                    <tr>
                        <td style="font-weight:500;">
                            {{ $u->name }}
                            @if($u->id === auth()->id())
                            <span class="badge badge-blue" style="margin-left:.4rem;">You</span>
                            @endif
                        </td>
                        <td style="font-size:.82rem;color:#64748b;">{{ $u->email }}</td>
                        <td>
                            <form method="POST" action="{{ route('settings.users.role', $u) }}" style="display:flex;gap:.4rem;align-items:center;">
                                @csrf @method('PATCH')
                                <select name="role" onchange="this.form.submit()" style="padding:.3rem .5rem;border:1px solid #e2e8f0;border-radius:.375rem;font-size:.75rem;font-family:inherit;background:#fff;">
                                    @foreach($roles as $role)
                                    <option value="{{ $role->value }}" {{ $u->hasRole($role->value) ? 'selected':'' }}>
                                        {{ ucfirst(str_replace('_',' ',$role->value)) }}
                                    </option>
                                    @endforeach
                                    <option value="" {{ $u->roles->isEmpty() ? 'selected':'' }}>No role</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('settings.users.destroy', $u) }}" onsubmit="return confirm('Remove {{ $u->name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn-danger" style="padding:.3rem .6rem;font-size:.75rem;">Remove</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Add new user --}}
    <div class="form-card" style="max-width:100%;">
        <div class="card-title">Add Team Member</div>
        <form method="POST" action="{{ route('settings.users.store') }}">
            @csrf
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Temporary Password</label>
                    <input type="text" name="password" value="{{ old('password') }}" required placeholder="Min 8 chars">
                    @error('password')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="role" required>
                        @foreach($roles as $role)
                        <option value="{{ $role->value }}" {{ old('role') === $role->value ? 'selected':'' }}>
                            {{ ucfirst(str_replace('_',' ',$role->value)) }}
                        </option>
                        @endforeach
                    </select>
                    @error('role')<div class="field-error">{{ $message }}</div>@enderror
                </div>
            </div>
            <button type="submit" class="btn-submit">Add Member</button>
        </form>
    </div>
</div>
@endsection
