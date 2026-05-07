@extends('layouts.app')
@section('title', 'Vendors')
@section('content')
<div class="page-header">
    <h1>Vendors</h1>
    <a href="{{ route('vendors.create') }}" class="btn-new">+ Add Vendor</a>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Specialisation</th><th>Phone</th><th>Email</th><th>Work Orders</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($vendors as $v)
                <tr>
                    <td><a href="{{ route('vendors.show', $v) }}" style="color:#2563eb;font-weight:500;">{{ $v->name }}</a></td>
                    <td>{{ $v->specialisation ?? '—' }}</td>
                    <td>{{ $v->phone ?? '—' }}</td>
                    <td>{{ $v->email ?? '—' }}</td>
                    <td>{{ $v->work_orders_count }}</td>
                    <td>
                        <span class="badge {{ $v->is_active ? 'badge-green' : 'badge-gray' }}">
                            {{ $v->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td style="display:flex;gap:.4rem;">
                        <a href="{{ route('vendors.edit', $v) }}" class="btn-secondary" style="padding:.3rem .7rem;font-size:.78rem;">Edit</a>
                        <form method="POST" action="{{ route('vendors.destroy', $v) }}" onsubmit="return confirm('Remove vendor?')">
                            @csrf @method('DELETE')
                            <button class="btn-danger" style="padding:.3rem .7rem;font-size:.78rem;">Del</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="7">No vendors added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
