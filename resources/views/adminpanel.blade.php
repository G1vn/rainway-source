@php
    $adminName = Auth::user()->name;
    $isBanListOwner = (bool) (Auth::user()->is_owner ?? false);
    $users = DB::table('users')->where('status', 1)->orderBy('id')->paginate(10);
    if (session('adminsearched') === 'true') {
        $users = session('admindata');
        session(['adminsearched' => 'false']);
    }
    $banSearch = trim((string) request()->query('ban_search', ''));
    $bannedUsers = $isBanListOwner
        ? DB::table('users')
            ->where('status', 0)
            ->when($banSearch !== '', function ($query) use ($banSearch) {
                $query->where(function ($searchQuery) use ($banSearch) {
                    $searchQuery->where('name', 'like', '%' . $banSearch . '%');
                    if (ctype_digit($banSearch)) {
                        $searchQuery->orWhere('id', (int) $banSearch);
                    }
                });
            })
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'bans_page')
            ->appends(['ban_search' => $banSearch])
        : null;
    $currentAnnouncement = DB::table('site_announcements')->orderByDesc('id')->value('message');
    $catalogItems = DB::table('shop')->where('currency', 'robux')->orderByDesc('itemid')->limit(6)->get();
    $deleteSearch = trim((string) request()->query('delete_search', ''));
    $catalogItemsForDeletion = DB::table('shop')
        ->when($deleteSearch !== '', function ($query) use ($deleteSearch) {
            $query->where(function ($searchQuery) use ($deleteSearch) {
                $searchQuery->where('name', 'like', '%' . $deleteSearch . '%');
                if (ctype_digit($deleteSearch)) {
                    $searchQuery->orWhere('itemid', (int) $deleteSearch);
                }
            });
        })
        ->orderByDesc('itemid')
        ->get();
    $totalUsers = DB::table('users')->count();
    $totalCatalogItems = DB::table('shop')->count();
    $totalBannedUsers = DB::table('users')->where('status', 0)->count();
    $totalRobuxItems = DB::table('shop')->where('currency', 'robux')->count();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="rw-admin-page-heading">
            <span class="rw-admin-heading-mark">R</span>
            <div>
                <span class="rw-admin-eyebrow">CONTROL CENTER</span>
                <h2>Administration</h2>
            </div>
        </div>
    </x-slot>

    <div class="rw-admin-page"><section class="rw-admin-section" style="margin-bottom:18px">
