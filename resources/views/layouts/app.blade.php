<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PropTrack') — PropTrack</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; color: #1e293b; display: flex; min-height: 100vh; }
        .sidebar { width: 240px; background: #1e293b; color: #cbd5e1; display: flex; flex-direction: column; flex-shrink: 0; overflow-y: auto; }
        .sidebar-brand { padding: 1.25rem 1.25rem .75rem; font-size: 1.3rem; font-weight: 700; color: #fff; border-bottom: 1px solid #334155; flex-shrink: 0; }
        .sidebar-brand span { color: #3b82f6; }
        .sidebar-role { padding: .5rem 1.25rem .5rem; font-size: .68rem; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: #3b82f6; }
        .sidebar-nav { flex: 1; padding: .25rem 0 1rem; }
        .nav-label { font-size: .65rem; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: #475569; padding: .75rem 1.25rem .2rem; }
        .nav-item { display: flex; align-items: center; gap: .65rem; padding: .5rem 1.25rem; font-size: .825rem; color: #94a3b8; transition: background .15s, color .15s; text-decoration: none; }
        .nav-item:hover, .nav-item.active { background: #334155; color: #fff; }
        .nav-item .icon { width: 1rem; text-align: center; font-size: .9rem; }
        .sidebar-footer { padding: .875rem 1.25rem; border-top: 1px solid #334155; font-size: .78rem; color: #64748b; flex-shrink: 0; }
        .sidebar-footer .user-name { color: #e2e8f0; font-weight: 500; margin-bottom: .1rem; }
        .sidebar-footer a { color: #64748b; text-decoration: none; font-size: .75rem; }
        .sidebar-footer a:hover { color: #94a3b8; }
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; min-width: 0; }
        .topbar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: .75rem 1.5rem; display: flex; align-items: center; gap: 1rem; flex-shrink: 0; }
        .topbar-title { font-size: 1rem; font-weight: 600; white-space: nowrap; }
        .search-form { flex: 1; max-width: 400px; display: flex; }
        .search-form input { width: 100%; padding: .45rem .85rem; border: 1.5px solid #e2e8f0; border-radius: .5rem 0 0 .5rem; font-size: .85rem; font-family: inherit; outline: none; }
        .search-form input:focus { border-color: #3b82f6; }
        .search-form button { padding: .45rem .85rem; background: #3b82f6; color: #fff; border: none; border-radius: 0 .5rem .5rem 0; cursor: pointer; font-size: .85rem; }
        .topbar-right { display: flex; align-items: center; gap: .75rem; margin-left: auto; }
        .avatar { width: 2rem; height: 2rem; border-radius: 50%; background: #3b82f6; color: #fff; display: flex; align-items: center; justify-content: center; font-size: .8rem; font-weight: 600; text-decoration: none; flex-shrink: 0; }
        .logout-btn { font-size: .8rem; color: #64748b; background: none; border: none; cursor: pointer; font-family: inherit; white-space: nowrap; }
        .logout-btn:hover { color: #ef4444; }
        .content { flex: 1; padding: 1.5rem; overflow-y: auto; }
        .stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
        .stat-card { background: #fff; border-radius: .75rem; padding: 1.1rem 1.25rem; border: 1px solid #e2e8f0; }
        .stat-card .label { font-size: .75rem; color: #64748b; margin-bottom: .35rem; }
        .stat-card .value { font-size: 1.65rem; font-weight: 700; line-height: 1; }
        .stat-card .sub { font-size: .72rem; color: #94a3b8; margin-top: .2rem; }
        .stat-card.accent { border-left: 4px solid #3b82f6; }
        .stat-card.green  { border-left: 4px solid #22c55e; }
        .stat-card.red    { border-left: 4px solid #ef4444; }
        .stat-card.yellow { border-left: 4px solid #f59e0b; }
        .stat-card.purple { border-left: 4px solid #8b5cf6; }
        .card { background: #fff; border-radius: .75rem; border: 1px solid #e2e8f0; padding: 1.25rem; }
        .card-title { font-size: .95rem; font-weight: 600; margin-bottom: .875rem; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; }
        .alert { padding: .75rem 1.1rem; border-radius: .5rem; margin-bottom: 1rem; font-size: .875rem; }
        .alert-success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .85rem; }
        th { text-align: left; padding: .6rem 1rem; background: #f8fafc; color: #64748b; font-weight: 600; font-size: .75rem; text-transform: uppercase; letter-spacing: .04em; border-bottom: 1px solid #e2e8f0; white-space: nowrap; }
        td { padding: .7rem 1rem; border-bottom: 1px solid #f1f5f9; color: #334155; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f8fafc; }
        .empty-row td { text-align: center; color: #94a3b8; padding: 2.5rem; }
        .badge { display: inline-block; padding: .18rem .6rem; border-radius: 9999px; font-size: .72rem; font-weight: 500; white-space: nowrap; }
        .badge-green  { background: #dcfce7; color: #166534; }
        .badge-yellow { background: #fef9c3; color: #854d0e; }
        .badge-red    { background: #fee2e2; color: #991b1b; }
        .badge-blue   { background: #dbeafe; color: #1e40af; }
        .badge-gray   { background: #f1f5f9; color: #475569; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }
        .form-card { background: #fff; border: 1px solid #e2e8f0; border-radius: .75rem; padding: 1.75rem; max-width: 680px; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; font-size: .83rem; font-weight: 500; margin-bottom: .35rem; color: #374151; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: .55rem .85rem; border: 1.5px solid #e2e8f0; border-radius: .5rem; font-size: .875rem; font-family: inherit; background: #fff; transition: border-color .15s; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #3b82f6; }
        .form-group textarea { resize: vertical; min-height: 80px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .field-error { color: #dc2626; font-size: .75rem; margin-top: .25rem; }
        .btn-submit { padding: .6rem 1.5rem; background: #2563eb; color: #fff; border: none; border-radius: .5rem; font-size: .875rem; font-weight: 600; cursor: pointer; font-family: inherit; transition: background .15s; }
        .btn-submit:hover { background: #1d4ed8; }
        .btn-danger { padding: .45rem .9rem; background: #ef4444; color: #fff; border: none; border-radius: .5rem; font-size: .8rem; font-weight: 500; cursor: pointer; font-family: inherit; }
        .btn-danger:hover { background: #dc2626; }
        .btn-secondary { padding: .45rem .9rem; background: #f1f5f9; color: #374151; border: 1px solid #e2e8f0; border-radius: .5rem; font-size: .8rem; font-weight: 500; cursor: pointer; font-family: inherit; text-decoration: none; display: inline-block; transition: background .15s; }
        .btn-secondary:hover { background: #e2e8f0; }
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem; flex-wrap: wrap; gap: .75rem; }
        .page-header h1 { font-size: 1.2rem; font-weight: 700; }
        .btn-new { padding: .5rem 1.1rem; background: #2563eb; color: #fff; border-radius: .5rem; font-size: .825rem; font-weight: 500; text-decoration: none; white-space: nowrap; }
        .btn-new:hover { background: #1d4ed8; }
        .detail-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 1rem; margin-bottom: 1.25rem; }
        .detail-item .label { font-size: .72rem; color: #64748b; text-transform: uppercase; letter-spacing: .04em; margin-bottom: .2rem; }
        .detail-item .value { font-size: .9rem; font-weight: 500; }
        .divider { border: none; border-top: 1px solid #e2e8f0; margin: 1.25rem 0; }
        @media(max-width:900px){ .grid-2,.grid-3{ grid-template-columns:1fr; } }
        @media(max-width:768px){ .sidebar{ display:none; } .search-form{ display:none; } }
    </style>
    @stack('styles')
</head>
<body>

@php $user = auth()->user(); @endphp

<aside class="sidebar">
    <div class="sidebar-brand"><span>Prop</span>Track</div>
    <div class="sidebar-role">
        @if($user->hasRole('super_admin') || $user->hasRole('org_admin')) 👑 Admin
        @elseif($user->hasRole('property_manager')) 🗝️ Property Manager
        @elseif($user->hasRole('accountant')) 💼 Accountant
        @elseif($user->hasRole('maintenance_staff')) 🔨 Maintenance
        @elseif($user->hasRole('renter_portal_user')) 🏡 Renter Portal
        @else ⊞ Staff
        @endif
    </div>
    <nav class="sidebar-nav">

        <a href="{{ url('/dashboard') }}" class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
            <span class="icon">⊞</span> Dashboard
        </a>

        @if($user->hasAnyRole(['super_admin','org_admin','property_manager']))
        <div class="nav-label">Properties</div>
        <a href="{{ url('/properties') }}" class="nav-item {{ request()->is('properties*') ? 'active' : '' }}">
            <span class="icon">🏠</span> Properties
        </a>
        <a href="{{ url('/units') }}" class="nav-item {{ request()->is('units*') ? 'active' : '' }}">
            <span class="icon">🚪</span> Units
        </a>
        <div class="nav-label">Tenancy</div>
        <a href="{{ url('/leases') }}" class="nav-item {{ request()->is('leases*') ? 'active' : '' }}">
            <span class="icon">📄</span> Leases
        </a>
        <a href="{{ url('/renters') }}" class="nav-item {{ request()->is('renters*') ? 'active' : '' }}">
            <span class="icon">👥</span> Renters
        </a>
        @endif

        @if($user->hasAnyRole(['super_admin','org_admin','accountant']))
        <div class="nav-label">Finance</div>
        <a href="{{ url('/payments') }}" class="nav-item {{ request()->is('payments*') ? 'active' : '' }}">
            <span class="icon">💳</span> Payments
        </a>
        <a href="{{ url('/invoices') }}" class="nav-item {{ request()->is('invoices*') ? 'active' : '' }}">
            <span class="icon">🧾</span> Invoices
        </a>
        <a href="{{ url('/accounting') }}" class="nav-item {{ request()->is('accounting*') ? 'active' : '' }}">
            <span class="icon">📒</span> Accounting
        </a>
        @endif

        @if($user->hasAnyRole(['super_admin','org_admin','property_manager','maintenance_staff']))
        <div class="nav-label">Operations</div>
        <a href="{{ url('/maintenance') }}" class="nav-item {{ request()->is('maintenance*') ? 'active' : '' }}">
            <span class="icon">🔧</span> Maintenance
        </a>
        <a href="{{ url('/work-orders') }}" class="nav-item {{ request()->is('work-orders*') ? 'active' : '' }}">
            <span class="icon">📋</span> Work Orders
        </a>
        <a href="{{ url('/inspections') }}" class="nav-item {{ request()->is('inspections*') ? 'active' : '' }}">
            <span class="icon">🔍</span> Inspections
        </a>
        <a href="{{ url('/vendors') }}" class="nav-item {{ request()->is('vendors*') ? 'active' : '' }}">
            <span class="icon">🏭</span> Vendors
        </a>
        @endif

        @if($user->hasAnyRole(['super_admin','org_admin','property_manager','accountant']))
        <div class="nav-label">Analytics</div>
        <a href="{{ url('/reports') }}" class="nav-item {{ request()->is('reports*') ? 'active' : '' }}">
            <span class="icon">📊</span> Reports
        </a>
        <a href="{{ url('/documents') }}" class="nav-item {{ request()->is('documents*') ? 'active' : '' }}">
            <span class="icon">📁</span> Documents
        </a>
        @endif

        @if($user->hasAnyRole(['super_admin','org_admin']))
        <div class="nav-label">System</div>
        <a href="{{ url('/audit') }}" class="nav-item {{ request()->is('audit*') ? 'active' : '' }}">
            <span class="icon">🕵️</span> Audit Log
        </a>
        <a href="{{ url('/settings') }}" class="nav-item {{ request()->is('settings*') ? 'active' : '' }}">
            <span class="icon">⚙️</span> Settings
        </a>
        @endif

        @if($user->hasRole('renter_portal_user'))
        <div class="nav-label">My Tenancy</div>
        <a href="{{ url('/dashboard') }}" class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
            <span class="icon">🏡</span> My Home
        </a>
        <a href="{{ url('/maintenance/create') }}" class="nav-item">
            <span class="icon">🔧</span> Request Repair
        </a>
        @endif

    </nav>
    <div class="sidebar-footer">
        <div class="user-name">{{ $user->name }}</div>
        <a href="{{ route('profile.edit') }}">My Profile</a>
    </div>
</aside>

<div class="main">
    <div class="topbar">
        <div class="topbar-title">@yield('title', 'Dashboard')</div>
        <form class="search-form" method="GET" action="{{ route('search') }}">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search properties, renters, payments…">
            <button type="submit">🔍</button>
        </form>
        <div class="topbar-right">
            <a href="{{ route('profile.edit') }}" class="avatar" title="{{ $user->name }}">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="logout-btn">Log out</button>
            </form>
        </div>
    </div>

    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">✕ {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</div>

@stack('scripts')
</body>
</html>
