@extends('layouts.app')
@section('title', 'Renters')
@section('content')
<div class="page-header">
    <h1>Renters</h1>
    <a href="{{ route('renters.create') }}" class="btn-new">+ New Renter</a>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>KYC</th><th>Active Leases</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($renters as $renter)
                @php $kyc = $renter->kyc_status->value ?? $renter->kyc_status; @endphp
                <tr>
                    <td><a href="{{ route('renters.show', $renter) }}" style="color:#2563eb;font-weight:500;">{{ $renter->first_name }} {{ $renter->last_name }}</a></td>
                    <td>{{ $renter->email ?? '—' }}</td>
                    <td>{{ $renter->phone ?? '—' }}</td>
                    <td><span class="badge {{ $kyc === 'verified' ? 'badge-green' : 'badge-yellow' }}">{{ ucfirst($kyc) }}</span></td>
                    <td>{{ $renter->leases->where('status', \App\Enums\LeaseStatus::Active)->count() }}</td>
                    <td><a href="{{ route('renters.show', $renter) }}" class="btn-secondary">View</a></td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="6">No renters found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
