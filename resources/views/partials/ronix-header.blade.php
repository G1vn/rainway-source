<link rel="stylesheet" href="{{ asset('css/ronix.css') }}">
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
   @php
    $ronixExactRobux = max(0, (int) Auth::user()->ronix_robux);
    if ($ronixExactRobux >= 1000000) {
        $ronixCompactRobux = rtrim(rtrim(number_format($ronixExactRobux / 1000000, 1, '.', ''), '0'), '.') . 'M';
    } elseif ($ronixExactRobux >= 1000) {
        $ronixCompactRobux = rtrim(rtrim(number_format($ronixExactRobux / 1000, 1, '.', ''), '0'), '.') . 'K';
    } else {
        $ronixCompactRobux = number_format($ronixExactRobux);
    }
@endphp
   <a class="currency-link robux-link" href="#" onclick="return false;" title="{{ number_format($ronixExactRobux) }} Robux" aria-label="{{ number_format($ronixExactRobux) }} Robux">
    <span class="robux-circle">R$</span>
    <span class="robux-amount"><span class="robux-short">{{ $ronixCompactRobux }}</span><span class="robux-exact">{{ number_format($ronixExactRobux) }}</span></span>
   </a>
   <div class="ronix-settings-menu">
    <button class="ronix-settings-trigger" type="button" aria-label="Open settings menu" aria-haspopup="true">
     <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 8.1a3.9 3.9 0 1 0 0 7.8 3.9 3.9 0 0 0 0-7.8Z"/><path d="M19.4 13.5a7.8 7.8 0 0 0 0-3l1.4-1.1-1.5-2.6-1.7.7a7.8 7.8 0 0 0-2.6-1.5L14.7 4h-3.1l-.3 2a7.8 7.8 0 0 0-2.6 1.5L7 6.8 5.5 9.4 6.9 10.5a7.8 7.8 0 0 0 0 3l-1.4 1.1L7 17.2l1.7-.7a7.8 7.8 0 0 0 2.6 1.5l.3 2h3.1l.3-2a7.8 7.8 0 0 0 2.6-1.5l1.7.7 1.5-2.6Z"/></svg>
    </button>
    <div class="ronix-settings-dropdown" role="menu" aria-label="Account menu">
     <div class="ronix-settings-dropdown-card">
      <a href="{{ route('settings') }}" role="menuitem">Settings</a>
      <form method="POST" action="{{ route('switch-account') }}">@csrf<button type="submit" role="menuitem">Switch Accounts</button></form>
      <div class="ronix-settings-dropdown-divider"></div>
      <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" role="menuitem">Log Out</button></form>
     </div>
    </div>
   </div>
  </div>
 </div>
</header>
