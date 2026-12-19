<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>RONIX | Home</title>
<style>.admin-link{display:inline-flex;align-items:center;color:#fff;font-size:12px;font-weight:bold;text-decoration:none;white-space:nowrap;margin-right:14px}.admin-link:hover{text-decoration:underline}@media(max-width:760px){.admin-link{font-size:10px;margin-right:7px}}@media(max-width:520px){.admin-link{font-size:9px;margin-right:5px}}.builders-club-link{color:#9a6a24!important;font-weight:bold!important}.builders-club-icon{display:inline-flex;align-items:center;justify-content:center;width:17px;height:17px;margin-right:5px;border-radius:3px;background:linear-gradient(135deg,#f7e4a1,#c99a42);color:#704915;font-size:12px;line-height:1}</style>
<link rel="stylesheet" href="{{ asset('css/ronix.css') }}">
<style>.user-badges{display:inline-flex;align-items:center;gap:9px;margin-left:8px;vertical-align:middle}.user-badges .verified-badge{width:38px;height:38px;display:block;overflow:visible;flex:none}.user-badges .creator-badge{width:54px;height:50px;display:block;overflow:visible;flex:none}.membership-badge{display:inline-flex;align-items:center;justify-content:center;width:26px;height:26px;margin-left:7px;border-radius:5px;color:#fff;font-size:18px;line-height:1;vertical-align:middle;box-shadow:inset 0 1px 0 #ffffff66;flex:none}.welcome-copy h1{display:flex;align-items:center;flex-wrap:wrap;gap:5px;line-height:1.25}.active-membership-slot{display:inline-flex;align-items:center}.membership-classic{background:#00a3dc}.membership-turbo{background:#ed8a00}.membership-outrageous{background:#dc1717}</style>
<style>
.ronix-home-announcement{display:flex;align-items:center;gap:12px;width:100%;padding:12px 24px;background:#087fb5;color:#fff;border-bottom:1px solid #056b9b;box-shadow:0 2px 5px rgba(0,0,0,.14);font-family:Arial,sans-serif;line-height:1.4;overflow-wrap:anywhere}
.ronix-home-announcement-label{flex:0 0 auto;font-size:11px;font-weight:800;letter-spacing:.08em}
.ronix-home-announcement-message{font-size:14px;font-weight:600}
@media(max-width:600px){.ronix-home-announcement{align-items:flex-start;flex-direction:column;gap:4px;padding:10px 14px}}
</style>
<style>
/* Keep notification and settings controls visible in the homepage header. */
.currency-balances > a[aria-label="Notifications"],
.currency-balances > a[aria-label="Settings"] {
 display:inline-flex !important;
 visibility:visible !important;
 opacity:1 !important;
 position:relative;
 z-index:5;
 flex:0 0 auto !important;
}
.currency-balances > a[aria-label="Notifications"] { min-width:30px; }
.currency-balances > a[aria-label="Settings"] { min-width:34px; }
</style>
</head>
<body>
<header class="topbar">
 <div class="top-inner">
  <a class="brand" href="{{ route('dashboard') }}"><span class="brand-wordmark">RONIX</span></a>
  <nav class="top-nav"><a href="#">Games</a><a href="{{ route('shop') }}">Catalog</a><a href="#">Develop</a></nav>
  <div class="search" role="search"><input type="search" aria-label="Search RONIX" placeholder="Search"><button type="button" aria-label="Submit search">⌕</button></div>
  <a class="admin-link" href="{{ route('adminpanel') }}" aria-label="Admin">Admin</a>
  <div class="currency-balances" style="display:flex!important;align-items:center;justify-content:flex-end;gap:14px;flex:0 0 auto;min-width:max-content;visibility:visible!important;opacity:1!important;">
   <a href="#" onclick="return false;" title="Notifications" aria-label="Notifications" style="position:relative;display:inline-flex!important;align-items:center;justify-content:center;flex:0 0 30px;width:30px;height:32px;color:#fff;text-decoration:none;visibility:visible!important;">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M12 22a2.25 2.25 0 0 0 2.24-2h-4.48A2.25 2.25 0 0 0 12 22Zm7-6-1.5-2V10a5.5 5.5 0 0 0-4.5-5.41V4a1 1 0 1 0-2 0v.59A5.5 5.5 0 0 0 6.5 10v4L5 16v1h14v-1Z"/></svg>
    <span style="position:absolute;top:0;right:0;min-width:12px;height:12px;padding:0 2px;border-radius:7px;background:#e53935;color:#fff;font-size:9px;line-height:12px;text-align:center;font-weight:700;">0</span>
   </a>
   <a class="currency-link robux-link" href="#"><span class="robux-circle">R$</span><span class="robux-amount">{{ number_format((int) Auth::user()->ronix_robux) }}</span></a>
   <a class="ronix-settings-link" href="{{ route('settings') }}" title="Settings" aria-label="Settings" style="display:inline-flex!important;align-items:center;justify-content:center;flex:0 0 34px;width:34px;height:34px;color:#fff;background:transparent;border:0;border-radius:0;text-decoration:none;visibility:visible!important;" onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 8.25a3.75 3.75 0 1 0 0 7.5 3.75 3.75 0 0 0 0-7.5Z"/><path d="m19.4 13.5 1.1.85-1.1 1.9-1.3-.45a7.9 7.9 0 0 1-1.55.9l-.2 1.35h-2.2l-.35-1.3a7.8 7.8 0 0 1-1.8 0l-.35 1.3h-2.2l-.2-1.35a7.9 7.9 0 0 1-1.55-.9l-1.3.45-1.1-1.9 1.1-.85a7.4 7.4 0 0 1 0-1.8l-1.1-.85 1.1-1.9 1.3.45a7.9 7.9 0 0 1 1.55-.9l.2-1.35h2.2l.35 1.3a7.8 7.8 0 0 1 1.8 0l.35-1.3h2.2l.2 1.35a7.9 7.9 0 0 1 1.55.9l1.3-.45 1.1 1.9-1.1.85a7.4 7.4 0 0 1 0 1.8Z" transform="translate(-.8 -1.1) scale(1.07)"/></svg></a>
  </div>
 </div>
</header>
@php
    $homepageAnnouncement = DB::table('site_announcements')
        ->whereNotNull('message')
        ->where('message', '!=', '')
        ->orderByDesc('id')
        ->value('message');
@endphp
@if (is_string($homepageAnnouncement) && trim($homepageAnnouncement) !== '')
 <section class="ronix-home-announcement" role="status" aria-live="polite">
  <span class="ronix-home-announcement-label">RONIX ANNOUNCEMENT</span>
  <span class="ronix-home-announcement-message">{{ $homepageAnnouncement }}</span>
 </section>
@endif
<div class="site-wrap">
 <aside class="sidebar" id="side-menu">
  <div class="side-user"><div class="avatar bacon-avatar"><img class="avatar-svg roblox-bacon-image" src="https://tr.rbxcdn.com/30DAY-Avatar-CD86CE66FD0EE45B119F4F48B405AD9F-Png/720/720/Avatar/Webp/noFilter" alt="Classic Roblox bacon-hair avatar"></div><div><b>{{ Auth::user()->name }}</b><small><span class="online-dot"></span>Online</small></div></div>
  <nav class="side-nav" aria-label="Main navigation">
<a class="active" href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg><span>Home</span></a>
<a href="/public/profile?id={{ Auth::user()->id }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="7" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2z"/></svg><span>Profile</span></a>
<a href="#"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h18v14H8l-5 4z"/><path d="M7 9h10M7 13h10"/></svg><span>Messages</span></a>
<a href="#"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="4"/><path d="M2 21v-2a7 7 0 0 1 14 0v2M17 4a4 4 0 0 1 0 8M19 14a6 6 0 0 1 3 5v2"/></svg><span>Friends</span></a>
<a href="{{ route('avatar') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="7" cy="6" r="3"/><path d="m4 11-2 9h7l2-9M15 4l-2 5 5 2 3-6M13 13l-2 8h9l1-8z"/></svg><span>Avatar</span></a>
<a href="#"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="7" width="16" height="15" rx="2"/><path d="M9 7V5a3 3 0 0 1 6 0v2M4 12h16"/></svg><span>Inventory</span></a>
<a href="#"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16l-4-4M20 7l-4 4M20 17H4l4 4M4 17l4-4"/></svg><span>Trade</span></a>
<a href="#"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M2 21v-2a7 7 0 0 1 14 0v2M16 15a5 5 0 0 1 6 5v1"/></svg><span>Groups</span></a>
<a href="{{ route('redeem') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l2 13H4zM9 8V5a3 3 0 0 1 6 0v3"/></svg><span>Redeem</span></a>
</nav>
  <div class="sidebar-bottom"><a class="ronix-upgrade-link" href="{{ route('builders-club') }}">Upgrade Now</a></div>
 </aside>
 <main class="content">
  <section class="welcome">
   <div class="welcome-avatar-circle"><div class="avatar bacon-avatar welcome-avatar"><img class="avatar-svg roblox-bacon-image" src="https://tr.rbxcdn.com/30DAY-Avatar-CD86CE66FD0EE45B119F4F48B405AD9F-Png/720/720/Avatar/Webp/noFilter" alt="Classic Roblox bacon-hair avatar"></div></div>
   <div class="welcome-copy"><h1>Hello, {{ Auth::user()->name }}! @if (Auth::user()->ronix_verified || Auth::user()->ronix_star_creator)
<span class="user-badges" aria-label="Account badges">
@if (Auth::user()->ronix_verified)
<svg class="verified-badge" viewBox="0 0 32 32" role="img" aria-label="Verified" title="Verified" xmlns="http://www.w3.org/2000/svg"><path d="M7 0 32 6 25 32 0 26Z" fill="#0866f5"/><path d="m9 15 5.7 5.7L25 9.5" fill="none" stroke="#fff" stroke-width="4.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
@endif
@if (Auth::user()->ronix_star_creator)
<svg class="creator-badge" viewBox="0 0 42 40" role="img" aria-label="Star Creator" title="Star Creator" xmlns="http://www.w3.org/2000/svg"><path d="M3 7h15c-4 4-7 10-10 16-2.5 5-3.5 9.5-3.5 14 5-7 11-13 18-17l2-2c2.5 3 3.5 6.5 3.5 10l4-6c6-2 9-7 9-13C41 3 36-2 30-2 23-2 18 2 17 7Z" fill="#fff"/><circle cx="30" cy="9" r="10.3" fill="#fff"/><path d="m30 1.3 2.3 5.2 5.7.4-4.4 3.7 1.4 5.5-5-3-4.9 3 1.3-5.5-4.3-3.7 5.6-.4Z" fill="#1b1b1f"/></svg>
@endif
</span>
@endif
<span id="active-membership-badge" class="active-membership-slot" aria-live="polite">
@if(in_array(Auth::user()->ronix_builders_club, ['classic', 'turbo', 'outrageous'], true))
<span class="membership-badge membership-{{ Auth::user()->ronix_builders_club }}" role="img" aria-label="{{ ucfirst(Auth::user()->ronix_builders_club) }} Builders Club" title="{{ ucfirst(Auth::user()->ronix_builders_club) }} Builders Club">♛</span>
@endif
</span></h1></div>
  </section>
  <section class="section friends">
   <div class="section-head"><h2>Friends</h2><a href="#">See All</a></div>
   <div class="friend-row">
    <div class="friend-tile"><div class="friend-avatar friend-image friend-image-1" role="img" aria-label="Roblox friend avatar"></div></div>
    <div class="friend-tile"><div class="friend-avatar friend-image friend-image-2" role="img" aria-label="Roblox friend avatar"></div></div>
    <div class="friend-tile"><div class="friend-avatar friend-image friend-image-3" role="img" aria-label="Roblox friend avatar"></div></div>
    <div class="friend-tile"><div class="friend-avatar friend-image friend-image-4" role="img" aria-label="Roblox friend avatar"></div></div>
    <div class="friend-tile"><div class="friend-avatar friend-image friend-image-5" role="img" aria-label="Roblox friend avatar"></div></div>
    <div class="friend-tile"><div class="friend-avatar friend-image friend-image-6" role="img" aria-label="Roblox friend avatar"></div></div>
    <div class="friend-tile"><div class="friend-avatar friend-image friend-image-7" role="img" aria-label="Roblox friend avatar"></div></div>
    <div class="friend-tile"><div class="friend-avatar friend-image friend-image-8" role="img" aria-label="Roblox friend avatar"></div></div>
    <div class="friend-tile"><div class="friend-avatar friend-image friend-image-9" role="img" aria-label="Roblox friend avatar"></div></div>
   </div>
  </section>
  <section class="section">
   <div class="section-head"><h2>Recently Played</h2><a href="#">See All</a></div>
   <div class="game-row"></div>
  </section>
  <section class="section favorites">
   <div class="section-head"><h2>My Favorites</h2><a href="#">See All</a></div>
   <div class="game-row"></div>
  </section>
  <footer>RONIX is a fan-made project and is not affiliated with Roblox Corporation.</footer>
 </main>
</div>
<script src="{{ asset('js/ronix.js') }}"></script>
</body>
</html>
<!-- Render redeploy trigger: 2026-12-18 -->
