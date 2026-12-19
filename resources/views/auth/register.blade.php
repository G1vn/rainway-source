<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign Up - RONIX</title>
    <style>
        * { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; }
        body { background: #f1f1f1; color: #393b3d; font-family: Arial, Helvetica, sans-serif; font-size: 14px; }
        .topbar { height: 48px; background: #0877bd; border-bottom: 1px solid #05649f; color: #fff; }
        .topbar-inner { width: min(100% - 28px, 1100px); height: 48px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; }
        .brand { display: inline-flex; align-items: center; gap: 8px; color: #fff; text-decoration: none; font-size: 25px; font-weight: 800; letter-spacing: -1.2px; }
        .brand-mark { display: inline-flex; width: 25px; height: 25px; align-items: center; justify-content: center; border: 2px solid #fff; border-radius: 4px; font-size: 17px; line-height: 1; }
        .top-login { color: #fff; text-decoration: none; font-size: 13px; }
        .top-login:hover { text-decoration: underline; }
        .page { width: min(100% - 28px, 980px); margin: 32px auto 50px; }
        .page-title { margin: 0 0 7px; color: #333; font-size: 25px; font-weight: 400; }
        .page-subtitle { margin: 0 0 22px; color: #777; font-size: 14px; }
        .signup-card { width: min(100%, 470px); margin: 0 auto; padding: 24px 28px 26px; background: #fff; border: 1px solid #d5d5d5; border-radius: 3px; box-shadow: 0 1px 2px rgba(0,0,0,.08); }
        .form-title { margin: 0 0 18px; color: #333; font-size: 21px; font-weight: 600; text-align: center; }
        .field { margin: 0 0 15px; }
        .field label { display: block; margin: 0 0 6px; color: #555; font-size: 13px; font-weight: 700; }
        .field input { display: block; width: 100%; height: 38px; padding: 8px 10px; border: 1px solid #c8c8c8; border-radius: 3px; background: #fff; color: #333; font: inherit; outline: none; }
        .field input:focus { border-color: #1685c5; box-shadow: 0 0 0 2px rgba(22,133,197,.13); }
        .field-hint { margin: 5px 0 0; color: #888; font-size: 11px; }
        .captcha { margin: 13px 0 16px; overflow: hidden; }
        .errors, .discord-error { margin: 0 0 15px; padding: 10px 12px; border: 1px solid #e2aaaa; border-radius: 3px; background: #fff1f1; color: #a12626; font-size: 13px; }
        .discord-success { margin: 0 0 15px; padding: 10px 12px; border: 1px solid #a8d7b5; border-radius: 3px; background: #eef9f0; color: #276738; font-size: 13px; }
        .signup-submit { display: block; width: 100%; min-height: 42px; border: 1px solid #075e98; border-radius: 3px; background: #0877bd; color: #fff; font-size: 16px; font-weight: 700; cursor: pointer; text-shadow: 0 1px rgba(0,0,0,.15); }
        .signup-submit:hover { background: #0669a9; }
        .separator { display: flex; align-items: center; gap: 12px; margin: 18px 0; color: #999; font-size: 11px; text-transform: uppercase; }
        .separator::before, .separator::after { content: ""; height: 1px; flex: 1; background: #e3e3e3; }
        .discord-button { display: flex; width: 100%; min-height: 42px; align-items: center; justify-content: center; gap: 9px; border: 1px solid #4752c4; border-radius: 3px; background: #5865f2; color: #fff; font-size: 14px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .discord-button:hover { background: #4752c4; }
        .discord-icon { font-size: 18px; line-height: 1; }
        .login-note { margin: 19px 0 0; color: #777; font-size: 13px; text-align: center; }
        .login-note a { color: #0877bd; font-weight: 700; text-decoration: none; }
        .login-note a:hover { text-decoration: underline; }
        .footer { margin: 24px 0 0; color: #999; font-size: 11px; text-align: center; }
        @media (max-width: 520px) {
            .page { margin-top: 22px; }
            .signup-card { padding: 20px 17px 22px; }
            .page-title { font-size: 22px; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="/" aria-label="RONIX home"><span class="brand-mark">R</span><span>RONIX</span></a>
            <a class="top-login" href="{{ route('login') }}">Already have an account? Log In</a>
        </div>
    </header>

    <main class="page">
        <h1 class="page-title">Sign Up and Start Exploring RONIX!</h1>
        <p class="page-subtitle">Create your account to join the community.</p>

        <section class="signup-card" aria-labelledby="signup-heading">
            <h2 class="form-title" id="signup-heading">Create Your Account</h2>

            @if ($errors->any())
                <div class="errors" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('discord_error'))
                <div class="discord-error" role="alert">{{ session('discord_error') }}</div>
            @endif

            @if (session('discord_verified'))
                <div class="discord-success" role="status">Discord verified as <strong>{{ session('discord_verified') }}</strong>. Finish the form below to link it to your RONIX account.</div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="field">
                    <label for="name">Username</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" minlength="3" maxlength="32" autocomplete="username" required autofocus>
                    <p class="field-hint">3–32 letters or numbers.</p>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" autocomplete="new-password" required>
                </div>

                <div class="field">
                    <label for="password_confirmation">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                </div>

                @if (config('captcha.sitekey') && config('captcha.secret') && config('captcha.sitekey') !== 'yoursitekey' && config('captcha.secret') !== 'yoursecretkey')
                    <div class="captcha">
                        {!! NoCaptcha::renderJs() !!}
                        {!! NoCaptcha::display() !!}
                    </div>
                @endif

                <button class="signup-submit" type="submit">Sign Up</button>
            </form>

            <div class="separator">or</div>

            <a class="discord-button" href="{{ route('discord.verify') }}">
                <span class="discord-icon" aria-hidden="true">💬</span>
                <span>Verify with Discord!</span>
            </a>

            <p class="login-note">Already registered? <a href="{{ route('login') }}">Log In</a></p>
        </section>

        <p class="footer">RONIX &copy; {{ date('Y') }}</p>
    </main>
</body>
</html>
