<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Log In - RONIX</title>
    <link rel="stylesheet" href="{{ asset('css/ronix-auth.css') }}">
</head>
<body>
    <div class="poster-art" aria-hidden="true"></div>
    <div class="auth-overlay" aria-hidden="true"></div>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="/" aria-label="RONIX home"><span class="brand-mark">R</span><span>RONIX</span></a>
            <a class="top-login" href="{{ route('register') }}">Need an account? Sign Up</a>
        </div>
    </header>

    <main class="page">
        <h1 class="page-title">Welcome Back to RONIX!</h1>
        <p class="page-subtitle">Log in to continue your RONIX journey.</p>

        <section class="signup-card" aria-labelledby="login-heading">
            <h2 class="form-title" id="login-heading">Log In</h2>

            @if (session('status'))
                <div class="discord-success" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="errors" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('error'))
                <div class="errors" role="alert">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="name">Username or Email</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="username" required autofocus>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" autocomplete="current-password" required>
                </div>

                <div class="remember-row">
                    <label for="remember_me">
                        <input id="remember_me" type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                </div>

                <button class="signup-submit" type="submit">Log In</button>
            </form>

            @if (Route::has('password.request'))
                <p class="login-note"><a href="{{ route('password.request') }}">Forgot your password?</a></p>
            @endif

            <p class="login-note">New to RONIX? <a href="{{ route('register') }}">Create an account</a></p>
        </section>

        <p class="footer">RONIX &copy; {{ date('Y') }}</p>
    </main>
</body>
</html>
