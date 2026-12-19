<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>RONIX | Redeem Codes</title>
<link rel="stylesheet" href="{{ asset('css/ronix.css') }}?v=20261218-redeem-layout">
<style>
html,body{min-height:100%;margin:0}
body{background:#e5e5e5;color:#242424;font-family:Arial,Helvetica,sans-serif}
.redeem-wrap{width:min(460px,calc(100% - 36px));margin:54px auto 70px}
.redeem-card{background:transparent;border:0;border-radius:0;padding:0;box-shadow:none}
.redeem-card h1{margin:0 0 8px;color:#242424;font-size:29px;line-height:1.2;font-weight:700}
.redeem-intro{margin:0 0 24px;color:#555;font-size:14px;line-height:1.5}
.redeem-label{display:block;margin:0 0 8px;color:#333;font-size:13px;font-weight:600}
.redeem-code-input{display:block;width:100%;height:40px;box-sizing:border-box;padding:0 12px;border:1px solid #bcbcbc;border-radius:3px;background:#fff;color:#222;font:14px Arial,Helvetica,sans-serif;text-transform:uppercase;outline-color:#087fbd}
.redeem-agreement{display:flex;align-items:flex-start;gap:10px;margin:16px 0 18px;color:#333;font-size:12px;line-height:1.5}
.redeem-agreement input{width:13px;height:13px;margin:2px 0 0;flex:none;accent-color:#087fbd}
.redeem-agreement strong{color:#087fbd;font-weight:700}
.redeem-submit{display:block;width:100%;height:40px;border:1px solid #06699d!important;border-radius:3px!important;background:#087fbd!important;background-color:#087fbd!important;background-image:none!important;color:#fff!important;font-size:14px;font-weight:700;cursor:pointer;box-shadow:none!important;opacity:1!important}
.redeem-submit:hover,.redeem-submit:focus,.redeem-submit:active{background:#066fa8!important;background-color:#066fa8!important;color:#fff!important;filter:none!important}
.redeem-alert{margin:0 0 16px;padding:11px 13px;border-radius:3px;font-size:13px}
.redeem-ok{background:#eaf8ef;color:#176b3b}
.redeem-error{background:#fff0f0;color:#aa292f}
@media(max-width:520px){.redeem-wrap{margin-top:38px}.redeem-card h1{font-size:25px}}
</style>
</head>
<body>
@include('partials.ronix-header')
<div class="site-wrap ronix-standalone-shell">
 @include('partials.ronix-sidebar')
 <main class="content redeem-wrap">
 <section class="redeem-card">
  <h1>Redeem RONIX Codes</h1>
  <p class="redeem-intro">Enter your gift card or promo code below.</p>
  @if(session('redeem_success'))<div class="redeem-alert redeem-ok">{{ session('redeem_success') }}</div>@endif
  @if($errors->has('code'))<div class="redeem-alert redeem-error">{{ $errors->first('code') }}</div>@endif
  @if($errors->has('agreement'))<div class="redeem-alert redeem-error">{{ $errors->first('agreement') }}</div>@endif
  <form action="{{ route('redeem.submit') }}" method="POST">
   @csrf
   <label class="redeem-label" for="redeem-code">Code</label>
   <input class="redeem-code-input" id="redeem-code" type="text" name="code" maxlength="64" placeholder="Enter code" autocomplete="off" value="{{ old('code') }}" required>
   <label class="redeem-agreement">
    <input type="checkbox" name="agreement" value="1" required {{ old('agreement') ? 'checked' : '' }}>
    <span>By checking this box and clicking Redeem, I agree to the RONIX <strong>Terms of Service</strong> and <strong>Privacy Policy</strong>.</span>
   </label>
   <button class="redeem-submit" type="submit">Redeem</button>
  </form>
 </section>
 </main>
</div>
</body>
</html>
