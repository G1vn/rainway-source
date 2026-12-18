<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>RONIX | Builders Club</title>
<link rel="stylesheet" href="{{ asset('css/ronix.css') }}">
<link rel="stylesheet" href="{{ asset('css/ronix-builders-club.css') }}?v=20261217-gridfix2">
<style>
/* Desktop: keep the sidebar and membership content side by side. */
@media (min-width: 761px) {
  html body .bc-layout {
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: nowrap !important;
    align-items: flex-start !important;
    gap: 18px !important;
    width: 100% !important;
    max-width: none !important;
    margin: 7px 0 24px !important;
    padding: 0 8px !important;
    box-sizing: border-box !important;
  }
  html body .bc-layout > aside#side-menu {
    flex: 0 0 180px !important;
    width: 180px !important;
    min-width: 180px !important;
    max-width: 180px !important;
    position: relative !important;
    inset: auto !important;
    float: none !important;
    margin: 0 !important;
    align-self: flex-start !important;
  }
  html body .bc-layout > .bc-page-shell {
    flex: 1 1 0 !important;
    display: grid !important;
    width: auto !important;
    min-width: 0 !important;
    max-width: none !important;
    margin: 0 !important;
    align-self: flex-start !important;
  }
}

/* Responsive Builders Club layout: compact navigation above content on phones. */
@media (max-width: 760px) {
  html body .bc-layout {
    display:flex!important; flex-direction:column!important; flex-wrap:nowrap!important;
    align-items:stretch!important; gap:10px!important; width:100%!important;
    margin:7px 0 20px!important; padding:0 8px!important; box-sizing:border-box!important;
  }
  html body .bc-layout>aside.sidebar {
    display:block!important; position:relative!important; inset:auto!important;
    width:100%!important; min-width:0!important; max-width:none!important;
    min-height:0!important; max-height:none!important; overflow:visible!important; margin:0!important;
  }
  html body .bc-layout>aside.sidebar .side-user {display:none!important}
  html body .bc-layout>aside.sidebar .side-nav {
    display:flex!important; flex-wrap:nowrap!important; gap:4px!important;
    overflow-x:auto!important; padding:5px!important; white-space:nowrap!important;
  }
  html body .bc-layout>aside.sidebar .side-nav a {
    flex:0 0 auto!important; height:32px!important; padding:0 9px!important;
    border:1px solid #ddd!important; border-radius:4px!important;
  }
  html body .bc-layout>aside.sidebar .sidebar-bottom {padding:5px 8px!important}
  html body .bc-layout>.bc-page-shell {
    display:block!important; width:100%!important; min-width:0!important;
    max-width:none!important; margin:0!important;
  }
  html body .bc-layout .bc-right {display:none!important}
  html body .bc-layout .bc-main {
    width:100%!important; min-width:0!important; overflow-x:auto!important; padding:12px 9px!important;
  }
  html body .bc-layout .bc-table {min-width:470px!important}
}
@media (max-width: 420px) {
  html body .bc-layout {padding:0 5px!important}
  html body .bc-layout .bc-main {padding:10px 6px!important}
  html body .bc-layout .bc-main h1 {font-size:17px!important}
}
</style>
</head>
<body>
<header class="topbar">
 <div class="top-inner">
  <a class="brand" href="{{ route('dashboard') }}"><span class="brand-wordmark">RONIX</span></a>
  <nav class="top-nav"><a href="{{ route('dashboard') }}">Games</a><a href="#">Catalog</a><a href="#">Develop</a></nav>
  <div class="search" role="search"><input type="search" aria-label="Search RONIX" placeholder="Search"><button type="button" aria-label="Submit search">⌕</button></div>
  <a class="admin-link" href="{{ route('adminpanel') }}" aria-label="Admin">Admin</a>
  <div class="currency-balances"><a class="currency-link robux-link" href="#"><span class="robux-circle">R$</span><span class="robux-amount">{{ number_format((int) Auth::user()->ronix_robux) }}</span></a></div>
 </div>
