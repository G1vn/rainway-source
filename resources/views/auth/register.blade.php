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
        .discord-icon { display: inline-flex; width: 22px; height: 22px; align-items: center; justify-content: center; flex: 0 0 22px; }
        .discord-icon svg { display: block; width: 22px; height: 22px; }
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
                <span class="discord-icon" aria-hidden="true"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path fill="currentColor" d="M20.317 4.37a19.8 19.8 0 0 0-4.885-1.515a.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.3 18.3 0 0 0-5.487 0a13 13 0 0 0-.617-1.25a.08.08 0 0 0-.079-.037A19.7 19.7 0 0 0 3.677 4.37a.1.1 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.08.08 0 0 0 .031.057a19.9 19.9 0 0 0 5.993 3.03a.08.08 0 0 0 .084-.028a14 14 0 0 0 1.226-1.994a.076.076 0 0 0-.041-.106a13 13 0 0 1-1.872-.892a.077.077 0 0 1-.008-.128a10 10 0 0 0 .372-.292a.07.07 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.07.07 0 0 1 .078.01q.181.149.373.292a.077.077 0 0 1-.006.127a12.3 12.3 0 0 1-1.873.892a.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.08.08 0 0 0 .084.028a19.8 19.8 0 0 0 6.002-3.03a.08.08 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.06.06 0 0 0-.031-.03M8.02 15.33c-1.182 0-2.157-1.085-2.157-2.419c0-1.333.956-2.419 2.157-2.419c1.21 0 2.176 1.096 2.157 2.42c0 1.333-.956 2.418-2.157 2.418m7.975 0c-1.183 0-2.157-1.085-2.157-2.419c0-1.333.955-2.419 2.157-2.419c1.21 0 2.176 1.096 2.157 2.42c0 1.333-.946 2.418-2.157 2.418"/></svg></span>
                <span>Verify with Discord!</span>
            </a>

            <p class="login-note">Already registered? <a href="{{ route('login') }}">Log In</a></p>
        </section>

        <p class="footer">RONIX &copy; {{ date('Y') }}</p>
    </main>
</body>
</html>
