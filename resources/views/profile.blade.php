@php
    $profileId = (int) request()->query('id', 0);
    $profile = DB::table('users')
        ->where('id', $profileId)
        ->whereNotNull('email_verified_at')
        ->where('status', 1)
        ->first();
@endphp

<x-app-layout>
    @if ($profile)
        @php
            $socialLabels = ['twitter' => 'Twitter', 'discord' => 'Discord', 'telegram' => 'Telegram', 'tiktok' => 'TikTok', 'youtube' => 'YouTube', 'twitch' => 'Twitch', 'roblox' => 'ROBLOX'];
            $socialLinks = [];
            $isRonixVerified = (bool) ($profile->ronix_verified ?? false);
            foreach ($socialLabels as $field => $label) {
                $url = trim((string) ($profile->{$field} ?? ''));
                if ($url !== '' && preg_match('/^https?:\\/\\//i', $url) && filter_var($url, FILTER_VALIDATE_URL)) {
                    $socialLinks[$label] = $url;
                }
            }
        @endphp

        <style>
            .rx-profile-layout{grid-template-columns:180px minmax(0,1fr);max-width:1120px}
            .rx-profile-layout .rx-profile-sidebar{display:block;position:static;width:auto;max-height:none;overflow:visible;box-shadow:none;z-index:auto;align-self:start}
            .rx-profile{max-width:1000px;margin:22px auto 48px;padding:0 14px;color:#242424;font-family:Arial,sans-serif}
            .rx-profile *{box-sizing:border-box}
            .rx-profile-head,.rx-profile-tabs,.rx-panel{background:#fff}
            .rx-profile-head{display:flex;align-items:center;gap:18px;padding:18px 20px;min-height:112px}
            .rx-avatar{width:104px;height:104px;object-fit:cover;background:#e5e5e5;border-radius:50%;border:1px solid #d5d5d5}
            .rx-identity{min-width:0;flex:1}
            .rx-name{font-size:25px;font-weight:700;margin:0 0 5px;overflow-wrap:anywhere}
            .rx-membership{display:block;color:#0879bd;font-size:12px;font-weight:600;margin:0 0 12px}
            .rx-verified{display:inline-flex;align-items:center;justify-content:center;margin-left:7px;width:17px;height:17px;background:#0879bd;color:#fff;font-size:13px;font-weight:700;line-height:1;vertical-align:middle;transform:rotate(15deg)}
            .rx-stats{display:flex;gap:30px;flex-wrap:wrap}
            .rx-stat{text-align:center;min-width:54px}.rx-stat span{display:block;color:#999;font-size:12px}.rx-stat strong{display:block;color:#0879bd;font-size:14px;font-weight:400;margin-top:4px}
            .rx-profile-tabs{display:flex;margin:10px 0 7px;border-bottom:3px solid #0879bd}
            .rx-profile-tabs a{flex:1;text-align:center;padding:12px 8px;color:#333;text-decoration:none;font-size:13px}
            .rx-profile-tabs a:first-child{border-bottom:3px solid #0879bd;margin-bottom:-3px}
            .rx-section{margin-top:9px}.rx-section-title{font-size:14px;font-weight:700;margin:0 0 7px}
            .rx-panel{padding:16px;border:1px solid #e3e3e3;min-height:48px}
            .rx-about{min-height:58px;white-space:pre-wrap;overflow-wrap:anywhere}
            .rx-report{display:block;text-align:right;font-size:10px;color:#0879bd;margin-top:8px;text-decoration:none}
            .rx-wearing{display:grid;grid-template-columns:1fr 1fr;min-height:205px;overflow:hidden}
            .rx-wearing-preview{display:flex;align-items:center;justify-content:center;background:#fff;min-height:205px}
            .rx-wearing-preview img{width:100%;height:205px;object-fit:contain}
            .rx-wearing-side{background:#287ca9;min-height:205px;display:flex;align-items:center;justify-content:center}
            .rx-blue-link{color:#0879bd;text-decoration:none;font-size:12px}
            .rx-section-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:7px}
            .rx-empty-strip{height:22px;background:#fff;border:1px solid #e3e3e3}
            .rx-group-empty{min-height:52px;background:#fff;border:1px solid #e3e3e3}
            .rx-favorites-empty{height:36px;background:#fff;border:1px solid #e3e3e3}
            .rx-badges{display:flex;gap:8px;flex-wrap:wrap}
            .rx-badge{background:#eaf5fc;color:#0879bd;border:1px solid #b8dcef;padding:6px 10px;font-size:12px}
            .rx-statistics{display:grid;grid-template-columns:repeat(3,1fr);text-align:center;padding:13px 8px}
            .rx-statistics span{display:block;color:#999;font-size:11px}.rx-statistics strong{display:block;font-size:13px;font-weight:400;margin-top:7px}
            .rx-social{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px}
            .rx-social a{background:#0879bd;color:#fff;padding:7px 11px;text-decoration:none;font-size:12px}
            @media(max-width:760px){.rx-profile-layout{grid-template-columns:150px minmax(0,1fr);gap:8px}}
            @media(max-width:520px){.rx-profile-layout{grid-template-columns:1fr}.rx-profile-layout .rx-profile-sidebar{display:block;position:static;width:100%}}
            @media(max-width:620px){.rx-profile-head{align-items:flex-start;padding:14px}.rx-avatar{width:76px;height:76px}.rx-stats{gap:13px}.rx-wearing{grid-template-columns:1fr}.rx-wearing-side{min-height:72px}.rx-statistics{grid-template-columns:1fr 1fr;gap:18px}}
        </style>


        <div class="site-wrap rx-profile-layout">
            <aside class="sidebar menu-open rx-profile-sidebar" id="side-menu">
                <div class="side-user">
                    <div class="avatar bacon-avatar"><img class="avatar-svg roblox-bacon-image" src="{{ route('avatar.thumbnail', ['id' => $profile->id]) }}" alt="{{ $profile->name }} avatar"></div>
                    <div><b>{{ $profile->name }}</b><small><span class="online-dot"></span>Online</small></div>
                </div>
                <nav class="side-nav" aria-label="Main navigation">
                    <a href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg><span>Home</span></a>
                    <a class="active" href="{{ route('profile', ['id' => Auth::id()]) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="7" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2z"/></svg><span>Profile</span></a>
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
            <div class="content">
        <main class="rx-profile">
            <section class="rx-profile-head">
                <img class="rx-avatar" src="{{ route('avatar.thumbnail', ['id' => $profile->id]) }}" alt="{{ $profile->name }} avatar">
                <div class="rx-identity">
                    <h1 class="rx-name">{{ $profile->name }}@if ($isRonixVerified)<span class="rx-verified" title="Verified" aria-label="Verified">✓</span>@endif</h1>
                    <div class="rx-stats">
                        <div class="rx-stat"><span>Friends</span><strong>0</strong></div>
                        <div class="rx-stat"><span>Followers</span><strong>0</strong></div>
                        <div class="rx-stat"><span>Following</span><strong>0</strong></div>
                        <div class="rx-stat"><span>RAP</span><strong>0</strong></div>
                    </div>
                    @if (!empty($socialLinks))
                        <div class="rx-social">
                            @foreach ($socialLinks as $label => $url)
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $label }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            <nav class="rx-profile-tabs" aria-label="Profile sections">
                <a href="#rx-about">About</a>
            </nav>

            <section class="rx-section" id="rx-about">
                <h2 class="rx-section-title">About</h2>
                <div class="rx-panel rx-about">{{ $profile->blurb }}</div>
                <a class="rx-report" href="mailto:support@ronix.local?subject=Report%20Profile">Report Abuse</a>
            </section>

            <section class="rx-section">
                <h2 class="rx-section-title">Currently Wearing</h2>
                <div class="rx-wearing">
                    <a class="rx-wearing-preview" href="{{ route('avatar3d.user', ['id' => $profileId]) }}" aria-label="Open 3D avatar preview">
                        <img src="{{ route('avatar.thumbnail', ['id' => $profile->id]) }}" alt="{{ $profile->name }} currently wearing">
                    </a>
                    <a class="rx-wearing-side" href="{{ route('avatar3d.user', ['id' => $profileId]) }}" style="color:#fff;text-decoration:none;font-size:13px">View 3D Avatar</a>
                </div>
            </section>

            <section class="rx-section">
                <div class="rx-section-row"><h2 class="rx-section-title" style="margin:0">Friends (0)</h2></div>
                <div class="rx-empty-strip"></div>
            </section>

            <section class="rx-section">
                <h2 class="rx-section-title">Groups</h2>
                <div class="rx-group-empty"></div>
            </section>

            <section class="rx-section">
                <div class="rx-section-row"><h2 class="rx-section-title" style="margin:0">Favorite Games</h2></div>
                <div class="rx-favorites-empty"></div>
            </section>

            <section class="rx-section">
                <div class="rx-section-row"><h2 class="rx-section-title" style="margin:0">Badges</h2></div>
                <div class="rx-panel rx-badges"></div>
            </section>

            <section class="rx-section">
                <h2 class="rx-section-title">Statistics</h2>
                <div class="rx-panel rx-statistics">
                    <div><span>Join Date</span><strong>{{ $profile->created_at ? \Illuminate\Support\Carbon::parse($profile->created_at)->format('m/d/Y') : '—' }}</strong></div>
                    <div><span>Place Visits</span><strong>0</strong></div>
                    <div><span>Forum Posts</span><strong>0</strong></div>
                </div>
            </section>

       </main>
            </div>
        </div>
    @else
        <div style="max-width:1000px;margin:30px auto;padding:20px;background:#fff">Player not found.</div>
    @endif
</x-app-layout>