</header>
<div class="bc-layout">
<aside class="sidebar" id="side-menu">
  <div class="side-user"><div class="avatar bacon-avatar"><img class="avatar-svg roblox-bacon-image" src="https://tr.rbxcdn.com/30DAY-Avatar-CD86CE66FD0EE45B119F4F48B405AD9F-Png/720/720/Avatar/Webp/noFilter" alt="Classic Roblox bacon-hair avatar"></div><div><b>{{ Auth::user()->name }}</b><small><span class="online-dot"></span>Online</small></div></div>
  <nav class="side-nav" aria-label="Main navigation">
<a href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg><span>Home</span></a>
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
<div class="bc-page-shell">
 <main class="bc-main">
  <h1>Upgrade to RONIX Builders Club</h1>
  <div class="bc-subtitle">Every Builders Club membership is free on RONIX.</div>
  <div class="bc-tier-head"><div class="bc-tier-spacer" aria-hidden="true"></div><div class="bc-tier"><div class="bc-tier-name">Free</div><div class="bc-tier-icon" style="--tier-color:#bcbcbc"><svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="31" fill="#bcbcbc"/><path d="M13 39h38v5H13zM17 36h30l-3-12H20zM25 23l7-7 7 7M21 22h22v4H21zM26 39V30h4v9M34 39V30h4v9" fill="#fff"/><path d="M11 44h42v3H11z" fill="#fff"/></svg></div></div><div class="bc-tier"><div class="bc-tier-name">Classic</div><div class="bc-tier-icon" style="--tier-color:#00a3dc"><svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="31" fill="#00a3dc"/><path d="M13 39h38v5H13zM17 36h30l-3-12H20zM25 23l7-7 7 7M21 22h22v4H21zM26 39V30h4v9M34 39V30h4v9" fill="#fff"/><path d="M11 44h42v3H11z" fill="#fff"/></svg></div></div><div class="bc-tier"><div class="bc-tier-name">Turbo</div><div class="bc-tier-icon" style="--tier-color:#ed8a00"><svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="31" fill="#ed8a00"/><path d="M13 39h38v5H13zM17 36h30l-3-12H20zM25 23l7-7 7 7M21 22h22v4H21zM26 39V30h4v9M34 39V30h4v9" fill="#fff"/><path d="M11 44h42v3H11z" fill="#fff"/></svg></div></div><div class="bc-tier"><div class="bc-tier-name">Outrageous</div><div class="bc-tier-icon" style="--tier-color:#dc1717"><svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="31" fill="#dc1717"/><path d="M13 39h38v5H13zM17 36h30l-3-12H20zM25 23l7-7 7 7M21 22h22v4H21zM26 39V30h4v9M34 39V30h4v9" fill="#fff"/><path d="M11 44h42v3H11z" fill="#fff"/></svg></div></div></div>
  <table class="bc-table" aria-label="Builders Club membership comparison">
   <tbody>
    <tr><th scope="row">Join Groups</th><td>Unlimited</td><td>Unlimited</td><td>Unlimited</td><td>Unlimited</td></tr>
    <tr><th scope="row">Create Groups</th><td>100</td><td>100</td><td>100</td><td>100</td></tr>
    <tr><th scope="row">Signing Bonus*</th><td>R$100</td><td>R$100</td><td>R$100</td><td>R$100</td></tr>
    <tr><th scope="row">Paid Access</th><td>10%</td><td>70%</td><td>70%</td><td>70%</td></tr>
   </tbody>
  </table>
  <div class="bc-signing-note">* Signing bonus is for first-time membership purchase only.</div>
  <div class="bc-prices">
   <div class="bc-prices-spacer" aria-hidden="true"></div>
   <div class="bc-price-column"><div class="bc-price-group"><span>Free</span><strong>{{ Auth::user()->ronix_builders_club === 'free' ? 'IN THIS CLUB' : 'FREE' }}</strong>@if(Auth::user()->ronix_builders_club === 'free')<button class="bc-join-btn is-active" type="button" disabled>In this club</button>@else<form class="bc-join-form" method="POST" action="{{ route('builders-club.join') }}">@csrf<input type="hidden" name="tier" value="free"><button class="bc-join-btn" type="submit">Join Free</button></form>@endif</div></div>
   <div class="bc-price-column"><div class="bc-price-group"><span>Classic</span><strong>{{ Auth::user()->ronix_builders_club === 'classic' ? 'IN THIS CLUB' : 'FREE' }}</strong>@if(Auth::user()->ronix_builders_club === 'classic')<button class="bc-join-btn is-active" type="button" disabled>In this club</button>@else<form class="bc-join-form" method="POST" action="{{ route('builders-club.join') }}">@csrf<input type="hidden" name="tier" value="classic"><button class="bc-join-btn" type="submit">Join Free</button></form>@endif</div></div>
   <div class="bc-price-column"><div class="bc-price-group"><span>Turbo</span><strong>{{ Auth::user()->ronix_builders_club === 'turbo' ? 'IN THIS CLUB' : 'FREE' }}</strong>@if(Auth::user()->ronix_builders_club === 'turbo')<button class="bc-join-btn is-active" type="button" disabled>In this club</button>@else<form class="bc-join-form" method="POST" action="{{ route('builders-club.join') }}">@csrf<input type="hidden" name="tier" value="turbo"><button class="bc-join-btn" type="submit">Join Free</button></form>@endif</div></div>
   <div class="bc-price-column"><div class="bc-price-group"><span>Outrageous</span><strong>{{ Auth::user()->ronix_builders_club === 'outrageous' ? 'IN THIS CLUB' : 'FREE' }}</strong>@if(Auth::user()->ronix_builders_club === 'outrageous')<button class="bc-join-btn is-active" type="button" disabled>In this club</button>@else<form class="bc-join-form" method="POST" action="{{ route('builders-club.join') }}">@csrf<input type="hidden" name="tier" value="outrageous"><button class="bc-join-btn" type="submit">Join Free</button></form>@endif</div></div>
  </div>
  <div id="bc-join-status" class="bc-join-status" aria-live="polite">
