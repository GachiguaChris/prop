@extends('layouts.app')
@section('title', 'Inspections')
@section('content')
<div class="page-header">
    <h1>Inspections</h1>
    <a href="{{ route('inspections.create') }}" class="btn-new">+ New Inspection</a>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Unit</th><th>Property</th><th>Type</th><th>Conducted By</th><th>Date</th><th>Items</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($inspections as $ins)
                @php
                    $tc = match($ins->type->value){ 'move_in'=>'badge-green','move_out'=>'badge-red',default=>'badge-blue' };
                @endphp
                <tr>
                    <td><a href="{{ route('units.show', $ins->unit) }}" style="color:#2563eb;">{{ $ins->unit->unit_number ?? '—' }}</a></td>
                    <td>{{ $ins->unit->property->name ?? '—' }}</td>
                    <td><span class="badge {{ $tc }}">{{ ucfirst(str_replace('_',' ',$ins->type->value)) }}</span></td>
                    <td>{{ $ins->conducted_by }}</td>
                    <td>{{ \Carbon\Carbon::parse($ins->conducted_at)->format('M d, Y') }}</td>
                    <td>{{ $ins->items_count ?? '—' }}</td>
                    <td><a href="{{ route('inspections.show', $ins) }}" class="btn-secondary" style="padding:.3rem .7rem;font-size:.78rem;">View</a></td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="7">No inspections recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($inspections->hasPages())
    <div style="padding:1rem;border-top:1px solid #e2e8f0;">{{ $inspections->links() }}</div>
    @endif
</div>
@endsection
