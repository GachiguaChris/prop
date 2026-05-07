@extends('layouts.app')
@section('title', 'Properties')
@section('content')

<div class="page-header">
    <h1>Properties</h1>
    <a href="{{ route('properties.create') }}" class="btn-new">+ New Property</a>
</div>

<div class="stats-row">
    <div class="stat-card accent"><div class="label">Properties</div><div class="value">{{ $totals['properties'] }}</div></div>
    <div class="stat-card accent"><div class="label">Total Units</div><div class="value">{{ $totals['units'] }}</div></div>
    <div class="stat-card green"><div class="label">Occupied</div><div class="value">{{ $totals['occupied'] }}</div></div>
    <div class="stat-card yellow"><div class="label">Vacant</div><div class="value">{{ $totals['vacant'] }}</div></div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Name</th><th>Type</th><th>Location</th><th>Units</th><th>Occupied</th><th>Vacant</th><th>Occupancy</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($properties as $p)
                @php
                    $occ = $p->units_count > 0 ? round(($p->occupied_count / $p->units_count) * 100) : 0;
                    $barColor = $occ >= 80 ? '#22c55e' : ($occ >= 50 ? '#f59e0b' : '#ef4444');
                @endphp
                <tr>
                    <td>
                        <a href="{{ route('properties.show', $p) }}" style="color:#2563eb;font-weight:600;">{{ $p->name }}</a>
                    </td>
                    <td><span class="badge badge-blue">{{ ucfirst(str_replace('_',' ',$p->type->value)) }}</span></td>
                    <td style="color:#64748b;">{{ $p->city }}, {{ $p->country }}</td>
                    <td>{{ $p->units_count }}</td>
                    <td style="color:#16a34a;font-weight:500;">{{ $p->occupied_count }}</td>
                    <td style="color:#f59e0b;font-weight:500;">{{ $p->vacant_count }}</td>
                    <td style="min-width:120px;">
                        <div style="display:flex;align-items:center;gap:.5rem;">
                            <div style="flex:1;background:#f1f5f9;border-radius:9999px;height:6px;">
                                <div style="background:{{ $barColor }};width:{{ $occ }}%;height:100%;border-radius:9999px;"></div>
                            </div>
                            <span style="font-size:.78rem;font-weight:600;color:#475569;">{{ $occ }}%</span>
                        </div>
                    </td>
                    <td style="display:flex;gap:.4rem;">
                        <a href="{{ route('properties.show', $p) }}" class="btn-secondary" style="padding:.3rem .7rem;font-size:.78rem;">View</a>
                        <a href="{{ route('properties.edit', $p) }}" class="btn-secondary" style="padding:.3rem .7rem;font-size:.78rem;">Edit</a>
                        <form method="POST" action="{{ route('properties.destroy', $p) }}" onsubmit="return confirm('Delete this property?')">
                            @csrf @method('DELETE')
                            <button class="btn-danger" style="padding:.3rem .7rem;font-size:.78rem;">Del</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="8">No properties yet. <a href="{{ route('properties.create') }}" style="color:#2563eb;">Add one</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
