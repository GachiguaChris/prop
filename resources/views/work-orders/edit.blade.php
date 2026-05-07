@extends('layouts.app')
@section('title', 'Edit Work Order')
@section('content')
<div class="page-header">
    <h1>Edit Work Order</h1>
    <a href="{{ route('work-orders.show', $workOrder) }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('work-orders.update', $workOrder) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Issue</label>
            <input type="text" value="{{ $workOrder->maintenanceRequest->title ?? '—' }}" disabled style="background:#f8fafc;color:#64748b;">
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Assign Vendor</label>
                <select name="vendor_id">
                    <option value="">No vendor</option>
                    @foreach($vendors as $v)
                        <option value="{{ $v->id }}" {{ $workOrder->vendor_id == $v->id ? 'selected':'' }}>
                            {{ $v->name }} {{ $v->specialisation ? '('.$v->specialisation.')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="pending"     {{ $workOrder->status === 'pending'     ? 'selected':'' }}>Pending</option>
                    <option value="in_progress" {{ $workOrder->status === 'in_progress' ? 'selected':'' }}>In Progress</option>
                    <option value="completed"   {{ $workOrder->status === 'completed'   ? 'selected':'' }}>Completed</option>
                    <option value="cancelled"   {{ $workOrder->status === 'cancelled'   ? 'selected':'' }}>Cancelled</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Cost (KES)</label>
                <input type="number" name="cost_cents" value="{{ old('cost_cents', $workOrder->cost_cents / 100) }}" min="0">
            </div>
            <div class="form-group">
                <label>Completion Date</label>
                <input type="date" name="completed_at" value="{{ old('completed_at', $workOrder->completed_at?->toDateString()) }}">
            </div>
        </div>
        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes">{{ old('notes', $workOrder->notes) }}</textarea>
        </div>
        <button type="submit" class="btn-submit">Save Changes</button>
    </form>
</div>
@endsection
