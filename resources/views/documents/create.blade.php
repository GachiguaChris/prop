@extends('layouts.app')
@section('title', 'Upload Document')
@section('content')
<div class="page-header">
    <h1>Upload Document</h1>
    <a href="{{ route('documents.index') }}" class="btn-secondary">← Back</a>
</div>
<div class="form-card">
    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>File</label>
            <input type="file" name="file" required style="padding:.5rem;">
            <div style="font-size:.75rem;color:#64748b;margin-top:.25rem;">Max 10MB. PDF, images, Word, Excel accepted.</div>
            @error('file')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Category</label>
                <select name="category" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->value }}" {{ old('category') === $cat->value ? 'selected':'' }}>
                            {{ ucfirst($cat->value) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Related To (optional)</label>
                <input type="text" name="model_type" value="{{ old('model_type') }}" placeholder="e.g. Lease, RenterProfile">
            </div>
        </div>
        <div class="form-group">
            <label>Record ID (optional)</label>
            <input type="text" name="model_id" value="{{ old('model_id') }}" placeholder="UUID of the related record">
        </div>
        <button type="submit" class="btn-submit">Upload Document</button>
    </form>
</div>
@endsection
