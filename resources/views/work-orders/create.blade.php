@extends('layouts.app')
@section('title', 'New Work Order')
@section('content')
<div class="page-header">
    <h1>New Work Order</h1>
    <a href="{{ route('work-orders.index') }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('work-orders.store') }}">
        @csrf
        <div class="form-group">
            <label>Maintenance Request</label>
            <select name="maintenance_request_id" required>
                <option value="">Select open request</option>
                @foreach($maintenance as $m)
                    <option value="{{ $m->id }}" {{ old('maintenance_request_id') == $m->id ? 'selected':'' }}>
                        {{ $m->title }} — Unit {{ $m->unit->unit_number ?? '' }} ({{ ucfirst($m->priority) }})
                    </option>
                @endforeach
            </select>
            @error('maintenance_request_id')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Assign Vendor</label>
                <select name="vendor_id">
                    <option value="">No vendor yet</option>
                    @foreach($vendors as $v)
                        <option value="{{ $v->id }}" {{ old('vendor_id') == $v->id ? 'selected':'' }}>
                            {{ $v->name }} {{ $v->specialisation ? '('.$v->specialisation.')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="pending"     {{ old('status','pending') === 'pending'     ? 'selected':'' }}>Pending</option>
                    <option value="in_progress" {{ old('status') === 'in_progress' ? 'selected':'' }}>In Progress</option>
                    <option value="completed"   {{ old('status') === 'completed'   ? 'selected':'' }}>Completed</option>
                    <option value="cancelled"   {{ old('status') === 'cancelled'   ? 'selected':'' }}>Cancelled</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Estimated Cost (KES)</label>
                <input type="number" name="cost_cents" value="{{ old('cost_cents', 0) }}" min="0" placeholder="0">
            </div>
            <div class="form-group">
                <label>Completion Date</label>
                <input type="date" name="completed_at" value="{{ old('completed_at') }}">
            </div>
        </div>
        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" placeholder="Work details, instructions...">{{ old('notes') }}</textarea>
        </div>
        <button type="submit" class="btn-submit">Create Work Order</button>
    </form>
</div>
@endsection
