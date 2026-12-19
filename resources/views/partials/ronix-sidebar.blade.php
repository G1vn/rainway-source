<aside class="sidebar" id="side-menu">
    <div class="side-user">
        <div class="avatar bacon-avatar">
            <img class="avatar-svg roblox-bacon-image" src="https://tr.rbxcdn.com/30DAY-Avatar-CD86CE66FD0EE45B119F4F48B405AD9F-Png/720/720/Avatar/Webp/noFilter" alt="Classic Roblox bacon-hair avatar">
        </div>
        <div><b>{{ Auth::user()->name }}</b><small><span class="online-dot"></span>Online</small></div>
    </div>
    <nav class="side-nav" aria-label="Main navigation">
        <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg><span>Home</span></a>
        <a class="{{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile', ['id' => Auth::id()]) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="7" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2z"/></svg><span>Profile</span></a>
        <a href="#" aria-disabled="true"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h18v14H8l-5 4z"/><path d="M7 9h10M7 13h10"/></svg><span>Messages</span></a>
        <a href="#" aria-disabled="true"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="4"/><path d="M2 21v-2a7 7 0 0 1 14 0v2M17 4a4 4 0 0 1 0 8M19 14a6 6 0 0 1 3 5v2"/></svg><span>Friends</span></a>
        <a class="{{ request()->routeIs('avatar*') ? 'active' : '' }}" href="{{ route('avatar') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="7" cy="6" r="3"/><path d="m4 11-2 9h7l2-9M15 4l-2 5 5 2 3-6M13 13l-2 8h9l1-8z"/></svg><span>Avatar</span></a>
        <a href="{{ route('avatar') }}" aria-label="Open inventory through Avatar"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="7" width="16" height="15" rx="2"/><path d="M9 7V5a3 3 0 0 1 6 0v2M4 12h16"/></svg><span>Inventory</span></a>
        <a href="#" aria-disabled="true"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16l-4-4M20 7l-4 4M20 17H4l4 4M4 17l4-4"/></svg><span>Trade</span></a>
        <a href="#" aria-disabled="true"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M2 21v-2a7 7 0 0 1 14 0v2M16 15a5 5 0 0 1 6 5v1"/></svg><span>Groups</span></a>
        <a class="{{ request()->routeIs('redeem') ? 'active' : '' }}" href="{{ route('redeem') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l2 13H4zM9 8V5a3 3 0 0 1 6 0v3"/></svg><span>Redeem</span></a>
    </nav>
    <div class="sidebar-bottom"><a class="ronix-upgrade-link" href="{{ route('builders-club') }}">Upgrade Now</a></div>
</aside>