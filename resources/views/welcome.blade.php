<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PropTrack — Property Management</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; color: #1e293b; background: #f8fafc; }
        a { text-decoration: none; color: inherit; }

        /* NAV */
        nav { display: flex; align-items: center; justify-content: space-between; padding: 1rem 2rem; background: #fff; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 50; }
        .nav-brand { font-size: 1.4rem; font-weight: 700; color: #2563eb; }
        .nav-brand span { color: #1e293b; }
        .nav-links { display: flex; gap: 1rem; align-items: center; }
        .btn { padding: .5rem 1.25rem; border-radius: .5rem; font-weight: 500; font-size: .9rem; cursor: pointer; transition: background .2s; }
        .btn-outline { border: 1.5px solid #2563eb; color: #2563eb; background: transparent; }
        .btn-outline:hover { background: #eff6ff; }
        .btn-primary { background: #2563eb; color: #fff; border: none; }
        .btn-primary:hover { background: #1d4ed8; }

        /* HERO */
        .hero { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 5rem 2rem 4rem; background: linear-gradient(135deg, #eff6ff 0%, #f0fdf4 100%); }
        .hero h1 { font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 700; line-height: 1.15; max-width: 700px; }
        .hero h1 span { color: #2563eb; }
        .hero p { margin-top: 1.25rem; font-size: 1.1rem; color: #475569; max-width: 560px; line-height: 1.7; }
        .hero-actions { display: flex; gap: 1rem; margin-top: 2rem; flex-wrap: wrap; justify-content: center; }
        .hero-actions .btn { padding: .75rem 2rem; font-size: 1rem; }

        /* STATS */
        .stats { display: flex; justify-content: center; gap: 3rem; padding: 2.5rem 2rem; background: #fff; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; flex-wrap: wrap; }
        .stat { text-align: center; }
        .stat-value { font-size: 2rem; font-weight: 700; color: #2563eb; }
        .stat-label { font-size: .85rem; color: #64748b; margin-top: .25rem; }

        /* FEATURES */
        .section { padding: 4rem 2rem; max-width: 1100px; margin: 0 auto; }
        .section-title { text-align: center; font-size: 1.75rem; font-weight: 700; margin-bottom: .75rem; }
        .section-sub { text-align: center; color: #64748b; margin-bottom: 3rem; font-size: 1rem; }
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; }
        .feature-card { background: #fff; border: 1px solid #e2e8f0; border-radius: .75rem; padding: 1.75rem; transition: box-shadow .2s; }
        .feature-card:hover { box-shadow: 0 8px 24px rgba(37,99,235,.08); }
        .feature-icon { width: 2.75rem; height: 2.75rem; background: #eff6ff; border-radius: .5rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; font-size: 1.4rem; }
        .feature-card h3 { font-size: 1.05rem; font-weight: 600; margin-bottom: .5rem; }
        .feature-card p { font-size: .9rem; color: #64748b; line-height: 1.6; }

        /* ROLES */
        .roles-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; }
        .role-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: .75rem; padding: 1.25rem; text-align: center; }
        .role-card .role-icon { font-size: 2rem; margin-bottom: .5rem; }
        .role-card h4 { font-size: .95rem; font-weight: 600; }
        .role-card p { font-size: .8rem; color: #64748b; margin-top: .25rem; }

        /* CTA */
        .cta { background: #2563eb; color: #fff; text-align: center; padding: 4rem 2rem; }
        .cta h2 { font-size: 2rem; font-weight: 700; }
        .cta p { margin-top: .75rem; opacity: .85; font-size: 1rem; }
        .cta .btn-white { background: #fff; color: #2563eb; margin-top: 1.75rem; padding: .75rem 2rem; font-size: 1rem; border-radius: .5rem; font-weight: 600; display: inline-block; }
        .cta .btn-white:hover { background: #eff6ff; }

        /* FOOTER */
        footer { background: #1e293b; color: #94a3b8; text-align: center; padding: 1.5rem; font-size: .85rem; }
        footer span { color: #fff; font-weight: 600; }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">Prop<span>Track</span></div>
    <div class="nav-links">
        @auth
            <a href="{{ url('/dashboard') }}" class="btn btn-primary">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline">Log In</a>
            <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
        @endauth
    </div>
</nav>

<section class="hero">
    <h1>Smart Property Management <span>Made Simple</span></h1>
    <p>PropTrack helps landlords, property managers, and renters manage leases, payments, maintenance, and more — all in one place.</p>
    <div class="hero-actions">
        <a href="{{ route('register') }}" class="btn btn-primary">Start Free Trial</a>
        <a href="#features" class="btn btn-outline">See Features</a>
    </div>
</section>

<div class="stats">
    <div class="stat"><div class="stat-value">Multi-tenant</div><div class="stat-label">Isolated per organisation</div></div>
    <div class="stat"><div class="stat-value">Real-time</div><div class="stat-label">Payment & lease tracking</div></div>
    <div class="stat"><div class="stat-value">6 Roles</div><div class="stat-label">Granular access control</div></div>
    <div class="stat"><div class="stat-value">M-Pesa</div><div class="stat-label">Integrated payments</div></div>
</div>

<div class="section" id="features">
    <h2 class="section-title">Everything You Need</h2>
    <p class="section-sub">A complete toolkit for modern property management.</p>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">🏠</div>
            <h3>Property & Unit Management</h3>
            <p>Manage residential, commercial, and mixed-use properties with full unit lifecycle tracking.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📄</div>
            <h3>Lease Management</h3>
            <p>Create, renew, and terminate leases with automated reminders and document storage.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">💳</div>
            <h3>Payments & Invoicing</h3>
            <p>Track rent payments, generate invoices, and reconcile accounts with M-Pesa integration.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🔧</div>
            <h3>Maintenance Requests</h3>
            <p>Renters submit requests, staff get assigned work orders, managers track progress end-to-end.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🔍</div>
            <h3>Inspections</h3>
            <p>Schedule and record property inspections with itemised checklists and photo documentation.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📊</div>
            <h3>Reports & Accounting</h3>
            <p>Financial reports, occupancy analytics, and a full double-entry accounting ledger.</p>
        </div>
    </div>
</div>

<div style="background:#f8fafc; padding: 4rem 2rem;">
    <div class="section" style="padding:0">
        <h2 class="section-title">Built for Every Role</h2>
        <p class="section-sub">Tailored dashboards and permissions for each team member.</p>
        <div class="roles-grid">
            <div class="role-card"><div class="role-icon">👑</div><h4>Super Admin</h4><p>Full platform control</p></div>
            <div class="role-card"><div class="role-icon">🏢</div><h4>Org Admin</h4><p>Organisation management</p></div>
            <div class="role-card"><div class="role-icon">🗝️</div><h4>Property Manager</h4><p>Properties & leases</p></div>
            <div class="role-card"><div class="role-icon">🔨</div><h4>Maintenance Staff</h4><p>Work orders & repairs</p></div>
            <div class="role-card"><div class="role-icon">💼</div><h4>Accountant</h4><p>Payments & reports</p></div>
            <div class="role-card"><div class="role-icon">🏡</div><h4>Renter</h4><p>Portal & requests</p></div>
        </div>
    </div>
</div>

<div class="cta">
    <h2>Ready to streamline your properties?</h2>
    <p>Join property managers already using PropTrack to save time and reduce errors.</p>
    <a href="{{ route('register') }}" class="btn-white">Create Your Account</a>
</div>

<footer>
    &copy; {{ date('Y') }} <span>PropTrack</span>. All rights reserved.
</footer>

</body>
</html>
