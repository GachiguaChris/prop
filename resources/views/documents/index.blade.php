@extends('layouts.app')
@section('title', 'Documents')
@section('content')
<div class="page-header">
    <h1>Documents</h1>
    <a href="{{ route('documents.create') }}" class="btn-new">+ Upload Document</a>
</div>

<div class="card" style="margin-bottom:1rem;">
    <form method="GET" style="display:flex;gap:.75rem;align-items:flex-end;flex-wrap:wrap;">
        <div class="form-group" style="margin:0;">
            <label style="font-size:.78rem;">Category</label>
            <select name="category" onchange="this.form.submit()" style="padding:.45rem .75rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.85rem;font-family:inherit;background:#fff;">
                <option value="">All categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->value }}" {{ request('category') === $cat->value ? 'selected':'' }}>{{ ucfirst($cat->value) }}</option>
                @endforeach
            </select>
        </div>
        @if(request('category'))
        <a href="{{ route('documents.index') }}" class="btn-secondary">Clear</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>File Name</th><th>Category</th><th>Size</th><th>Uploaded</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($documents as $doc)
                <tr>
                    <td style="font-weight:500;">
                        📄 {{ $doc->original_name }}
                        @if($doc->scan_status === 'infected')
                        <span class="badge badge-red" style="margin-left:.5rem;">⚠ Infected</span>
                        @endif
                    </td>
                    <td><span class="badge badge-blue">{{ ucfirst($doc->category->value) }}</span></td>
                    <td style="color:#64748b;font-size:.8rem;">{{ $doc->size_bytes ? number_format($doc->size_bytes / 1024, 1).' KB' : '—' }}</td>
                    <td style="color:#64748b;font-size:.8rem;">{{ $doc->created_at->format('M d, Y') }}</td>
                    <td style="display:flex;gap:.4rem;">
                        <a href="{{ route('documents.download', $doc) }}" class="btn-secondary" style="padding:.3rem .6rem;font-size:.78rem;">⬇ Download</a>
                        <form method="POST" action="{{ route('documents.destroy', $doc) }}" onsubmit="return confirm('Delete this document?')">
                            @csrf @method('DELETE')
                            <button class="btn-danger" style="padding:.3rem .6rem;font-size:.78rem;">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="5">No documents uploaded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($documents->hasPages())
    <div style="padding:1rem;border-top:1px solid #e2e8f0;">{{ $documents->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
