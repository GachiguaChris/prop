@extends('layouts.app')
@section('title', 'Leases')
@section('content')
<div class="page-header">
    <h1>Leases</h1>
    <a href="{{ route('leases.create') }}" class="btn-new">+ New Lease</a>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Renter</th><th>Unit</th><th>Property</th><th>Rent (KES)</th><th>Ends</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($leases as $lease)
                @php $s = $lease->status->value; @endphp
                <tr>
                    <td>{{ $lease->renterProfile->first_name ?? '' }} {{ $lease->renterProfile->last_name ?? '' }}</td>
                    <td>{{ $lease->unit->unit_number ?? '—' }}</td>
                    <td>{{ $lease->unit->property->name ?? '—' }}</td>
                    <td>{{ number_format($lease->rent_cents / 100) }}</td>
                    <td>{{ $lease->ends_at->format('M d, Y') }}</td>
                    <td><span class="badge {{ $s === 'active' ? 'badge-green' : ($s === 'expired' ? 'badge-yellow' : 'badge-gray') }}">{{ ucfirst($s) }}</span></td>
                    <td style="display:flex;gap:.5rem;">
                        <a href="{{ route('leases.show', $lease) }}" class="btn-secondary">View</a>
                        @if($s === 'active')
                        <form method="POST" action="{{ route('leases.destroy', $lease) }}" onsubmit="return confirm('Terminate this lease?')">
                            @csrf @method('DELETE')
                            <button class="btn-danger">Terminate</button>
                        </form>
                        @endif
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
