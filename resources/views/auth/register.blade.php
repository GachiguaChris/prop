<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — PropTrack</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 2rem 1rem; }
        .card { background: #fff; border-radius: 1rem; padding: 2.5rem; width: 100%; max-width: 440px; box-shadow: 0 4px 24px rgba(0,0,0,.07); }
        .brand { text-align: center; font-size: 1.5rem; font-weight: 700; margin-bottom: 1.75rem; }
        .brand span { color: #2563eb; }
        h2 { font-size: 1.25rem; font-weight: 600; margin-bottom: .25rem; }
        .sub { font-size: .875rem; color: #64748b; margin-bottom: 1.75rem; }
        .form-group { margin-bottom: 1.1rem; }
        label { display: block; font-size: .85rem; font-weight: 500; margin-bottom: .4rem; }
        input[type=text], input[type=email], input[type=password], select { width: 100%; padding: .65rem .9rem; border: 1.5px solid #e2e8f0; border-radius: .5rem; font-size: .9rem; font-family: inherit; transition: border-color .2s; background: #fff; }
        input:focus, select:focus { outline: none; border-color: #2563eb; }
        .btn { width: 100%; padding: .75rem; background: #2563eb; color: #fff; border: none; border-radius: .5rem; font-size: .95rem; font-weight: 600; cursor: pointer; font-family: inherit; }
        .btn:hover { background: #1d4ed8; }
        .footer-link { text-align: center; margin-top: 1.25rem; font-size: .875rem; color: #64748b; }
        .footer-link a { color: #2563eb; font-weight: 500; }
        .field-error { color: #dc2626; font-size: .78rem; margin-top: .3rem; }
    </style>
</head>
<body>
<div class="card">
    <div class="brand"><span>Prop</span>Track</div>
    <h2>Create your account</h2>
    <p class="sub">Get started with PropTrack today</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group">
            <label for="name">Full name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            @error('name')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            @error('password')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="password_confirmation">Confirm password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>
        <button type="submit" class="btn">Create Account</button>
    </form>

    <div class="footer-link">
        Already have an account? <a href="{{ route('login') }}">Sign in</a>
    </div>
</div>
</body>
</html>
