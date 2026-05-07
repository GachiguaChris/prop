@extends('layouts.app')
@section('title', 'Maintenance Request')
@section('content')
<div class="page-header">
    <h1>{{ $maintenance->title }}</h1>
    <a href="{{ route('maintenance.index') }}" class="btn-secondary">← Back</a>
</div>
@php
    $s = $maintenance->status->value;
    $badgeClass = match($s) { 'open' => 'badge-red', 'assigned','in_progress' => 'badge-yellow', 'closed' => 'badge-green', default => 'badge-gray' };
@endphp
<div class="detail-grid" style="margin-bottom:1.5rem;">
    <div class="card detail-item"><div class="label">Status</div><div class="value"><span class="badge {{ $badgeClass }}">{{ ucfirst(str_replace('_',' ',$s)) }}</span></div></div>
    <div class="card detail-item"><div class="label">Priority</div><div class="value">{{ ucfirst($maintenance->priority) }}</div></div>
    <div class="card detail-item"><div class="label">Unit</div><div class="value">{{ $maintenance->unit->unit_number ?? '—' }} — {{ $maintenance->unit->property->name ?? '' }}</div></div>
    <div class="card detail-item"><div class="label">Submitted</div><div class="value">{{ $maintenance->created_at->format('M d, Y') }}</div></div>
    @if($maintenance->assigned_at)
    <div class="card detail-item"><div class="label">Assigned At</div><div class="value">{{ $maintenance->assigned_at->format('M d, Y') }}</div></div>
    @endif
    @if($maintenance->closed_at)
    <div class="card detail-item"><div class="label">Closed At</div><div class="value">{{ $maintenance->closed_at->format('M d, Y') }}</div></div>
    @endif
</div>
<div class="card" style="margin-bottom:1rem;">
    <div class="card-title">Description</div>
    <p style="color:#475569;line-height:1.7;">{{ $maintenance->description }}</p>
</div>
@if($s !== 'closed')
<div class="form-card">
    <div class="card-title" style="margin-bottom:1rem;">Update Status</div>
    <form method="POST" action="{{ route('maintenance.update', $maintenance) }}">
        @csrf @method('PATCH')
        <div style="display:flex;gap:1rem;align-items:flex-end;">
            <div class="form-group" style="flex:1;margin:0;">
                <select name="status" required>
                    <option value="open" {{ $s == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="assigned" {{ $s == 'assigned' ? 'selected' : '' }}>Assigned</option>
                    <option value="in_progress" {{ $s == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="pending_inspection" {{ $s == 'pending_inspection' ? 'selected' : '' }}>Pending Inspection</option>
                    <option value="closed">Closed</option>
                </select>
            </div>
            <button type="submit" class="btn-submit">Update</button>
        </div>
    </form>
</div>
@endif
@endsection
