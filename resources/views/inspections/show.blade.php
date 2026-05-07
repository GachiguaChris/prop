@extends('layouts.app')
@section('title', 'Inspection Report')
@section('content')
@php $tc = match($inspection->type->value){ 'move_in'=>'badge-green','move_out'=>'badge-red',default=>'badge-blue' }; @endphp

<div class="page-header">
    <h1>Inspection Report</h1>
    <div style="display:flex;gap:.5rem;">
        <span class="badge {{ $tc }}" style="font-size:.85rem;padding:.3rem .9rem;">{{ ucfirst(str_replace('_',' ',$inspection->type->value)) }}</span>
        <a href="{{ route('inspections.index') }}" class="btn-secondary">← Back</a>
    </div>
</div>

<div class="detail-grid" style="margin-bottom:1.5rem;">
    <div class="card detail-item"><div class="label">Unit</div><div class="value"><a href="{{ route('units.show', $inspection->unit) }}" style="color:#2563eb;">{{ $inspection->unit->unit_number ?? '—' }}</a></div></div>
    <div class="card detail-item"><div class="label">Property</div><div class="value">{{ $inspection->unit->property->name ?? '—' }}</div></div>
    <div class="card detail-item"><div class="label">Conducted By</div><div class="value">{{ $inspection->conducted_by }}</div></div>
    <div class="card detail-item"><div class="label">Date</div><div class="value">{{ \Carbon\Carbon::parse($inspection->conducted_at)->format('M d, Y') }}</div></div>
    @if($inspection->notes)
    <div class="card detail-item" style="grid-column:1/-1;"><div class="label">Notes</div><div class="value" style="color:#475569;">{{ $inspection->notes }}</div></div>
    @endif
</div>

<div class="card">
    <div class="card-title">Checklist ({{ $inspection->items->count() }} items)</div>
    @if($inspection->items->count())
    <div class="table-wrap">
        <table>
            <thead><tr><th>Area</th><th>Condition</th><th>Notes</th></tr></thead>
            <tbody>
                @foreach($inspection->items as $item)
                @php
                    $cc = match($item->condition){ 'good'=>'badge-green','fair'=>'badge-yellow','poor'=>'badge-red','damaged'=>'badge-red',default=>'badge-gray' };
                @endphp
                <tr>
                    <td style="font-weight:500;">{{ $item->area }}</td>
                    <td><span class="badge {{ $cc }}">{{ ucfirst($item->condition) }}</span></td>
                    <td style="color:#64748b;">{{ $item->notes ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Summary bar --}}
    @php
        $counts = $inspection->items->groupBy('condition')->map->count();
        $total  = $inspection->items->count();
    @endphp
    <div style="margin-top:1.25rem;padding-top:1rem;border-top:1px solid #f1f5f9;">
        <div style="font-size:.8rem;font-weight:600;color:#374151;margin-bottom:.5rem;">Condition Summary</div>
        <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
            @foreach(['good'=>'#22c55e','fair'=>'#f59e0b','poor'=>'#ef4444','damaged'=>'#dc2626'] as $cond => $color)
            @if(isset($counts[$cond]))
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:.5rem;padding:.4rem .85rem;font-size:.8rem;">
                <span style="color:{{ $color }};font-weight:700;">{{ $counts[$cond] }}</span>
                <span style="color:#64748b;"> {{ ucfirst($cond) }}</span>
            </div>
            @endif
            @endforeach
        </div>
    </div>
    @else
    <p style="color:#94a3b8;font-size:.875rem;">No checklist items recorded.</p>
    @endif
</div>
@endsection
