@php
    $adminName = Auth::user()->name;
    $users = DB::table('users')->orderBy('id')->paginate(10);
    if (session('adminsearched') === 'true') {
        $users = session('admindata');
        session(['adminsearched' => 'false']);
    }
    $currentAnnouncement = DB::table('site_announcements')->orderByDesc('id')->value('message');
    $catalogItems = DB::table('shop')->where('currency', 'robux')->orderByDesc('itemid')->limit(6)->get();
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Panel</h2>
    </x-slot>

    <div class="rw-admin-page">
        <style>
            .rw-admin-page{max-width:1120px;margin:24px auto;padding:0 18px 40px;color:#333}
            .rw-admin-page *{box-sizing:border-box}
            .rw-admin-intro{background:#fff;border:1px solid #ddd;border-radius:8px;padding:18px 20px;margin-bottom:18px}
            .rw-admin-intro h1{font-size:24px;font-weight:700;margin:0 0 5px;color:#222}
            .rw-admin-intro p{margin:0;color:#666}
            .rw-admin-section{background:#fff;border:1px solid #ddd;border-radius:8px;padding:18px 20px;margin:0 0 16px;box-shadow:0 1px 2px #00000008}
            .rw-admin-section h3{font-size:18px;font-weight:700;margin:0 0 12px;color:#333}
            .rw-admin-muted{font-size:13px;color:#777}
            .rw-admin-row{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
            .rw-admin-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
            .rw-admin-page input[type=text],.rw-admin-page input[type=number],.rw-admin-page textarea,.rw-admin-page select{width:100%;min-height:40px;border:1px solid #cfd4da;border-radius:5px;padding:8px 10px;background:#fff;color:#222;font-size:14px}
            .rw-admin-page textarea{min-height:78px;resize:vertical}
            .rw-admin-button{display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:7px 12px;border:1px solid #0874ae;border-radius:5px;background:#087bb6;color:#fff;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;white-space:nowrap}
            .rw-admin-button:hover{background:#06689c;color:#fff}
            .rw-admin-button.green{background:#208b48;border-color:#19763d}
            .rw-admin-button.red{background:#c83b3b;border-color:#ae2929}
            .rw-admin-button.gray{background:#f4f5f6;border-color:#c8cdd2;color:#333}
            .rw-admin-checkbox{display:flex;align-items:center;gap:8px;font-size:14px;padding:6px 0}
            .rw-admin-alert{padding:10px 12px;border-radius:5px;background:#eaf6ed;color:#176b32;margin-bottom:14px}
            .rw-admin-error{padding:9px 12px;border-radius:5px;background:#fff0f0;color:#a32727;margin:7px 0;font-size:13px}
            .rw-admin-table-wrap{overflow-x:auto}
            .rw-admin-table{width:100%;border-collapse:collapse;font-size:13px}
            .rw-admin-table th,.rw-admin-table td{padding:11px 9px;border-bottom:1px solid #e5e5e5;text-align:left;vertical-align:middle}
            .rw-admin-table th{background:#f4f6f8;color:#555;font-weight:700}
            .rw-admin-actions{display:flex;gap:6px;align-items:center;flex-wrap:wrap}
            .rw-admin-actions form{display:inline-flex;margin:0}
            .rw-admin-status{display:inline-block;padding:3px 7px;border-radius:12px;background:#eef2f5;color:#555;font-size:11px;margin:2px 3px 2px 0}
            .rw-admin-status.good{background:#e5f5e9;color:#18783b}
            .rw-admin-item{padding:9px 0;border-bottom:1px solid #eee;font-size:13px}
            .rw-admin-item:last-child{border-bottom:0}
            .rw-admin-help{margin-top:6px;font-size:12px;color:#777}
            @media(max-width:650px){.rw-admin-form-grid{grid-template-columns:1fr}.rw-admin-page{padding:0 10px 30px}.rw-admin-section{padding:14px}.rw-admin-table{min-width:760px}}
        </style>

        @if (session('admin_notice'))
            <div class="rw-admin-alert" role="status">{{ session('admin_notice') }}</div>
        @endif
        @if ($errors->any())
            <div class="rw-admin-error" role="alert">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <div class="rw-admin-intro">
            <h1>Rainway Admin</h1>
            <p>Signed in as {{ $adminName }}. These controls update the live Rainway database.</p>
        </div>

        <section class="rw-admin-section">
            <h3>Pending review</h3>
            <div class="rw-admin-muted">Nothing waiting for review.</div>
        </section>

        <section class="rw-admin-section">
            <h3>Announcement</h3>
            <form action="{{ route('admin.announcement.store') }}" method="POST">
                @csrf
                <div class="rw-admin-row">
                    <input type="text" name="message" maxlength="240" required value="{{ old('message', $currentAnnouncement) }}" placeholder="Announcement for everyone" style="flex:1 1 320px">
                    <button class="rw-admin-button green" type="submit">Post announcement</button>
                </div>
            </form>
            <form action="{{ route('admin.announcement.delete') }}" method="POST" style="margin-top:9px" onsubmit="return confirm('Delete the announcement for everyone?')">
                @csrf
                <button class="rw-admin-button red" type="submit">Delete Announcement</button>
            </form>
            <p class="rw-admin-help">A new post replaces the previous announcement. The banner appears on the site for visitors.</p>
        </section>

        <section class="rw-admin-section">
            <h3>Add catalog item</h3>
            <form action="{{ route('admin.catalog-items.store') }}" method="POST">
                @csrf
                <div class="rw-admin-form-grid">
                    <input type="text" name="name" maxlength="60" required value="{{ old('name') }}" placeholder="Item name">
                    <select name="type" required>
                        <option value="hat">Hat</option><option value="face">Face</option><option value="shirt">Shirt</option><option value="t-shirt">T-shirt</option><option value="pants">Pants</option>
                    </select>
                    <select name="category" required>
                        <option value="wizard">wizard</option><option value="classic">classic</option><option value="adventure">adventure</option><option value="funny">funny</option><option value="other">other</option>
                    </select>
                    <input type="number" name="price" min="0" step="1" required value="{{ old('price') }}" placeholder="Price in Robux">
                    <input type="number" name="old_price" min="0" step="1" value="{{ old('old_price') }}" placeholder="Old price (optional)">
                    <input type="number" name="asset_id" min="1" step="1" required value="{{ old('asset_id') }}" placeholder="Roblox asset ID (required)">
                    <input type="text" name="description" maxlength="220" value="{{ old('description') }}" placeholder="Description">
                    <label class="rw-admin-checkbox"><input type="checkbox" name="limited" value="1" {{ old('limited') ? 'checked' : '' }}> Limited edition</label>
                </div>
                <p class="rw-admin-help">Rainway needs the Roblox asset ID to load the item's thumbnail and add it to the existing catalog.</p>
                <button class="rw-admin-button green" type="submit" style="margin-top:12px">Add item</button>
            </form>
            @if ($catalogItems->isNotEmpty())
                <div style="margin-top:16px"><strong>Recently added Robux items</strong>
                    @foreach ($catalogItems as $item)
                        <div class="rw-admin-item"><strong>{{ $item->name }}</strong> · {{ ucfirst($item->type) }} · {{ $item->category ?? 'other' }} · R$ {{ number_format((int) $item->price) }}@if ($item->limited) · Limited @endif</div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="rw-admin-section">
            <h3>Users</h3>
            <form action="/adminsearch" method="GET" class="rw-admin-row" role="search" style="margin-bottom:12px">
                <input type="text" name="q" placeholder="Search username" value="{{ request('q') }}" style="flex:1 1 250px">
                <button type="submit" class="rw-admin-button">Search users</button>
                <a href="/adminpanel" class="rw-admin-button gray">Show all</a>
            </form>

            @if ($users && method_exists($users, 'links') && $users->count())
                <div class="rw-admin-table-wrap">
                    <table class="rw-admin-table">
                        <thead><tr><th>ID</th><th>User</th><th>Badges</th><th>Robux</th><th>Actions</th></tr></thead>
                        <tbody>
                        @foreach ($users as $data)
                            <tr>
                                <td>{{ $data->id }}</td>
                                <td><a href="/profile?id={{ $data->id }}" style="color:#0788c8;font-weight:700">{{ $data->name }}</a></td>
                                <td>
                                    @if ($data->ronix_verified)<span class="rw-admin-status good">Verified</span>@endif
                                    @if ($data->ronix_star_creator)<span class="rw-admin-status good">Star Creator</span>@endif
                                    @if (!$data->ronix_verified && !$data->ronix_star_creator)<span class="rw-admin-muted">None</span>@endif
                                </td>
                                <td>{{ number_format((int) $data->ronix_robux) }}</td>
                                <td>
                                    <div class="rw-admin-actions">
                                        <form action="{{ route('admin.users.badge', ['user' => $data->id]) }}" method="POST">
                                            @csrf<input type="hidden" name="badge" value="verified"><input type="hidden" name="enabled" value="{{ $data->ronix_verified ? 0 : 1 }}">
                                            <button class="rw-admin-button gray" type="submit">{{ $data->ronix_verified ? 'Delete Verified Checkmark' : 'Give Verified Checkmark' }}</button>
                                        </form>
                                        <form action="{{ route('admin.users.badge', ['user' => $data->id]) }}" method="POST">
                                            @csrf<input type="hidden" name="badge" value="star_creator"><input type="hidden" name="enabled" value="{{ $data->ronix_star_creator ? 0 : 1 }}">
                                            <button class="rw-admin-button gray" type="submit">{{ $data->ronix_star_creator ? 'Delete Star Creator' : 'Give Star Creator' }}</button>
                                        </form>
                                        <form action="{{ route('admin.users.robux', ['user' => $data->id]) }}" method="POST">
                                            @csrf<button class="rw-admin-button green" type="submit">+100 Robux</button>
                                        </form>

                                        @if ($data->status == 1 && $data->name != $adminName && $data->id != 1 && $data->id != 2)
                                            <form action="/banuser" method="POST">@csrf<input type="hidden" name="username_ban" value="{{ $data->name }}"><button class="rw-admin-button red" type="submit">Ban user</button></form>
                                            @if ($data->admin == 0)
                                                <form action="/adminpromote" method="POST">@csrf<input type="hidden" name="username_promote" value="{{ $data->name }}"><button class="rw-admin-button" type="submit">Promote to admin</button></form>
                                            @else
                                                <form action="/admindemote" method="POST">@csrf<input type="hidden" name="username_demote" value="{{ $data->name }}"><button class="rw-admin-button gray" type="submit">Demote from admin</button></form>
                                            @endif
                                        @elseif ($data->name != $adminName && $data->id != 1 && $data->id != 2)
                                            <form action="/unbanuser" method="POST">@csrf<input type="hidden" name="username_unban" value="{{ $data->name }}"><button class="rw-admin-button green" type="submit">Unban user</button></form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="margin-top:14px">{{ $users->links() }}</div>
            @else
                <p class="rw-admin-muted">No users found. Try another username.</p>
            @endif
        </section>
    </div>
</x-app-layout>
