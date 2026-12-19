<x-app-layout>
    <style>
        .ronix-settings{max-width:1080px;margin:30px auto;padding:0 18px;color:#333;font-family:Arial,Helvetica,sans-serif}
        .ronix-settings-title{font-size:32px;font-weight:400;margin:0 0 22px}
        .ronix-settings-tabs{display:flex;flex-wrap:wrap;background:#fff;border-bottom:1px solid #ddd;margin-bottom:22px}
        .ronix-settings-tabs a{flex:1 1 150px;text-align:center;padding:13px 12px;color:#333;text-decoration:none;font-size:16px;border-bottom:4px solid transparent}
        .ronix-settings-tabs a.active{border-bottom-color:#087eae;font-weight:600}
        .ronix-settings-panel{background:#fff;padding:14px;min-height:190px}\n        .ronix-social-title{font-size:23px;font-weight:300;margin:0 0 6px}\n        .ronix-social-form{background:#fff;padding:14px}\n        .ronix-social-field{margin:0 0 9px}\n        .ronix-social-field label{display:block;color:#777;font-size:14px;margin-bottom:2px}\n        .ronix-social-field input{display:block;width:100%;height:38px;border:1px solid #bbb;border-radius:3px;padding:7px 11px;font-size:14px;color:#333}\n        .ronix-social-save{display:flex;justify-content:flex-end;margin-top:6px}\n        .ronix-settings-button{background:#087eae;color:#fff;border:1px solid #066b96;border-radius:3px;padding:9px 28px;font-weight:400;cursor:pointer}
        .ronix-settings-panel h2{font-size:21px;margin:0 0 8px;font-weight:600}
        .ronix-settings-help{font-size:14px;color:#777;margin:0 0 18px}
        .ronix-settings-row{display:grid;grid-template-columns:190px minmax(0,1fr);gap:15px;align-items:center;padding:13px 0;border-top:1px solid #eee}
        .ronix-settings-row label{font-size:14px;font-weight:700;color:#555}
        .ronix-settings-row input,.ronix-settings-row textarea{width:100%;max-width:520px;border:1px solid #aaa;border-radius:3px;padding:9px;font-size:14px;background:#fff}
        .ronix-settings-button{background:#087fbd;color:#fff;border:0;border-radius:3px;padding:9px 17px;font-weight:700;cursor:pointer}
        .ronix-settings-note{background:#f5f5f5;border:1px solid #ddd;padding:13px 15px;font-size:14px;color:#555}
        .ronix-settings-error{color:#b42318;font-size:13px;margin:12px 0}
        @media(max-width:650px){.ronix-settings-row{grid-template-columns:1fr;gap:7px}.ronix-settings-tabs a{flex-basis:30%;font-size:13px}}
    </style>
    <main class="ronix-settings">
        <h1 class="ronix-settings-title">My Settings</h1>
        <nav class="ronix-settings-tabs" aria-label="Settings sections">
            <a class="{{ $section === 'account' ? 'active' : '' }}" href="{{ route('settings.section', ['section'=>'account']) }}">Account Info</a>
            <a class="{{ $section === 'security' ? 'active' : '' }}" href="{{ route('settings.section', ['section'=>'security']) }}">Security</a>
            <a class="{{ $section === 'social' ? 'active' : '' }}" href="{{ route('settings.section', ['section'=>'social']) }}">Social</a>
            <a class="{{ $section === 'privacy' ? 'active' : '' }}" href="{{ route('settings.section', ['section'=>'privacy']) }}">Privacy</a>
            <a class="{{ $section === 'billing' ? 'active' : '' }}" href="{{ route('settings.section', ['section'=>'billing']) }}">Billing</a>
        </nav>
        @if(session('settings_notice'))<div class="ronix-settings-note" style="margin-bottom:15px;">{{ session('settings_notice') }}</div>@endif
        @if($errors->any())<div class="ronix-settings-error">{{ $errors->first() }}</div>@endif
        @if(request()->query('error'))<div class="ronix-settings-error">Your blurb must be 765 characters or fewer.</div>@endif

        @if($section === 'account')
            <section class="ronix-settings-panel">
                <h2>Account Info</h2>
                <p class="ronix-settings-help">Edit the information shown on your RONIX account. Email is optional.</p>
                <form action="{{ route('settings.account.save') }}" method="POST">
                    @csrf
                    <div class="ronix-settings-row">
                        <label for="account_name">Username</label>
                        <div>
                            <input id="account_name" name="name" type="text" maxlength="32" minlength="3" autocomplete="username" value="{{ old('name', Auth::user()->name) }}" required>
                            <div class="ronix-settings-help">3–32 letters or numbers. Usernames must be unique.</div>
                        </div>
                    </div>
                    <div class="ronix-settings-row">
                        <label for="account_email">Email Address</label>
                        <div>
                            <input id="account_email" name="email" type="email" maxlength="255" autocomplete="email" value="{{ old('email', Auth::user()->email ?? '') }}" placeholder="Optional">
                            <div class="ronix-settings-help">You can leave this blank or update it later.</div>
                        </div>
                    </div>
                    <div class="ronix-settings-row">
                        <label for="blurb">Description</label>
                        <div>
                            <textarea rows="5" id="blurb" name="blurb" maxlength="765">{{ old('blurb', Auth::user()->blurb ?? '') }}</textarea>
                            <div class="ronix-settings-help">Up to 765 characters. This appears on your profile.</div>
                        </div>
                    </div>
                    <button class="ronix-settings-button" type="submit">Save Changes</button>
                </form>
            </section>
        @elseif($section === 'security')
            <section class="ronix-settings-panel">
                <h2>Security</h2><p class="ronix-settings-help">Keep your RONIX account secure.</p>
                <form action="{{ route('settings.password') }}" method="POST">@csrf
                    <div class="ronix-settings-row"><label for="current_password">Current Password</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required></div>
                    <div class="ronix-settings-row"><label for="password">New Password</label><input id="password" name="password" type="password" autocomplete="new-password" required></div>
                    <div class="ronix-settings-row"><label for="password_confirmation">Confirm New Password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
                    <button class="ronix-settings-button" type="submit">Update Password</button>
                </form>
            </section>
        @elseif($section === 'social')
            <h2 class="ronix-social-title">Social Networks</h2>
            <form class="ronix-social-form" action="{{ route('settings.social.save') }}" method="POST">
                @csrf
                @foreach (['twitter' => 'Twitter', 'discord' => 'Discord', 'telegram' => 'Telegram', 'tiktok' => 'TikTok', 'youtube' => 'YouTube', 'twitch' => 'Twitch', 'roblox' => 'ROBLOX'] as $field => $label)
                    <div class="ronix-social-field">
                        <label for="social_{{ $field }}">{{ $label }}</label>
                        <input id="social_{{ $field }}" name="{{ $field }}" type="text" maxlength="255" value="{{ old($field, Auth::user()->{$field} ?? '') }}" placeholder="e.g. @RONIX">
                    </div>
                @endforeach
                <div class="ronix-social-save"><button class="ronix-settings-button" type="submit">Save</button></div>
            </form>
        @elseif($section === 'privacy')
            <section class="ronix-settings-panel"><h2>Privacy</h2><p class="ronix-settings-help">Privacy information for your RONIX account.</p><div class="ronix-settings-note">Your profile and public activity may be visible to other RONIX users. Additional privacy controls are not available yet.</div></section>
        @elseif($section === 'billing')
            <section class="ronix-settings-panel"><h2>Billing</h2><p class="ronix-settings-help">Your RONIX account balance and purchases.</p>
                <div class="ronix-settings-row"><label>RONIX Robux Balance</label><div><strong style="color:#0875ad;">R$ {{ number_format((int) Auth::user()->ronix_robux) }}</strong></div></div>
                <div class="ronix-settings-note">Payment methods and subscription management are not available on RONIX yet. Browse items in the <a href="{{ route('shop') }}" style="color:#087fbd;">Catalog</a>.</div>
            </section>
        @endif
    </main>
</x-app-layout>