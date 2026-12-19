<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name'); }} - Profile</title>
    </head>
</html>

<x-app-layout> 
    <?php
        if(isset($_GET['id']))
            $profileid = $_GET['id'];
        else
            $profileid = 0;
        $user = DB::table('users')->where('id', $profileid)->whereNotNull('email_verified_at')->value('avatar');
        $status = DB::table('users')->where('id', $profileid)->whereNotNull('email_verified_at')->value('status');
        $name = DB::table('users')->where('id', $profileid)->whereNotNull('email_verified_at')->value('name');
        $description = DB::table('users')->where('id', $profileid)->whereNotNull('email_verified_at')->value('blurb');
        $profileVerified = DB::table('users')->where('id', $profileid)->value('ronix_verified');
        $profileStarCreator = DB::table('users')->where('id', $profileid)->value('ronix_star_creator');
        $socialLinks = DB::table('users')->where('id', $profileid)->first(['twitter','discord','telegram','tiktok','youtube','twitch','github','roblox']);
    ?>
    @if (!empty($user) && $status == 1)
    <div class="col d-flex justify-content-center" style="padding:10px;">
        <div class="card" style="width:420px;">
            <div class="card-body">
                <div class="card-block text-center">
                    <p class="card-title font-weight-bold" style="font-size: 26px;">{{ $name }}
                    @if ($profileVerified || $profileStarCreator)
                        <span style="display:inline-flex;align-items:center;gap:3px;vertical-align:baseline;position:relative;top:3px">
                            @if ($profileVerified)
                                <svg viewBox="0 0 32 32" role="img" aria-label="Verified" title="Verified" style="width:17px;height:17px"><rect width="32" height="32" rx="2" fill="#fff"/><path d="M7 0 32 6 25 32 0 26Z" fill="#0866f5"/><path d="m9 15 5.7 5.7L25 9.5" fill="none" stroke="#fff" stroke-width="4.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @endif
                            @if ($profileStarCreator)
                                <svg viewBox="0 0 42 40" role="img" aria-label="Star Creator" title="Star Creator" style="width:18px;height:17px"><path d="M3 7h15c-4 4-7 10-10 16-2.5 5-3.5 9.5-3.5 14 5-7 11-13 18-17l2-2c2.5 3 3.5 6.5 3.5 10l4-6c6-2 9-7 9-13C41 3 36-2 30-2 23-2 18 2 17 7Z" fill="#fff"/><circle cx="30" cy="9" r="10.3" fill="#fff"/><path d="m30 1.3 2.3 5.2 5.7.4-4.4 3.7 1.4 5.5-5-3-4.9 3 1.3-5.5-4.3-3.7 5.6-.4Z" fill="#1b1b1f"/></svg>
                            @endif
                        </span>
                    @endif
                </p>
                    <img width=420 height=420 src="{{ $user }}">
                    <p style="font-size: 20;">{{ $description }}</p>
                    @php
                        $socialLabels = ['twitter' => 'Twitter', 'discord' => 'Discord', 'telegram' => 'Telegram', 'tiktok' => 'TikTok', 'youtube' => 'YouTube', 'twitch' => 'Twitch', 'github' => 'GitHub', 'roblox' => 'ROBLOX'];
                    @endphp
                    @if ($socialLinks)
                        <div style="margin-top:16px;text-align:left;">
                            <h3 style="font-size:20px;font-weight:700;margin-bottom:8px;">Social Links</h3>
                            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                                @foreach ($socialLabels as $field => $label)
                                    @php $socialUrl = trim((string) ($socialLinks->{$field} ?? '')); @endphp
                                    @if ($socialUrl !== '' && preg_match('/^https?:\/\//i', $socialUrl) && filter_var($socialUrl, FILTER_VALIDATE_URL))
                                        <a href="{{ $socialUrl }}" target="_blank" rel="noopener noreferrer" style="display:inline-block;padding:7px 12px;background:#087eae;color:#fff;border-radius:3px;text-decoration:none;">{{ $label }}</a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="card-block text-center" style="position:relative; left:3px;">
                    <p class="card-title font-weight-bold" style="font-size: 26px;">Places</p>
                    <p class="card-title font-weight-bold" style="font-size: 26px;">Coming soon..</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col d-flex justify-content-center" style="padding:10px;">
    <div class="card">
            <div class="card-body">
                <div class="card-block text-center">
                    <p class="card-title font-weight-bold" style="font-size: 26px;">Inventory</p>
                    <?php
                        $items = DB::table('owneditems')->where('user', $profileid)->paginate(3);
                        $itemscheck = DB::table('owneditems')->where('user', $profileid)->value("itemname");
                        $items->setPath('/profile?id='.$profileid);
                    ?>

                    @if (!empty($itemscheck))
                        <div class="container">
                        <div class="mt-3">
                            @foreach($items as $data)
                            <div class="container-fluid col d-flex justify-content">
                                <div class="row">
                                    <div class="card" style="width: 15rem; height: auto;">
                                    <?php 
                                        $itemid = $data->itemid;
                                        $thumbnail = DB::table('shop')->where('itemid', $itemid)->value('thumbnail'); 
                                    ?>

                                    
                                    <div class="card-body">
                                        <a href="/item?id={{ $data->itemid }}"> <img class="card-img-top" src="{{ $thumbnail }}"> </a>
                                        <div class="card-text">
                                            <a href="/item?id={{ $data->itemid }}"> <h5 class="card-title font-weight-bold">{{ $data->itemname }}</h5> </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            </div>
                        </div>
                        </div>
                        {{-- Pagination --}}
                            <div class="d-flex justify-content-center">
                                {!! $items->onEachSide(2)->links() !!}
                            </div>
                        @else
                            <div class="py-12">
                                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                        <div class="p-6 bg-white border-b border-gray-200">
                                            Items not found.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    Player not found.
                </div>
            </div>
        </div>
    </div>
    @endif
</x-app-layout>
