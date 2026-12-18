<x-app-layout>
    <x-slot name="header">
        <h2 style="font-size:24px;font-weight:700;color:#333;">Settings</h2>
    </x-slot>

    <style>
        .ronix-settings{max-width:1080px;margin:24px auto;padding:0 18px;color:#393939;font-family:Arial,sans-serif}
        .ronix-settings-title{font-size:27px;font-weight:700;margin:0 0 18px}
        .ronix-settings-tabs{display:flex;flex-wrap:wrap;gap:0;border-bottom:1px solid #c8c8c8;margin-bottom:20px}
        .ronix-settings-tabs a{display:block;padding:12px 17px;color:#555;text-decoration:none;font-size:14px;border:1px solid transparent;border-bottom:0}
        .ronix-settings-tabs a.active{background:#fff;border-color:#c8c8c8;color:#222;font-weight:700;position:relative;top:1px}
        .ronix-settings-panel{background:#fff;border:1px solid #d0d0d0;border-radius:3px;padding:22px;margin-bottom:18px}
        .ronix-settings-panel h3{font-size:19px;font-weight:700;margin:0 0 5px;color:#333}
        .ronix-settings-help{font-size:13px;color:#777;margin:0 0 18px}
        .ronix-settings-row{display:grid;grid-template-columns:190px minmax(0,1fr);gap:15px;align-items:center;padding:13px 0;border-top:1px solid #eee}
        .ronix-settings-row label{font-size:14px;font-weight:700;color:#555}
        .ronix-settings-row input,.ronix-settings-row textarea{width:100%;max-width:520px;border:1px solid #aaa;border-radius:3px;padding:9px;font-size:14px;background:#fff}
        .ronix-settings-button{background:#087fbd;color:#fff;border:0;border-radius:3px;padding:9px 17px;font-weight:700;cursor:pointer}
        .ronix-settings-note{background:#f4f4f4;border:1px solid #ddd;padding:12px 14px;font-size:13px;color:#555;border-radius:3px}
        .ronix-settings-error{color:#b42318;font-size:13px;margin-top:5px}
        @media(max-width:650px){.ronix-settings-row{grid-template-columns:1fr;gap:7px}.ronix-settings-tabs a{padding:10px 9px;font-size:12px}}
    </style>

    <main class="ronix-settings">
        <h1 class="ronix-settings-title">Account Settings</h1>
        <nav class="ronix-settings-tabs" aria-label="Settings sections">
            <a class="active" href="#account">Account Info</a>
            <a href="#security">Security</a>
            <a href="#privacy">Privacy</a>
            <a href="#billing">Billing</a>
            <a href="#notifications">Notifications</a>
        </nav>

        @if(session('settings_notice'))
            <div class="ronix-settings-note" style="margin-bottom:15px;">{{ session('settings_notice') }}</div>
        @endif
        @if($errors->any())
            <div class="ronix-settings-error" style="margin-bottom:15px;">{{ $errors->first() }}</div>
        @endif
        @if(request()->query('error'))
            <div class="ronix-settings-error" style="margin-bottom:15px;">Your blurb must be 765 characters or fewer.</div>
        @endif

        <section class="ronix-settings-panel" id="account">
            <h3>Account Info</h3>
            <p class="ronix-settings-help">Manage the basic information shown on your RONIX account.</p>
            <div class="ronix-settings-row"><label>Username</label><div>{{ Auth::user()->name }}</div></div>
            <div class="ronix-settings-row"><label>Email Address</label><div>{{ Auth::user()->email }} <span style="color:#888;font-size:12px;">(email changes are not available here)</span></div></div>
            <form action="{{ route('changeblurb') }}" method="POST">
                @csrf
                <div class="ronix-settings-row">
                    <label for="blurb">Profile Blurb</label>
                    <div><textarea rows="5" id="blurb" name="blurb" maxlength="765">{{ Auth::user()->blurb }}</textarea><div class="ronix-settings-help">Up to 765 characters. This appears on your profile.</div></div>
                </div>
                <button class="ronix-settings-button" type="submit">Save Changes</button>
            </form>
        </section>

        <section class="ronix-settings-panel" id="security">
            <h3>Security</h3>
            <p class="ronix-settings-help">Keep your RONIX account secure.</p>
            <form action="{{ route('settings.password') }}" method="POST">
                @csrf
                <div class="ronix-settings-row"><label for="current_password">Current Password</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required></div>
                <div class="ronix-settings-row"><label for="password">New Password</label><input id="password" name="password" type="password" autocomplete="new-password" required></div>
                <div class="ronix-settings-row"><label for="password_confirmation">Confirm New Password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
                <button class="ronix-settings-button" type="submit">Update Password</button>
            </form>
        </section>

        <section class="ronix-settings-panel" id="privacy">
            <h3>Privacy</h3>
            <p class="ronix-settings-help">Privacy information for your RONIX account.</p>
            <div class="ronix-settings-note">Your profile and public activity may be visible to other RONIX users. Privacy controls such as who can message you or see your inventory are not available yet.</div>
        </section>

        <section class="ronix-settings-panel" id="billing">
            <h3>Billing</h3>
            <p class="ronix-settings-help">Your RONIX account balance and purchases.</p>
            <div class="ronix-settings-row"><label>RONIX Robux Balance</label><div><strong style="color:#0875ad;">R$ {{ number_format((int) Auth::user()->ronix_robux) }}</strong></div></div>
            <div class="ronix-settings-note">Payment methods and subscription management are not available on RONIX yet. You can browse items in the <a href="{{ route('shop') }}" style="color:#087fbd;">Catalog</a>.</div>
        </section>

        <section class="ronix-settings-panel" id="notifications">
            <h3>Notifications</h3>
            <p class="ronix-settings-help">Manage how RONIX contacts you.</p>
            <div class="ronix-settings-note">Notification preferences are not available yet. This section is reserved for future RONIX notification controls.</div>
        </section>
    </main>
    <script>
        document.querySelectorAll('.ronix-settings-tabs a').forEach(function(tab){
            tab.addEventListener('click',function(){
                document.querySelectorAll('.ronix-settings-tabs a').forEach(function(item){item.classList.remove('active');});
                tab.classList.add('active');
            });
        });
        if (window.location.hash) {
            var selected = document.querySelector('.ronix-settings-tabs a[href="'+window.location.hash+'"]');
            if(selected){document.querySelectorAll('.ronix-settings-tabs a').forEach(function(item){item.classList.remove('active');});selected.classList.add('active');}
        }
    </script>
</x-app-layout>
