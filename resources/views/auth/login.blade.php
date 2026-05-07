<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In — PropTrack</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { background: #fff; border-radius: 1rem; padding: 2.5rem; width: 100%; max-width: 420px; box-shadow: 0 4px 24px rgba(0,0,0,.07); }
        .brand { text-align: center; font-size: 1.5rem; font-weight: 700; margin-bottom: 1.75rem; }
        .brand span { color: #2563eb; }
        h2 { font-size: 1.25rem; font-weight: 600; margin-bottom: .25rem; }
        .sub { font-size: .875rem; color: #64748b; margin-bottom: 1.75rem; }
        .form-group { margin-bottom: 1.1rem; }
        label { display: block; font-size: .85rem; font-weight: 500; margin-bottom: .4rem; }
        input[type=email], input[type=password] { width: 100%; padding: .65rem .9rem; border: 1.5px solid #e2e8f0; border-radius: .5rem; font-size: .9rem; font-family: inherit; transition: border-color .2s; }
        input:focus { outline: none; border-color: #2563eb; }
        .row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem; font-size: .85rem; }
        .row label { margin: 0; display: flex; align-items: center; gap: .4rem; font-weight: 400; cursor: pointer; }
        .row a { color: #2563eb; }
        .btn { width: 100%; padding: .75rem; background: #2563eb; color: #fff; border: none; border-radius: .5rem; font-size: .95rem; font-weight: 600; cursor: pointer; font-family: inherit; }
        .btn:hover { background: #1d4ed8; }
        .footer-link { text-align: center; margin-top: 1.25rem; font-size: .875rem; color: #64748b; }
        .footer-link a { color: #2563eb; font-weight: 500; }
        .error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; border-radius: .5rem; padding: .75rem 1rem; font-size: .85rem; margin-bottom: 1rem; }
        .field-error { color: #dc2626; font-size: .78rem; margin-top: .3rem; }
    </style>
</head>
<body>
<div class="card">
    <div class="brand"><span>Prop</span>Track</div>
    <h2>Welcome back</h2>
    <p class="sub">Sign in to your account</p>

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            @error('password')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="row">
            <label><input type="checkbox" name="remember"> Remember me</label>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}">Forgot password?</a>
            @endif
        </div>
        <button type="submit" class="btn">Sign In</button>
    </form>

    <div class="footer-link">
        Don't have an account? <a href="{{ route('register') }}">Create one</a>
    </div>
</div>
</body>
</html>
