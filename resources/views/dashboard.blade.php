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
@include('partials.ronix-header')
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
 @include('partials.ronix-sidebar')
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
