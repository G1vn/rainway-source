<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign Up - RONIX</title>
    <link rel="stylesheet" href="{{ asset('css/ronix-auth.css') }}">
</head>
<body>
    <div class="poster-art" aria-hidden="true"></div>
    <div class="auth-overlay" aria-hidden="true"></div>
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
                    <label for="body_type">Choose your 2018 Roblox avatar</label>
                    <select id="body_type" name="body_type" required>
                        <option value="man" {{ old('body_type', 'man') === 'man' ? 'selected' : '' }}>Male — classic grey-and-blue avatar</option>
                        <option value="girl" {{ old('body_type') === 'girl' ? 'selected' : '' }}>Female — classic grey-and-blue avatar with the girl torso</option>
                    </select>
                    <p class="field-hint">You can customize your avatar later.</p>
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
