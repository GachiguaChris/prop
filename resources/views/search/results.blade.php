@extends('layouts.app')
@section('title', 'Search')
@section('content')
<div class="page-header">
    <h1>Search Results</h1>
</div>

<div class="card" style="margin-bottom:1rem;">
    <form method="GET" action="{{ route('search') }}" style="display:flex;gap:.5rem;">
        <input type="text" name="q" value="{{ $q }}" placeholder="Search properties, renters, payments, maintenance…"
            style="flex:1;padding:.6rem .9rem;border:1.5px solid #e2e8f0;border-radius:.5rem;font-size:.9rem;font-family:inherit;" autofocus>
        <button type="submit" class="btn-submit">Search</button>
    </form>
</div>

@if(strlen($q) < 2)
<div style="text-align:center;padding:3rem;color:#94a3b8;">
    <div style="font-size:2.5rem;margin-bottom:1rem;">🔍</div>
    <p>Enter at least 2 characters to search.</p>
</div>
@elseif(empty($results))
<div style="text-align:center;padding:3rem;color:#94a3b8;">
    <div style="font-size:2.5rem;margin-bottom:1rem;">😕</div>
    <p>No results found for "<strong style="color:#1e293b;">{{ $q }}</strong>"</p>
</div>
@else
<div style="margin-bottom:.75rem;font-size:.875rem;color:#64748b;">
    {{ count($results) }} result(s) for "<strong style="color:#1e293b;">{{ $q }}</strong>"
</div>
<div style="display:flex;flex-direction:column;gap:.5rem;">
    @foreach($results as $result)
    <a href="{{ $result['url'] }}" style="display:flex;align-items:center;gap:1rem;background:#fff;border:1px solid #e2e8f0;border-radius:.75rem;padding:1rem 1.25rem;text-decoration:none;color:inherit;transition:box-shadow .15s;" onmouseover="this.style.boxShadow='0 4px 12px rgba(0,0,0,.08)'" onmouseout="this.style.boxShadow='none'">
        <div style="font-size:1.5rem;width:2.5rem;text-align:center;">{{ $result['icon'] }}</div>
        <div style="flex:1;">
            <div style="font-weight:600;font-size:.95rem;">{{ $result['title'] }}</div>
            <div style="font-size:.8rem;color:#64748b;margin-top:.15rem;">{{ $result['sub'] }}</div>
        </div>
        <span class="badge badge-blue">{{ $result['type'] }}</span>
        <span style="color:#94a3b8;font-size:1.1rem;">→</span>
    </a>
    @endforeach
</div>
@endif
@endsection