<div class="rw-admin-section-head"><div class="rw-admin-section-title"><div class="rw-admin-section-icon">%</div><div><h3>Create Redeem Code</h3><p>Create a Robux code users can claim once per account.</p></div></div></div>
@if(session('admin_notice'))<div class="rw-admin-alert">{{ session('admin_notice') }}</div>@endif
@if($errors->any())<div class="rw-admin-error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<form method="POST" action="{{ route('admin.redeem-codes.store') }}">@csrf
<div class="rw-admin-form-grid">
<div class="rw-admin-field"><label for="redeem-code">Code</label><input id="redeem-code" type="text" name="code" maxlength="64" placeholder="WELCOME100" required></div>
<div class="rw-admin-field"><label for="redeem-reward">Robux reward</label><input id="redeem-reward" type="number" name="reward_amount" min="1" max="100000000" value="100" required></div>
<div class="rw-admin-field"><label for="redeem-limit">Maximum uses (optional)</label><input id="redeem-limit" type="number" name="max_uses" min="1" placeholder="Unlimited"></div>
<div class="rw-admin-field"><label for="redeem-expiry">Expiry date (optional)</label><input id="redeem-expiry" type="datetime-local" name="expires_at"></div></div>
<div class="rw-admin-inline-actions"><span class="rw-admin-field-hint">Codes are case-insensitive; each account can redeem each code once.</span><button class="rw-admin-button primary" type="submit">Create Code</button></div>
</form></section>
        <style>
            .rw-admin-page{--rw-ink:#172033;--rw-muted:#718096;--rw-line:#e5e9f0;--rw-red:#e3484d;--rw-red-dark:#c9363d;--rw-bg:#f4f6fa;max-width:1360px;margin:0 auto;padding:24px 22px 54px;color:var(--rw-ink)}
            .rw-admin-page *{box-sizing:border-box}
            .rw-admin-page-heading{display:flex;align-items:center;gap:11px}
            .rw-admin-page-heading .rw-admin-heading-mark{display:grid;place-items:center;width:34px;height:34px;border-radius:10px;background:#e3484d;color:#fff;font-size:18px;font-weight:900;box-shadow:0 4px 10px #e3484d35}
            .rw-admin-page-heading .rw-admin-eyebrow{display:block;color:#8993a5;font-size:9px;font-weight:800;letter-spacing:1.6px;line-height:1.2}
            .rw-admin-page-heading h2{margin:2px 0 0;font-size:17px;font-weight:800;color:#1d2638;line-height:1.2}
            .rw-admin-hero{position:relative;isolation:isolate;overflow:hidden;display:flex;align-items:center;justify-content:space-between;gap:22px;min-height:168px;padding:28px 30px;margin-bottom:20px;border-radius:18px;background:linear-gradient(115deg,#171d2b 0%,#202a3d 62%,#313144 100%);color:#fff;box-shadow:0 12px 28px #1c26371a}
            .rw-admin-hero:after{content:"";position:absolute;z-index:-1;right:-65px;top:-145px;width:360px;height:360px;border:52px solid #ffffff09;border-radius:50%;box-shadow:0 0 0 38px #ffffff05,0 0 0 82px #ffffff03}
            .rw-admin-hero-copy{min-width:0}
            .rw-admin-kicker{display:inline-flex;align-items:center;gap:7px;margin-bottom:11px;padding:5px 9px;border:1px solid #ffffff24;border-radius:999px;background:#ffffff0d;color:#ffd2d3;font-size:10px;font-weight:800;letter-spacing:1px;text-transform:uppercase}
            .rw-admin-kicker:before{content:"";width:6px;height:6px;border-radius:50%;background:#f06b70;box-shadow:0 0 0 4px #f06b7025}
            .rw-admin-hero h1{margin:0 0 7px;font-size:clamp(25px,3vw,34px);line-height:1.1;font-weight:850;letter-spacing:-.7px;color:#fff}
            .rw-admin-hero p{margin:0;color:#b7c1d1;font-size:13px;line-height:1.6}
            .rw-admin-hero p strong{color:#fff;font-weight:700}
            .rw-admin-hero-actions{display:flex;align-items:center;gap:9px;flex:0 0 auto;position:relative;z-index:1}
            .rw-admin-button{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:38px;padding:9px 14px;border:1px solid #dce2eb;border-radius:8px;background:#fff;color:#344054;font-size:12px;font-weight:750;cursor:pointer;text-decoration:none;white-space:nowrap;transition:transform .15s ease,box-shadow .15s ease,background .15s ease}
            .rw-admin-button:hover{transform:translateY(-1px);box-shadow:0 5px 12px #17203314}
            .rw-admin-button.primary{background:var(--rw-red);border-color:var(--rw-red);color:#fff}
            .rw-admin-button.primary:hover{background:var(--rw-red-dark);border-color:var(--rw-red-dark)}
            .rw-admin-button.danger{background:#fff5f5;border-color:#ffd5d7;color:#bf3038}
            .rw-admin-button.success{background:#eaf8f0;border-color:#ccebd8;color:#187744}
            .rw-admin-button.soft{background:#f7f8fb;border-color:#e6eaf0;color:#425066}
            .rw-admin-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px;margin-bottom:23px}
            .rw-admin-stat{display:flex;align-items:center;gap:13px;min-width:0;padding:16px 17px;border:1px solid var(--rw-line);border-radius:13px;background:#fff;box-shadow:0 3px 10px #17203308}
            .rw-admin-stat-icon{display:grid;place-items:center;width:41px;height:41px;flex:0 0 41px;border-radius:11px;background:#fff0f0;color:#db454b;font-size:17px;font-weight:900}
            .rw-admin-stat:nth-child(2) .rw-admin-stat-icon{background:#eef4ff;color:#4778d8}
            .rw-admin-stat:nth-child(3) .rw-admin-stat-icon{background:#fff6e8;color:#c9892d}
            .rw-admin-stat:nth-child(4) .rw-admin-stat-icon{background:#edf8f2;color:#268553}
            .rw-admin-stat-label{display:block;color:#8490a2;font-size:10px;font-weight:800;letter-spacing:.7px;text-transform:uppercase}
            .rw-admin-stat-value{display:block;margin-top:3px;color:#1d2939;font-size:23px;font-weight:850;line-height:1.05;font-variant-numeric:tabular-nums}
            .rw-admin-content{display:grid;grid-template-columns:minmax(0,1fr);gap:17px}
            .rw-admin-section{min-width:0;padding:22px 23px;border:1px solid var(--rw-line);border-radius:14px;background:#fff;box-shadow:0 4px 13px #17203308}
            .rw-admin-section-head{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;margin-bottom:17px}
            .rw-admin-section-title{display:flex;align-items:center;gap:11px}
            .rw-admin-section-icon{display:grid;place-items:center;width:35px;height:35px;flex:0 0 35px;border-radius:10px;background:#fff0f0;color:#d8464c;font-size:16px;font-weight:900}
            .rw-admin-section-title h3{margin:0;color:#202b3e;font-size:16px;font-weight:850;line-height:1.3}
            .rw-admin-section-title p{margin:3px 0 0;color:#8a94a5;font-size:11px;line-height:1.5}
            .rw-admin-section-tag{padding:5px 8px;border-radius:999px;background:#f3f5f8;color:#718096;font-size:10px;font-weight:800;white-space:nowrap}
            .rw-admin-alert{display:flex;align-items:center;gap:10px;margin-bottom:15px;padding:12px 15px;border:1px solid #ccebd8;border-radius:10px;background:#effaf3;color:#176b3b;font-size:13px;font-weight:650}
            .rw-admin-alert:before{content:"✓";display:grid;place-items:center;width:22px;height:22px;flex:0 0 22px;border-radius:50%;background:#d5f2df;font-weight:900}
            .rw-admin-error{margin:0 0 15px;padding:12px 15px;border:1px solid #ffd1d3;border-radius:10px;background:#fff3f3;color:#aa292f;font-size:12px;line-height:1.6}
            .rw-admin-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px}
            .rw-admin-field{display:flex;flex-direction:column;gap:6px;min-width:0}
            .rw-admin-field.full{grid-column:1/-1}
            .rw-admin-field label{color:#566276;font-size:11px;font-weight:800}
            .rw-admin-page input[type=text],.rw-admin-page input[type=number],.rw-admin-page textarea,.rw-admin-page select{display:block;width:100%;min-height:42px;padding:10px 12px;border:1px solid #dce2eb;border-radius:8px;outline:none;background:#fff;color:#202b3e;font:inherit;font-size:13px;transition:border-color .15s ease,box-shadow .15s ease}
            .rw-admin-page input:focus,.rw-admin-page textarea:focus,.rw-admin-page select:focus{border-color:#e36a70;box-shadow:0 0 0 3px #e3484d18}
            .rw-admin-page input::placeholder,.rw-admin-page textarea::placeholder{color:#a0a9b7}
            .rw-admin-page textarea{min-height:86px;resize:vertical}
            .rw-admin-field-hint{color:#929cac;font-size:10px;line-height:1.5}
            .rw-admin-inline-actions{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:14px}
            .rw-admin-checkbox{display:flex;align-items:center;gap:9px;min-height:42px;color:#596579;font-size:12px;font-weight:650}
            .rw-admin-checkbox input{width:16px;height:16px;accent-color:var(--rw-red)}
            .rw-admin-note{margin-top:12px;padding:10px 12px;border-radius:8px;background:#f7f8fb;color:#7c8798;font-size:11px;line-height:1.6}
            .rw-admin-note strong{color:#536074}
            .rw-admin-empty{display:flex;align-items:center;gap:12px;padding:16px;border:1px dashed #d9e0e9;border-radius:10px;background:#fafbfd;color:#8792a3;font-size:12px}
            .rw-admin-empty-icon{display:grid;place-items:center;width:32px;height:32px;flex:0 0 32px;border-radius:9px;background:#edf8f2;color:#23824d;font-weight:900}
            .rw-admin-recent{margin-top:18px;border-top:1px solid #edf0f4;padding-top:15px}
            .rw-admin-recent-title{margin-bottom:8px;color:#5a6679;font-size:11px;font-weight:850;text-transform:uppercase;letter-spacing:.7px}
            .rw-admin-item{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid #eef1f5;font-size:12px}
            .rw-admin-item:last-child{border-bottom:0}
            .rw-admin-item strong{display:block;color:#344054;font-weight:800}
            .rw-admin-item small{display:block;margin-top:2px;color:#929cac;font-size:10px}
            .rw-admin-item-price{color:#187744;font-size:12px;font-weight:850;white-space:nowrap}
            .rw-admin-users-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:15px}
            .rw-admin-search{display:flex;align-items:center;gap:8px;width:min(100%,520px)}
            .rw-admin-search input{flex:1;min-width:0}
            .rw-admin-table-wrap{width:100%;overflow-x:auto;border:1px solid #e8ecf2;border-radius:10px}
            .rw-admin-table{width:100%;border-collapse:separate;border-spacing:0;font-size:12px;min-width:820px}
            .rw-admin-table th{padding:12px 13px;background:#f7f8fb;color:#7a8698;font-size:9px;font-weight:850;letter-spacing:.8px;text-align:left;text-transform:uppercase;border-bottom:1px solid #e7ebf1;white-space:nowrap}
            .rw-admin-table td{padding:13px;border-bottom:1px solid #eef1f5;text-align:left;vertical-align:middle;color:#526074}
            .rw-admin-table tr:last-child td{border-bottom:0}
            .rw-admin-table tbody tr:hover{background:#fcfcfe}
            .rw-admin-user{display:flex;align-items:center;gap:9px;min-width:160px}
            .rw-admin-avatar{display:grid;place-items:center;width:31px;height:31px;flex:0 0 31px;border-radius:9px;background:#fce8e9;color:#c63a42;font-size:11px;font-weight:900;text-transform:uppercase}
            .rw-admin-user a{color:#273449;font-weight:800;text-decoration:none}
            .rw-admin-user a:hover{color:#d83e46;text-decoration:underline}
            .rw-admin-user-id{display:block;margin-top:2px;color:#9ba5b3;font-size:9px}
            .rw-admin-status{display:inline-flex;align-items:center;gap:5px;margin:2px 3px 2px 0;padding:5px 8px;border-radius:999px;background:#f1f3f6;color:#687487;font-size:9px;font-weight:800;white-space:nowrap}
            .rw-admin-status.good{background:#eaf8ef;color:#1d7a46}
            .rw-admin-status.good:before{content:"✓";font-size:10px}
            .rw-admin-muted{color:#9aa4b3;font-size:11px}
            .rw-admin-balance{color:#197746;font-size:12px;font-weight:850;font-variant-numeric:tabular-nums;white-space:nowrap}
            .rw-admin-actions{display:flex;gap:5px;align-items:center;flex-wrap:wrap;max-width:330px}
            .rw-admin-actions form{display:inline-flex;margin:0}
            .rw-admin-actions .rw-admin-button{min-height:30px;padding:6px 8px;font-size:10px}
            .rw-admin-pagination{margin-top:16px}
            .rw-admin-pagination nav{display:flex;justify-content:space-between;align-items:center;gap:10px}
            .rw-admin-pagination svg{width:16px;height:16px}
            .rw-admin-pagination a,.rw-admin-pagination span{font-size:11px}
            .rw-admin-footer{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:17px;color:#a1aab8;font-size:10px}
            .rw-admin-footer strong{color:#657184}
            @media(max-width:900px){.rw-admin-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.rw-admin-hero{align-items:flex-start;flex-direction:column}.rw-admin-hero-actions{width:100%}}
            @media(max-width:620px){.rw-admin-page{padding:15px 12px 35px}.rw-admin-hero{min-height:0;padding:22px 19px;border-radius:13px}.rw-admin-hero h1{font-size:26px}.rw-admin-hero-actions{flex-wrap:wrap}.rw-admin-stats{gap:8px}.rw-admin-stat{gap:9px;padding:12px 10px}.rw-admin-stat-icon{width:34px;height:34px;flex-basis:34px}.rw-admin-stat-value{font-size:20px}.rw-admin-section{padding:16px 13px;border-radius:11px}.rw-admin-section-head,.rw-admin-users-head{align-items:flex-start;flex-direction:column}.rw-admin-form-grid{grid-template-columns:1fr}.rw-admin-field.full{grid-column:auto}.rw-admin-search{width:100%}.rw-admin-search .rw-admin-button{padding:8px 10px}}
            @media(max-width:380px){.rw-admin-stats{grid-template-columns:1fr 1fr}.rw-admin-stat{align-items:flex-start;flex-direction:column}.rw-admin-stat-value{font-size:19px}}
        </style>

        @if (session('admin_notice'))
            <div class="rw-admin-alert" role="status">{{ session('admin_notice') }}</div>
        @endif
        @if ($errors->any())
            <div class="rw-admin-error" role="alert">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <header class="rw-admin-hero">
            <div class="rw-admin-hero-copy">
                <span class="rw-admin-kicker">Secure control center · Key unlocked</span>
                <h1>Welcome back, {{ $adminName }}.</h1>
                <p>Manage the Rainway community, catalog, and site announcements from one place.</p>
            </div>
            <div class="rw-admin-hero-actions">
                <a href="#rw-admin-users" class="rw-admin-button primary">Manage users <span aria-hidden="true">→</span></a>
                <form action="{{ route('adminpanel.lock') }}" method="POST">
                    @csrf
                    <button class="rw-admin-button soft" type="submit"><span aria-hidden="true">⌑</span> Lock panel</button>
                </form>
            </div>
        </header>

        <section class="rw-admin-stats" aria-label="Rainway overview">
            <article class="rw-admin-stat">
                <span class="rw-admin-stat-icon" aria-hidden="true">♙</span>
                <div><span class="rw-admin-stat-label">Total users</span><strong class="rw-admin-stat-value">{{ number_format($totalUsers) }}</strong></div>
            </article>
            <article class="rw-admin-stat">
                <span class="rw-admin-stat-icon" aria-hidden="true">▦</span>
                <div><span class="rw-admin-stat-label">Catalog items</span><strong class="rw-admin-stat-value">{{ number_format($totalCatalogItems) }}</strong></div>
            </article>
            <article class="rw-admin-stat">
                <span class="rw-admin-stat-icon" aria-hidden="true">⛔</span>
                <div><span class="rw-admin-stat-label">Banned users</span><strong class="rw-admin-stat-value">{{ number_format($totalBannedUsers) }}</strong></div>
            </article>
            <article class="rw-admin-stat">
                <span class="rw-admin-stat-icon" aria-hidden="true">R$</span>
                <div><span class="rw-admin-stat-label">Robux items</span><strong class="rw-admin-stat-value">{{ number_format($totalRobuxItems) }}</strong></div>
            </article>
        </section>

        <div class="rw-admin-content">
            <section class="rw-admin-section" id="rw-admin-review">
                <div class="rw-admin-section-head">
                    <div class="rw-admin-section-title">
                        <span class="rw-admin-section-icon" aria-hidden="true">✓</span>
                        <div><h3>Pending review</h3><p>Items or reports waiting for administrator attention.</p></div>
                    </div>
                    <span class="rw-admin-section-tag">Review queue</span>
                </div>
                <div class="rw-admin-empty">
                    <span class="rw-admin-empty-icon" aria-hidden="true">✓</span>
                    <span><strong>You're all caught up.</strong><br>No items are waiting for review right now.</span>
                </div>
            </section>

            <section class="rw-admin-section" id="rw-admin-announcements">
                <div class="rw-admin-section-head">
                    <div class="rw-admin-section-title">
                        <span class="rw-admin-section-icon" aria-hidden="true">◉</span>
                        <div><h3>Site announcement</h3><p>Publish a message that visitors can see across Rainway.</p></div>
                    </div>
                    <span class="rw-admin-section-tag">{{ $currentAnnouncement ? 'Announcement active' : 'No active notice' }}</span>
                </div>
                <form action="{{ route('admin.announcement.store') }}" method="POST">
                    @csrf
                    <div class="rw-admin-field">
                        <label for="rw-announcement-message">Announcement message</label>
                        <input id="rw-announcement-message" type="text" name="message" maxlength="240" required value="{{ old('message', $currentAnnouncement) }}" placeholder="Write an update for the Rainway community">
                        <span class="rw-admin-field-hint">Up to 240 characters. A new message replaces the current announcement.</span>
                    </div>
                    <div class="rw-admin-inline-actions">
                        <button class="rw-admin-button primary" type="submit">Publish announcement <span aria-hidden="true">→</span></button>
                    </div>
                </form>
                @if ($currentAnnouncement)
                    <form action="{{ route('admin.announcement.delete') }}" method="POST" style="margin-top:9px" onsubmit="return confirm('Delete the announcement for everyone?')">
                        @csrf
                        <button class="rw-admin-button danger" type="submit">Delete current announcement</button>
                    </form>
                @endif
            </section>

            <section class="rw-admin-section" id="rw-admin-catalog">
                <div class="rw-admin-section-head">
                    <div class="rw-admin-section-title">
                        <span class="rw-admin-section-icon" aria-hidden="true">◇</span>
                        <div><h3>Add catalog item</h3><p>Create a new item listing and set its Robux price.</p></div>
                    </div>
                    <span class="rw-admin-section-tag">Catalog tools</span>
                </div>
                <form action="{{ route('admin.catalog-items.store') }}" method="POST">
                    @csrf
                    <div class="rw-admin-form-grid">
                        <div class="rw-admin-field">
                            <label id="rw-item-name-label" for="rw-item-name">Item name</label>
                            <input id="rw-item-name" type="text" name="name" maxlength="60" value="{{ old('name') }}" placeholder="Example: Crimson Crown">
                            <span id="rw-item-name-hint" class="rw-admin-field-hint">For bundles, RONIX fills in the official Roblox bundle name.</span>
                        </div>
                        <div class="rw-admin-field">
                            <label for="rw-item-type">Item type</label>
                            <select id="rw-item-type" name="type" required>
                                <option value="hat" {{ old('type') === 'hat' ? 'selected' : '' }}>Hat</option>
                                <option value="face" {{ old('type') === 'face' ? 'selected' : '' }}>Face</option>
                                <option value="bundle" {{ old('type') === 'bundle' ? 'selected' : '' }}>Bundle</option>
                                <option value="head" {{ old('type') === 'head' ? 'selected' : '' }}>Heads</option>
                                <option value="torso" {{ old('type') === 'torso' ? 'selected' : '' }}>Torso</option>
                                <option value="right-leg" {{ old('type') === 'right-leg' ? 'selected' : '' }}>Right Leg</option>
                                <option value="left-leg" {{ old('type') === 'left-leg' ? 'selected' : '' }}>Left Leg</option>
                                <option value="right-arm" {{ old('type') === 'right-arm' ? 'selected' : '' }}>Right Arm</option>
                                <option value="left-arm" {{ old('type') === 'left-arm' ? 'selected' : '' }}>Left Arm</option>
                                <option value="shirt" {{ old('type') === 'shirt' ? 'selected' : '' }}>Shirt</option>
                                <option value="t-shirt" {{ old('type') === 't-shirt' ? 'selected' : '' }}>T-shirt</option>
                                <option value="pants" {{ old('type') === 'pants' ? 'selected' : '' }}>Pants</option>
                            </select>
                        </div>
                        <div class="rw-admin-field">
                            <label for="rw-item-price">Robux price</label>
                            <input id="rw-item-price" type="number" name="price" min="0" step="1" required value="{{ old('price') }}" placeholder="250">
                        </div>
                        <div class="rw-admin-field">
                            <label for="rw-item-old-price">Previous price <span class="rw-admin-muted">(optional)</span></label>
                            <input id="rw-item-old-price" type="number" name="old_price" min="0" step="1" value="{{ old('old_price') }}" placeholder="300">
                        </div>
                        <div class="rw-admin-field">
                            <label id="rw-item-asset-label" for="rw-item-asset">Roblox asset ID</label>
                            <input id="rw-item-asset" type="text" name="asset_id" inputmode="numeric" pattern="[0-9]{1,20}" maxlength="20" autocomplete="off" spellcheck="false" required value="{{ old('asset_id') }}" placeholder="Paste Roblox asset ID here">
                            <span id="rw-item-asset-hint" class="rw-admin-field-hint">Paste the official Roblox asset ID here. Large numeric IDs are supported.</span>
                        </div>
                        <div class="rw-admin-field">
                            <label for="rw-item-copies">Limited copies</label>
                            <input id="rw-item-copies" type="number" name="copies" min="1" max="1000000" step="1" value="{{ old('copies', 1) }}" placeholder="100">
                            <span class="rw-admin-field-hint">Only used when Limited is checked.</span>
                        </div>
                        <div class="rw-admin-field full">
                            <label for="rw-item-description">Description <span class="rw-admin-muted">(optional)</span></label>
                            <textarea id="rw-item-description" name="description" maxlength="220" placeholder="Add a short description for this item">{{ old('description') }}</textarea>
                        </div>
                        <div class="rw-admin-field full">
                            <label class="rw-admin-checkbox"><input type="checkbox" name="limited" value="1" {{ old('limited') ? 'checked' : '' }}> Mark this item as limited edition</label>
                        </div>
                    </div>
                    <div class="rw-admin-inline-actions">
                        <span class="rw-admin-field-hint">Check the asset ID before publishing.</span>
                        <button class="rw-admin-button primary" type="submit">Add item to catalog <span aria-hidden="true">→</span></button>
                    </div>
                </form>

                @if ($catalogItems->isNotEmpty())
                    <div class="rw-admin-recent">
                        <div class="rw-admin-recent-title">Recently added Robux items</div>
                        @foreach ($catalogItems as $item)
                            <div class="rw-admin-item">
                                <div>
                                    <strong>{{ $item->name }}</strong>
                                    <small>{{ ucwords(str_replace('-', ' ', $item->type)) }} · {{ $item->category ?? 'Other' }}@if ($item->limited) · Limited ({{ (int) ($item->copies_remaining ?? 0) }} left) @endif</small>
                                    <form action="{{ route('admin.catalog-items.price') }}" method="POST" style="display:flex;gap:6px;margin-top:7px;align-items:center;">
                                        @csrf
                                        <input type="hidden" name="item_id" value="{{ $item->itemid }}">
                                        <input type="number" name="price" min="0" max="2147483647" step="1" value="{{ (int) $item->price }}" aria-label="New Robux price" style="width:100px;">
                                        <button type="submit" class="rw-admin-button soft">Update price</button>
                                    </form>
                                </div>
                                <span class="rw-admin-item-price">R$ {{ number_format((int) $item->price) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="rw-admin-section" id="rw-admin-delete-catalog">
                <div class="rw-admin-section-head">
                    <div class="rw-admin-section-title">
                        <span class="rw-admin-section-icon" aria-hidden="true">⌫</span>
                        <div><h3>Delete catalog items</h3><p>Remove an item listing from the RONIX catalog.</p></div>
                    </div>
                    <span class="rw-admin-section-tag">Catalog management</span>
                </div>
                <form method="GET" action="{{ route('adminpanel') }}#rw-admin-delete-items" class="rw-admin-search" role="search" style="margin-bottom:15px">
                    <input type="search" name="delete_search" value="{{ $deleteSearch }}" placeholder="Search item name or item ID..." aria-label="Search catalog items to delete">
                    <button class="rw-admin-button primary" type="submit">Search</button>
                    @if ($deleteSearch !== '')
                        <a class="rw-admin-button soft" href="{{ route('adminpanel') }}#rw-admin-delete-items">Clear</a>
                    @endif
                </form>
                @forelse ($catalogItemsForDeletion as $item)
                    <div class="rw-admin-item">
                        <div>
                            <strong>{{ $item->name }}</strong>
                            <small>Item #{{ $item->itemid }} · {{ ucfirst($item->type) }} · {{ $item->currency ?? 'Unknown currency' }}</small>
                            <form action="{{ route('admin.catalog-items.delete') }}" method="POST" style="margin-top:7px;" onsubmit="return confirm('Permanently delete {{ addslashes($item->name) }} from the RONIX catalog?')">
                                @csrf
                                <input type="hidden" name="item_id" value="{{ $item->itemid }}">
                                <button type="submit" class="rw-admin-button danger">Delete item</button>
                            </form>
                        </div>
                        <span class="rw-admin-item-price">R$ {{ number_format((int) $item->price) }}</span>
                    </div>
                @empty
                    <div class="rw-admin-empty">
                        <span class="rw-admin-empty-icon" aria-hidden="true">✓</span>
                        <span><strong>No catalog items yet.</strong><br>Items you add will appear here with a Delete item button.</span>
                    </div>
                @endforelse
            </section>

            <section class="rw-admin-section" id="rw-admin-users">
                <div class="rw-admin-users-head">
                    <div class="rw-admin-section-title">
                        <span class="rw-admin-section-icon" aria-hidden="true">♙</span>
                        <div><h3>User management</h3><p>Search accounts, manage badges, adjust Robux, and moderate users.</p></div>
                    </div>
                    <form action="/adminsearch" method="GET" class="rw-admin-search" role="search">
                        <input type="text" name="q" placeholder="Search by username" value="{{ request('q') }}" aria-label="Search by username">
                        <button type="submit" class="rw-admin-button primary">Search</button>
                        <a href="/adminpanel#rw-admin-users" class="rw-admin-button soft">Reset</a>
                    </form>
                </div>

                @if ($users && method_exists($users, 'links') && $users->count())
                    <div class="rw-admin-table-wrap">
                        <table class="rw-admin-table">
                            <thead><tr><th>Account</th><th>Badges</th><th>Robux balance</th><th>Account status</th><th>Actions</th></tr></thead>
                            <tbody>
                            @foreach ($users as $data)
                                <tr>
                                    <td>
                                        <div class="rw-admin-user">
                                            <span class="rw-admin-avatar">{{ mb_substr($data->name, 0, 1) }}</span>
                                            <div><a href="/profile?id={{ $data->id }}">{{ $data->name }}</a><span class="rw-admin-user-id">User #{{ $data->id }}</span></div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($data->ronix_verified)<span class="rw-admin-status good">Verified</span>@endif
                                        @if ($data->ronix_star_creator)<span class="rw-admin-status good">Star Creator</span>@endif
                                        @if (!$data->ronix_verified && !$data->ronix_star_creator)<span class="rw-admin-muted">No badges</span>@endif
                                    </td>
                                    <td><span class="rw-admin-balance">R$ {{ number_format((int) $data->ronix_robux) }}</span></td>
                                    <td>
                                        @if ($data->status == 1)
                                            <span class="rw-admin-status good">Active</span>
                                        @else
                                            <span class="rw-admin-status">Banned</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="rw-admin-actions">
                                            <form action="{{ route('admin.users.badge', ['user' => $data->id]) }}" method="POST">
                                                @csrf<input type="hidden" name="badge" value="verified"><input type="hidden" name="enabled" value="{{ $data->ronix_verified ? 0 : 1 }}">
                                                <button class="rw-admin-button soft" type="submit">{{ $data->ronix_verified ? 'Remove Verified' : 'Give Verified' }}</button>
                                            </form>
                                            <form action="{{ route('admin.users.badge', ['user' => $data->id]) }}" method="POST">
                                                @csrf<input type="hidden" name="badge" value="star_creator"><input type="hidden" name="enabled" value="{{ $data->ronix_star_creator ? 0 : 1 }}">
                                                <button class="rw-admin-button soft" type="submit">{{ $data->ronix_star_creator ? 'Remove Star Creator' : 'Give Star Creator' }}</button>
                                            </form>
                                            <form action="{{ route('admin.users.robux', ['user' => $data->id]) }}" method="POST" style="display:inline-flex;align-items:center;gap:5px;">
                                                @csrf
                                                <input type="number" name="amount" min="1" max="2147483647" step="1" value="{{ old('amount', 100) }}" required aria-label="Robux amount to give {{ $data->name }}" style="width:86px;min-height:30px;padding:5px 7px;font-size:10px;">
                                                <button class="rw-admin-button success" type="submit">Give Robux</button>
                                            </form>
                                            <form action="{{ route('admin.users.robux.set', ['user' => $data->id]) }}" method="POST" style="display:inline-flex;align-items:center;gap:5px;" onsubmit="return confirm('Set the selected user’s total Robux balance to this exact amount?')">
                                                @csrf
                                                <input type="number" name="balance" min="0" max="2147483647" step="1" placeholder="Exact balance" required aria-label="Exact Robux balance for {{ $data->name }}" style="width:100px;min-height:30px;padding:5px 7px;font-size:10px;">
                                                <button class="rw-admin-button soft" type="submit">Set balance</button>
                                            </form>
                                            @if ($data->name != $adminName && $data->id != 1 && $data->id != 2)
                                                <form action="/banuser" method="POST">@csrf<input type="hidden" name="username_ban" value="{{ $data->name }}"><button class="rw-admin-button danger" type="submit">Ban user</button></form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="rw-admin-pagination">{{ $users->links() }}</div>
                @else
                    <div class="rw-admin-empty">
                        <span class="rw-admin-empty-icon" aria-hidden="true">⌕</span>
                        <span><strong>No accounts found.</strong><br>Try another username or reset the search.</span>
                    </div>
                @endif
            </section>

            @if ($isBanListOwner)
                <section class="rw-admin-section" id="rw-admin-ban-list">
                    <div class="rw-admin-section-head">
                        <div class="rw-admin-section-title">
                            <span class="rw-admin-section-icon" aria-hidden="true">⛔</span>
                            <div><h3>Ban List</h3><p>Banned accounts are kept here separately from active User Management.</p></div>
                        </div>
                        <span class="rw-admin-section-tag">{{ number_format($bannedUsers->total()) }} banned</span>
                    </div>
                    <form method="GET" action="{{ route('adminpanel') }}#rw-admin-ban-list" class="rw-admin-search" style="margin-bottom:15px">
                        <input type="search" name="ban_search" value="{{ $banSearch }}" placeholder="Search banned username or user ID..." aria-label="Search the ban list">
                        <button class="rw-admin-button primary" type="submit">Search</button>
                        @if ($banSearch !== '')
                            <a class="rw-admin-button soft" href="{{ route('adminpanel') }}#rw-admin-ban-list">Clear</a>
                        @endif
                    </form>
                    @if ($bannedUsers->count())
                        <div class="rw-admin-table-wrap">
                            <table class="rw-admin-table">
                                <thead><tr><th>Account</th><th>User ID</th><th>Status</th><th>Action</th></tr></thead>
                                <tbody>
                                @foreach ($bannedUsers as $bannedUser)
                                    <tr>
                                        <td>
                                            <div class="rw-admin-user">
                                                <span class="rw-admin-avatar">{{ mb_substr($bannedUser->name, 0, 1) }}</span>
                                                <div><a href="/profile?id={{ $bannedUser->id }}">{{ $bannedUser->name }}</a></div>
                                            </div>
                                        </td>
                                        <td><span class="rw-admin-user-id">User #{{ $bannedUser->id }}</span></td>
                                        <td><span class="rw-admin-status">Banned</span></td>
                                        <td>
                                            @if ($bannedUser->id != Auth::id() && !in_array((int) $bannedUser->id, [1, 2], true))
                                                <form action="/unbanuser" method="POST">@csrf<input type="hidden" name="username_unban" value="{{ $bannedUser->name }}"><button class="rw-admin-button success" type="submit">Unban user</button></form>
                                            @else
                                                <span class="rw-admin-muted">Protected account</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="rw-admin-pagination">{{ $bannedUsers->links() }}</div>
                    @else
                        <div class="rw-admin-empty">
                            <span class="rw-admin-empty-icon" aria-hidden="true">✓</span>
                            <span><strong>No banned accounts.</strong><br>Accounts you ban will appear here.</span>
                        </div>
                    @endif
                </section>
            @endif
        </div>

        <footer class="rw-admin-footer">
            <span><strong>RONIX / RAINWAY</strong> · Administration</span>
            <span>Protected by the private admin key</span>
        </footer>
    </div>

    <script>
        (() => {
            const typeField = document.getElementById('rw-item-type');
            const assetField = document.getElementById('rw-item-asset');
            const nameField = document.getElementById('rw-item-name');
            const nameLabel = document.getElementById('rw-item-name-label');
            const nameHint = document.getElementById('rw-item-name-hint');
            const assetLabel = document.getElementById('rw-item-asset-label');
            const assetHint = document.getElementById('rw-item-asset-hint');
            const priceField = document.getElementById('rw-item-price');
            const oldPriceField = document.getElementById('rw-item-old-price');
            const limitedField = document.querySelector('input[name="limited"]');

            if (typeField && assetField && nameField && priceField) {
                const syncBundleFields = () => {
                    const isBundle = typeField.value === 'bundle';
                    const isHeadless = isBundle && assetField.value.trim() === '201';
                    if (nameLabel) nameLabel.textContent = isBundle ? 'Item name (filled from Roblox)' : 'Item name';
                    if (nameHint) nameHint.textContent = isBundle
                        ? 'RONIX automatically uses the official name and description returned by Roblox.'
                        : 'Enter the name shown in the catalog.';
                    if (assetLabel) assetLabel.textContent = isBundle ? 'Roblox bundle ID' : 'Roblox asset ID';
                    assetField.placeholder = isBundle ? 'Paste Roblox bundle ID here' : 'Paste Roblox asset ID here';
                    if (assetHint) assetHint.textContent = isBundle
                        ? 'Enter the official Roblox bundle ID. Bundle information and thumbnail are fetched from Roblox.'
                        : 'Paste the official Roblox asset ID here. Large numeric IDs are supported.';
                    nameField.required = !isBundle;
                    priceField.readOnly = isHeadless;
                    if (isHeadless) {
                        priceField.value = '0';
                        if (oldPriceField) oldPriceField.value = '';
                        if (limitedField) limitedField.checked = false;
                    }
                };
                typeField.addEventListener('change', syncBundleFields);
                assetField.addEventListener('input', syncBundleFields);
                syncBundleFields();
            }
        })();
    </script>

    <script>
        (() => {
            const storageKey = 'rw-admin-panel-scroll';
            const panel = document.querySelector('.rw-admin-page');
            if (!panel) return;

            // Restore the previous position after an admin action redirects back here.
            const savedPosition = sessionStorage.getItem(storageKey);
            if (savedPosition !== null) {
                sessionStorage.removeItem(storageKey);
                const scrollY = Number(savedPosition);
                if (Number.isFinite(scrollY)) {
                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => window.scrollTo(0, scrollY));
                    });
                }
            }

            // Keep the current position when a panel form submits and the page reloads.
            panel.addEventListener('submit', (event) => {
                const form = event.target;
                if (!(form instanceof HTMLFormElement)) return;
                if (form.action.includes('/adminpanel/lock')) return;
                sessionStorage.setItem(storageKey, String(window.scrollY));
            }, true);
        })();
    </script>
</x-app-layout>
