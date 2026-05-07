@extends('layouts.app')
@section('title', $renter->first_name . ' ' . $renter->last_name)
@section('content')
@php $kyc = $renter->kyc_status->value ?? $renter->kyc_status; @endphp

<div class="page-header">
    <h1>{{ $renter->first_name }} {{ $renter->last_name }}</h1>
    <div style="display:flex;gap:.5rem;">
        <a href="{{ route('renters.edit', $renter) }}" class="btn-secondary">Edit</a>
        <a href="{{ route('renters.index') }}" class="btn-secondary">← Back</a>
    </div>
</div>

<div class="detail-grid" style="margin-bottom:1.5rem;">
    <div class="card detail-item"><div class="label">Email</div><div class="value">{{ $renter->email ?? '—' }}</div></div>
    <div class="card detail-item"><div class="label">Phone</div><div class="value">{{ $renter->phone ?? '—' }}</div></div>
    <div class="card detail-item"><div class="label">National ID</div><div class="value">{{ $renter->national_id ?? '—' }}</div></div>
    <div class="card detail-item">
        <div class="label">KYC Status</div>
        <div class="value" style="display:flex;align-items:center;gap:.75rem;">
            <span class="badge {{ $kyc === 'verified' ? 'badge-green' : ($kyc === 'rejected' ? 'badge-red' : 'badge-yellow') }}">
                {{ ucfirst($kyc) }}
            </span>
            <form method="POST" action="{{ route('renters.kyc', $renter) }}" style="display:flex;gap:.4rem;">
                @csrf @method('PATCH')
                <select name="kyc_status" style="padding:.25rem .5rem;border:1px solid #e2e8f0;border-radius:.375rem;font-size:.78rem;">
                    <option value="pending"   {{ $kyc==='pending'   ? 'selected':'' }}>Pending</option>
                    <option value="submitted" {{ $kyc==='submitted' ? 'selected':'' }}>Submitted</option>
                    <option value="verified"  {{ $kyc==='verified'  ? 'selected':'' }}>Verified</option>
                    <option value="rejected"  {{ $kyc==='rejected'  ? 'selected':'' }}>Rejected</option>
                </select>
                <button type="submit" class="btn-submit" style="padding:.25rem .75rem;font-size:.78rem;">Update</button>
            </form>
        </div>
    </div>
    <div class="card detail-item"><div class="label">Registered</div><div class="value">{{ $renter->created_at->format('M d, Y') }}</div></div>
</div>

<div class="card">
    <div class="card-title">Lease History</div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Unit</th><th>Property</th><th>Rent (KES)</th><th>Start</th><th>End</th><th>Status</th><th>Payments</th></tr></thead>
            <tbody>
                @forelse($renter->leases as $lease)
                @php $ls = $lease->status->value; @endphp
                <tr>
                    <td><a href="{{ route('units.show', $lease->unit) }}" style="color:#2563eb;">{{ $lease->unit->unit_number ?? '—' }}</a></td>
                    <td>{{ $lease->unit->property->name ?? '—' }}</td>
                    <td>{{ number_format($lease->rent_cents / 100) }}</td>
                    <td>{{ $lease->starts_at->format('M d, Y') }}</td>
                    <td>{{ $lease->ends_at->format('M d, Y') }}</td>
                    <td><span class="badge {{ $ls === 'active' ? 'badge-green' : ($ls === 'terminated' ? 'badge-red' : 'badge-gray') }}">{{ ucfirst($ls) }}</span></td>
                    <td>
                        <a href="{{ route('leases.show', $lease) }}" style="color:#2563eb;font-size:.8rem;">
                            {{ $lease->payments->count() }} payments
                        </a>
                    </td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="7">No leases found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