@if(session('status'))
{{ session('status') }}
@elseif(Auth::user()->ronix_builders_club)
You are already in {{ ucfirst(Auth::user()->ronix_builders_club) }} Builders Club.
@else
Choose a free membership to add its badge beside your name on the homepage.
@endif
</div>
  <table class="bc-table bc-feature-table" aria-label="Builders Club membership features">
   <tbody><tr><th scope="row">Create Badges</th><td class="bc-no">No</td><td class="bc-yes">✓</td><td class="bc-yes">✓</td><td class="bc-yes">✓</td></tr><tr><th scope="row">BC Beta Features</th><td class="bc-no">No</td><td class="bc-yes">✓</td><td class="bc-yes">✓</td><td class="bc-yes">✓</td></tr><tr><th scope="row">Personal Servers</th><td class="bc-no">No</td><td class="bc-yes">✓</td><td class="bc-yes">✓</td><td class="bc-yes">✓</td></tr><tr><th scope="row">Trade System</th><td class="bc-no">No</td><td class="bc-yes">✓</td><td class="bc-yes">✓</td><td class="bc-yes">✓</td></tr></tbody>
  </table>
  <div class="bc-footnote">All four membership tiers are free on RONIX. No payment or subscription is required.</div>
 </main>
 <aside class="bc-right">
  <section class="bc-help">
   <h2>Builders Club</h2>
   <p>Builders Club was the classic Roblox membership, with extra building, trading, and customization features.</p>
   <p class="bc-right-small">This page recreates the classic membership comparison for RONIX.</p>
  </section>
  <section class="bc-help">
   <h2>Membership Benefits</h2>
   <ul><li>Unlimited group access</li><li>Sell clothing</li><li>Exclusive virtual items</li><li>Trading features</li></ul>
  </section>
 </aside>
</div>
</div>
<script src="{{ asset('js/ronix.js') }}"></script>
</body>
</html>