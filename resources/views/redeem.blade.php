<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>RONIX | Redeem Codes</title>
<link rel="stylesheet" href="{{ asset('css/ronix.css') }}?v=20261218-redeemblue">
<style>
.redeem-wrap{max-width:760px;margin:35px auto;padding:0 18px;color:#263244}.redeem-card{background:#fff;border:1px solid #e2e7ee;border-radius:16px;padding:30px;box-shadow:0 8px 25px #1720330c}.redeem-kicker{font-size:10px;font-weight:800;letter-spacing:1.5px;color:#1688c5}.redeem-card h1{margin:7px 0;color:#1d2939;font-size:28px}.redeem-card p{color:#778397;font-size:13px}.redeem-form{display:flex;gap:10px;margin-top:22px}.redeem-form input{flex:1;min-width:0;border:1px solid #d9e0e9;border-radius:9px;padding:13px;font-size:15px;text-transform:uppercase}html body .redeem-wrap .redeem-form button,html body .redeem-wrap .redeem-form button:hover,html body .redeem-wrap .redeem-form button:focus,html body .redeem-wrap .redeem-form button:focus-visible,html body .redeem-wrap .redeem-form button:active,html body .redeem-wrap .redeem-form button:visited{appearance:none!important;-webkit-appearance:none!important;border:1px solid #06699d!important;border-radius:9px!important;background:#087fbd!important;background-color:#087fbd!important;background-image:none!important;color:#fff!important;padding:0 22px;font-weight:750;cursor:pointer;box-shadow:none!important;outline-color:#087fbd;text-decoration:none!important}.redeem-alert{margin-top:16px;padding:12px 14px;border-radius:9px;font-size:13px}.redeem-ok{background:#eaf8ef;color:#176b3b}.redeem-error{background:#fff0f0;color:#aa292f}.redeem-foot{margin-top:18px;font-size:11px!important;color:#9aa3b1!important}@media(max-width:520px){.redeem-form{flex-direction:column}.redeem-form button{min-height:44px}}

/* Keep the Redeem action blue in every interaction state, including after clicking. */
html body .redeem-wrap .redeem-form > button[type="submit"],
html body .redeem-wrap .redeem-form > button[type="submit"]:link,
html body .redeem-wrap .redeem-form > button[type="submit"]:visited,
html body .redeem-wrap .redeem-form > button[type="submit"]:hover,
html body .redeem-wrap .redeem-form > button[type="submit"]:focus,
html body .redeem-wrap .redeem-form > button[type="submit"]:focus-visible,
html body .redeem-wrap .redeem-form > button[type="submit"]:active {
    background: #087fbd !important;
    background-color: #087fbd !important;
    background-image: none !important;
    color: #fff !important;
    border-color: #06699d !important;
    box-shadow: none !important;
    filter: none !important;
    opacity: 1 !important;
    outline-color: #087fbd !important;
}
</style></head><body>
<header class="topbar"><div class="top-inner"><a class="brand" href="{{ route('dashboard') }}"><span class="brand-wordmark">RONIX</span></a><a href="{{ route('dashboard') }}" style="color:#fff;text-decoration:none">Home</a></div></header>
<div class="redeem-wrap"><div class="redeem-card"><span class="redeem-kicker">RONIX REWARDS</span><h1>Redeem Codes</h1><p>Have a RONIX code? Enter it below to claim your reward.</p>
@if(session('redeem_success'))<div class="redeem-alert redeem-ok">{{ session('redeem_success') }}</div>@endif
@if($errors->has('code'))<div class="redeem-alert redeem-error">{{ $errors->first('code') }}</div>@endif
<form class="redeem-form" action="{{ route('redeem.submit') }}" method="POST">@csrf<input type="text" name="code" maxlength="64" placeholder="ENTER CODE" autocomplete="off" required><button type="submit" style="appearance:none!important;-webkit-appearance:none!important;background:#087fbd!important;background-color:#087fbd!important;background-image:none!important;color:#ffffff!important;border:1px solid #06699d!important;border-radius:9px!important;box-shadow:none!important;text-decoration:none!important;">Redeem</button></form>
<p class="redeem-foot">Each code can only be used once per account. Codes may expire or have limited uses.</p></div></div></body></html>