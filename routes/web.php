<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

if (!function_exists('rainwayInput')) {
function rainwayInput($data)
{
    if (!is_scalar($data)) {
        return '';
    }

    return trim((string) $data);
}
}

if (!function_exists('ronixRobloxThumbnailUrl')) {
function ronixRobloxThumbnailUrl($assetId)
{
    $assetId = (string) $assetId;
    if (!ctype_digit($assetId) || (int) $assetId < 1) {
        return null;
    }

    try {
        for ($attempt = 0; $attempt < 3; $attempt++) {
            $response = Http::timeout(12)->get('https://thumbnails.roblox.com/v1/assets', [
                'assetIds' => $assetId,
                'returnPolicy' => 'PlaceHolder',
                'size' => '150x150',
                'format' => 'Png',
                'isCircular' => 'false',
            ]);

            $url = $response->successful() ? data_get($response->json(), 'data.0.imageUrl') : null;
            if (is_string($url) && filter_var($url, FILTER_VALIDATE_URL)) {
                return $url;
            }

            if ($attempt < 2) {
                usleep(500000);
            }
        }
    } catch (Throwable $exception) {
        report($exception);
    }

    return null;
}

}

/**
 * Check whether this browser session has unlocked the RONIX Admin Panel.
 * The hash is tied to the currently configured server-side key, so rotating
 * RONIX_ADMIN_KEY invalidates existing unlock sessions.
 */
if (!function_exists('ronixAdminKeyIsValid')) {
function ronixAdminKeyIsValid()
{
    $expectedKey = (string) config('services.ronix_admin_key', '');
    $sessionHash = (string) session('ronix_admin_key_hash', '');

    return $expectedKey !== ''
        && $sessionHash !== ''
        && hash_equals(hash('sha256', $expectedKey), $sessionHash);
}

}

if (!function_exists('ronixRequireAdminKey')) {
function ronixRequireAdminKey()
{
    abort_unless(ronixAdminKeyIsValid(), 403, 'RONIX Admin key required.');
}

}

/**
 * Restrict owner-only moderation tools to accounts explicitly marked as owners.
 */
if (!function_exists('ronixRequireOwner')) {
    function ronixRequireOwner()
    {
        $user = Auth::user();
        abort_unless($user && (bool) ($user->is_owner ?? false), 403, 'RONIX owner access required.');
    }
}

if (!function_exists('ronixPurgeOrphanedInventory')) {
    function ronixPurgeOrphanedInventory($userId)
    {
        // Remove inventory rows that no longer point to any live catalog item.
        // Match by both the RONIX item ID and Roblox asset ID to handle legacy rows.
        return DB::table('owneditems')
            ->where('user', $userId)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('shop')
                    ->where(function ($match) {
                        $match->whereColumn('shop.itemid', 'owneditems.itemid')
                            ->orWhereColumn('shop.robloxid', 'owneditems.robloxid');
                    });
            })
            ->delete();
    }
}

Route::any('/', function () {
    return view('welcome');
});


Route::get('/redeem', function () {
    return view('redeem');
})->middleware(['auth', 'verified'])->name('redeem');

Route::post('/redeem', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate(['code' => ['required', 'string', 'max:64'], 'agreement' => ['accepted']]);
    $codeText = strtoupper(trim($validated['code']));
    $userId = Auth::id();

    $reward = DB::transaction(function () use ($codeText, $userId) {
        $code = DB::table('ronix_redeem_codes')->where('code', $codeText)->lockForUpdate()->first();
        if (!$code || !$code->is_active) {
            throw \Illuminate\Validation\ValidationException::withMessages(['code' => 'That code is invalid or inactive.']);
        }
        if ($code->expires_at && now()->greaterThan(\Illuminate\Support\Carbon::parse($code->expires_at))) {
            throw \Illuminate\Validation\ValidationException::withMessages(['code' => 'That code has expired.']);
        }
        if ($code->max_uses !== null && (int) $code->uses >= (int) $code->max_uses) {
            throw \Illuminate\Validation\ValidationException::withMessages(['code' => 'That code has reached its redemption limit.']);
        }
        if (DB::table('ronix_redeem_code_uses')->where('code_id', $code->id)->where('user_id', $userId)->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages(['code' => 'You have already redeemed that code.']);
        }
        DB::table('ronix_redeem_code_uses')->insert(['code_id' => $code->id, 'user_id' => $userId, 'created_at' => now()]);
        DB::table('ronix_redeem_codes')->where('id', $code->id)->increment('uses');
        DB::table('users')->where('id', $userId)->increment('ronix_robux', (int) $code->reward_amount);
        return (int) $code->reward_amount;
    });

    return redirect()->route('redeem')->with('redeem_success', 'Code redeemed! ' . number_format($reward) . ' Robux added to your balance.');
})->middleware(['auth', 'verified', 'throttle:10,1'])->name('redeem.submit');

Route::post('/admin/redeem-codes', function (\Illuminate\Http\Request $request) {
    ronixRequireAdminKey();
    $values = $request->validate([
        'code' => ['required', 'string', 'min:3', 'max:64', 'regex:/^[A-Za-z0-9_-]+$/', 'unique:ronix_redeem_codes,code'],
        'reward_amount' => ['required', 'integer', 'min:1', 'max:100000000'],
        'max_uses' => ['nullable', 'integer', 'min:1', 'max:1000000'],
        'expires_at' => ['nullable', 'date', 'after:now'],
    ]);
    DB::table('ronix_redeem_codes')->insert([
        'code' => strtoupper(trim($values['code'])),
        'reward_amount' => (int) $values['reward_amount'],
        'max_uses' => $values['max_uses'] ?? null,
        'uses' => 0,
        'expires_at' => $values['expires_at'] ?? null,
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    return redirect()->route('adminpanel')->with('admin_notice', 'Redeem code created.');
})->middleware(['auth', 'verified'])->name('admin.redeem-codes.store');


Route::any('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/roblox-thumbnail/{assetId}', function ($assetId) {
    abort_unless(ctype_digit((string) $assetId) && (int) $assetId > 0, 404);

    $imageResponse = null;

    try {
        $lookup = Http::timeout(12)->get('https://thumbnails.roblox.com/v1/assets', [
            'assetIds' => (string) $assetId,
            'returnPolicy' => 'PlaceHolder',
            'size' => '150x150',
            'format' => 'Png',
            'isCircular' => 'false'
        ]);

        $imageUrl = $lookup->successful()
            ? data_get($lookup->json(), 'data.0.imageUrl')
            : null;

        if (is_string($imageUrl) && filter_var($imageUrl, FILTER_VALIDATE_URL)) {
            $imageResponse = Http::timeout(15)->get($imageUrl);
        }
    } catch (Throwable $exception) {
        report($exception);
    }

    if (!$imageResponse || !$imageResponse->successful()
        || !str_starts_with(strtolower($imageResponse->header('Content-Type', '')), 'image/')
    ) {
        try {
            $imageResponse = Http::timeout(15)->get(
                'https://www.roblox.com/asset-thumbnail/image',
                [
                    'assetId' => (string) $assetId,
                    'width' => '150',
                    'height' => '150',
                    'format' => 'png'
                ]
            );
        } catch (Throwable $exception) {
            report($exception);
            abort(502, 'Roblox thumbnail is temporarily unavailable.');
        }
    }

    abort_unless(
        $imageResponse->successful()
        && str_starts_with(strtolower($imageResponse->header('Content-Type', '')), 'image/'),
        502,
        'Roblox did not return an image for this asset.'
    );

    return response($imageResponse->body(), 200)
        ->header('Content-Type', $imageResponse->header('Content-Type', 'image/png'))
        ->header('Cache-Control', 'public, max-age=3600');
})->middleware(['auth', 'verified'])->name('roblox.thumbnail');

Route::any('/shop', function () {
    return view('shop');
})->middleware(['auth', 'verified'])->name('shop');

Route::get('/settings', function () {
    return redirect()->route('settings.section', ['section' => 'account']);
})->middleware(['auth', 'verified'])->name('settings');

Route::get('/settings/{section}', function ($section) {
    abort_unless(in_array($section, ['account', 'security', 'social', 'privacy', 'billing'], true), 404);
    return view('settings', ['section' => $section]);
})->middleware(['auth', 'verified'])->name('settings.section');

Route::post('/settings/account', function (\Illuminate\Http\Request $request) {
    $email = strtolower(trim((string) $request->input('email', '')));

    $request->merge([
        'name' => trim((string) $request->input('name', '')),
        'email' => $email !== '' ? $email : null,
        'blurb' => trim((string) $request->input('blurb', '')),
    ]);

    $validated = $request->validate([
        'name' => [
            'required',
            'string',
            'min:3',
            'max:20',
            'alpha_num',
            function ($attribute, $value, $fail) {
                $lower = strtolower((string) $value);
                $reserved = ['admin', 'administrator', 'rainway', 'moderator', 'mod', 'system', 'support', 'staff', 'roblox'];
                $duplicate = DB::table('users')
                    ->whereRaw('LOWER(name) = ?', [$lower])
                    ->where('id', '<>', Auth::id())
                    ->exists();

                if ($duplicate) {
                    $fail('This name is already in use.');
                }

                if (in_array($lower, $reserved, true)) {
                    $fail('That username is reserved.');
                }
            },
        ],
        'email' => [
            'nullable',
            'string',
            'email',
            'max:255',
            function ($attribute, $value, $fail) {
                if ($value === null || $value === '') {
                    return;
                }

                $duplicate = DB::table('users')
                    ->whereRaw('LOWER(email) = ?', [strtolower((string) $value)])
                    ->where('id', '<>', Auth::id())
                    ->exists();

                if ($duplicate) {
                    $fail('That email address is already in use.');
                }
            },
        ],
        'blurb' => ['nullable', 'string', 'max:765'],
    ]);

    DB::table('users')->where('id', Auth::id())->update([
        'name' => $validated['name'],
        'email' => ($validated['email'] ?? '') !== '' ? $validated['email'] : null,
        'blurb' => $validated['blurb'] ?? '',
    ]);

    return redirect()->route('settings.section', ['section' => 'account'])
        ->with('settings_notice', 'Your account information has been saved.');
})->middleware(['auth', 'verified'])->name('settings.account.save');

Route::post('/settings/social', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'twitter' => ['nullable', 'string', 'max:255', 'regex:/^https?:\/\//i', 'url'],
        'discord' => ['nullable', 'string', 'max:255', 'regex:/^https?:\/\//i', 'url'],
        'telegram' => ['nullable', 'string', 'max:255', 'regex:/^https?:\/\//i', 'url'],
        'tiktok' => ['nullable', 'string', 'max:255', 'regex:/^https?:\/\//i', 'url'],
        'youtube' => ['nullable', 'string', 'max:255', 'regex:/^https?:\/\//i', 'url'],
        'twitch' => ['nullable', 'string', 'max:255', 'regex:/^https?:\/\//i', 'url'],
        'roblox' => ['nullable', 'string', 'max:255', 'regex:/^https?:\/\//i', 'url'],
    ]);

    DB::table('users')->where('id', Auth::id())->update($validated);

    return redirect()->route('settings.section', ['section' => 'social'])->with('settings_notice', 'Social links saved.');
})->middleware(['auth', 'verified'])->name('settings.social.save');

Route::post('/settings/password', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'current_password' => ['required', 'current_password'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    DB::table('users')->where('id', Auth::id())->update([
        'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
    ]);

    return redirect()->route('settings')->with('settings_notice', 'Your password has been updated.');
})->middleware(['auth', 'verified', 'throttle:5,1'])->name('settings.password');


Route::get('/avatar-thumbnail/{id}', function ($id) {
    $user = DB::table('users')->where('id', (int) $id)->first();
    abort_unless($user, 404);

    $palette = [
        364=>'#5A4C42',217=>'#7C5C46',359=>'#AF9483',18=>'#CC8E69',125=>'#EAB892',
        361=>'#564236',192=>'#694028',351=>'#BC9B5D',352=>'#C7AC78',5=>'#D7C59A',
        153=>'#957977',1007=>'#A34B4B',101=>'#DA867A',1025=>'#FFC9C9',330=>'#FF98DC',
        135=>'#74869D',305=>'#527CAE',11=>'#80BBDC',1026=>'#B1A7FF',321=>'#A75E9B',
        107=>'#008F9C',310=>'#5B9A4C',317=>'#7C9C6B',29=>'#A1C48C',105=>'#E29B40',
        24=>'#F5CD30',334=>'#F8D96D',199=>'#635F62',1002=>'#CDCDCD',1001=>'#F8F8F8',
        26=>'#1B2A35',1016=>'#FF66CC',1004=>'#FF0000',21=>'#C4281C',1015=>'#AA00AA',
        1010=>'#0000FF',1012=>'#2154B9',226=>'#FDEA8D',37=>'#4B974B'
    ];
    $color = function ($field) use ($user, $palette) {
        $id = (int) ($user->{$field} ?? 0);
        return $palette[$id] ?? '#CDCDCD';
    };

    $head = $color('Head');
    $torso = $color('Torso');
    $leftArm = $color('LeftArm');
    $rightArm = $color('RightArm');
    $leftLeg = $color('LeftLeg');
    $rightLeg = $color('RightLeg');

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 280">'
        . '<rect width="240" height="280" rx="12" fill="#f1f1f1"/>'
        . '<g stroke="#777" stroke-width="1.5" stroke-linejoin="round">'
        . '<rect x="72" y="30" width="96" height="82" rx="3" fill="' . $head . '"/>'
        . '<circle cx="101" cy="65" r="5" fill="#222" stroke="none"/>'
        . '<circle cx="139" cy="65" r="5" fill="#222" stroke="none"/>'
        . '<path d="M103 87 Q120 101 137 87" fill="none" stroke="#333" stroke-width="3"/>'
        . '<rect x="45" y="119" width="42" height="92" rx="2" fill="' . $leftArm . '"/>'
        . '<rect x="153" y="119" width="42" height="92" rx="2" fill="' . $rightArm . '"/>'
        . '<rect x="88" y="119" width="64" height="94" rx="2" fill="' . $torso . '"/>'
        . '<rect x="88" y="218" width="30" height="54" rx="2" fill="' . $leftLeg . '"/>'
        . '<rect x="122" y="218" width="30" height="54" rx="2" fill="' . $rightLeg . '"/>'
        . '</g></svg>';

    return response($svg, 200)->header('Content-Type', 'image/svg+xml')
        ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
})->middleware(['auth', 'verified'])->name('avatar.thumbnail');

Route::post('/avatar/body-type', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate(['body_type' => ['required', 'in:man,girl']]);
    DB::table('users')->where('id', Auth::id())->update(['body_type' => $validated['body_type']]);
    return redirect()->route('avatar')->with('avatar_notice', 'Your body type has been saved.');
})->middleware(['auth', 'verified'])->name('avatar.body-type');

Route::any('/avatar', function () {
    ronixPurgeOrphanedInventory(Auth::id());
    return view('avatar', ['userBodyType' => DB::table('users')->where('id', Auth::id())->value('body_type') ?: 'man']);
})->middleware(['auth', 'verified'])->name('avatar');

Route::get('/api/ronix-bacon-avatar', function () {
    $apiKey = (string) config('services.roblox.thumbnails_api_key', '');
    if ($apiKey === '') {
        return response()->json(['message' => 'The Roblox avatar API key is not configured on this service.'], 503);
    }

    try {
        $response = Http::timeout(20)
            ->withHeaders(['x-api-key' => $apiKey])
            ->get('https://thumbnails.roblox.com/v1/users/avatar-3d', ['userId' => 12207076713]);

        if (!$response->successful()) {
            report(new RuntimeException('Roblox avatar endpoint returned HTTP ' . $response->status()));
            return response()->json(['message' => 'Roblox could not provide the reference avatar.', 'status' => $response->status()], 502);
        }

        $data = $response->json() ?: [];
        $state = $data['state'] ?? 'Error';
        $model = null;
        if ($state === 'Completed' && !empty($data['imageUrl'])) {
            $imageHost = parse_url($data['imageUrl'], PHP_URL_HOST);
            if (!is_string($imageHost) || !preg_match('/^t[0-7]\\.rbxcdn\\.com$/i', $imageHost)) {
                return response()->json(['message' => 'Roblox returned an unexpected avatar asset address.'], 502);
            }
            $modelResponse = Http::timeout(20)->get($data['imageUrl']);
            if (!$modelResponse->successful()) {
                return response()->json(['message' => 'Roblox avatar model details could not be downloaded.'], 502);
            }
            $candidate = $modelResponse->json() ?: [];
            $validHash = function ($value) {
                return is_string($value) && preg_match('/^(?:[1-9][0-9]*DAY-)?(?:[A-Za-z]+-)?[a-f0-9]{32,64}(?:-[A-Za-z]+)?$/i', $value);
            };
            if (!$validHash($candidate['obj'] ?? null) || !$validHash($candidate['mtl'] ?? null) || !is_array($candidate['textures'] ?? null)) {
                return response()->json(['message' => 'Roblox returned incomplete 3D avatar assets.'], 502);
            }
            foreach ($candidate['textures'] as $textureHash) {
                if (!$validHash($textureHash)) {
                    return response()->json(['message' => 'Roblox returned an invalid avatar texture reference.'], 502);
                }
            }
            $model = $candidate;
        }

        return response()->json([
            'targetId' => $data['targetId'] ?? 12207076713,
            'state' => $state,
            'model' => $model,
        ])->header('Cache-Control', 'private, max-age=30');
    } catch (Throwable $exception) {
        report($exception);
        return response()->json(['message' => 'The Roblox avatar service could not be reached.'], 502);
    }
})->middleware(['auth', 'verified', 'throttle:20,1'])->name('roblox.bacon-avatar');

Route::get('/api/ronix-bacon-assets/{type}/{hash}', function ($type, $hash) {
    abort_unless(in_array($type, ['obj', 'mtl', 'texture'], true), 404);
    abort_unless(preg_match('/^(?:[1-9][0-9]*DAY-)?(?:[A-Za-z]+-)?[a-f0-9]{32,64}(?:-[A-Za-z]+)?$/i', $hash), 404);

    $server = 31;
    // Roblox CDN references may include a lifetime prefix and asset labels.
    // The shard is calculated from the entire reference string.
    for ($i = 0; $i < strlen($hash); $i++) {
        $server ^= ord($hash[$i]);
    }
    $assetUrl = 'https://t' . ($server % 8) . '.rbxcdn.com/' . $hash;

    try {
        $asset = Http::timeout(25)->get($assetUrl);
        if (!$asset->successful()) {
            return response('Roblox avatar asset could not be downloaded.', 502);
        }
        $contentType = $type === 'texture' ? 'image/png' : 'text/plain; charset=utf-8';
        return response($asset->body(), 200, [
            'Content-Type' => $contentType,
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    } catch (Throwable $exception) {
        report($exception);
        return response('Roblox avatar asset service is unavailable.', 502);
    }
})->where(['type' => 'obj|mtl|texture', 'hash' => '(?:[1-9][0-9]*DAY-)?(?:[A-Za-z]+-)?[a-fA-F0-9]{32,64}(?:-[A-Za-z]+)?'])
  ->middleware(['auth', 'verified', 'throttle:120,1'])
  ->name('roblox.bacon-asset');

Route::get('/api/ronix-palhair-texture', function () {
    try {
        $asset = Http::timeout(20)->get('https://assetdelivery.roblox.com/v1/asset/', [
            'id' => '6858317867',
        ]);

        if (!$asset->successful()) {
            report(new RuntimeException('Roblox Pal Hair texture returned HTTP ' . $asset->status()));
            return response('Pal Hair texture could not be loaded.', 502);
        }

        $bytes = $asset->body();
        if (substr($bytes, 0, 8) !== "\x89PNG\r\n\x1a\n") {
            report(new RuntimeException('Roblox returned a non-PNG Pal Hair texture asset.'));
            return response('Pal Hair texture data was not a PNG image.', 502);
        }

        return response($bytes, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    } catch (Throwable $exception) {
        report($exception);
        return response('Pal Hair texture service is unavailable.', 502);
    }
})->middleware(['auth', 'verified', 'throttle:60,1'])->name('ronix.palhair-texture');

/*
 * Retrieve the original Roblox asset bytes for an item the signed-in user
 * currently wears. The Open Cloud key remains server-side; clients never see it.
 * This endpoint retrieves source bytes only. The avatar viewer must still decode
 * the Roblox model/mesh format before it can render the asset.
 */
Route::get('/api/ronix/roblox-assets/{assetId}', function ($assetId) {
    abort_unless(preg_match('/^[1-9][0-9]{0,19}$/', (string) $assetId), 404);

    $parentId = trim((string) request()->query('parent', ''));
    if ($parentId !== '') {
        abort_unless(
            preg_match('/^[1-9][0-9]{0,19}$/', $parentId) && $parentId !== (string) $assetId,
            404
        );

        $isParentWearing = DB::table('owneditems')
            ->where('user', Auth::id())
            ->where('robloxid', $parentId)
            ->where('wearing', 1)
            ->where('type', '!=', 'bundle')
            ->exists();

        abort_unless($isParentWearing, 403, 'The parent accessory must be worn by your account.');
    } else {
        $isWearing = DB::table('owneditems')
            ->where('user', Auth::id())
            ->where('robloxid', (string) $assetId)
            ->where('wearing', 1)
            ->where('type', '!=', 'bundle')
            ->exists();

        abort_unless($isWearing, 403, 'You can only request assets currently worn by your account.');
    }

    // Prefer Laravel's cached service config, then fall back to the process
    // environment in case the hosting platform injects variables after config cache.
    $apiKeyValue = config('services.roblox.asset_delivery_api_key', '');
    if (!is_string($apiKeyValue) || trim($apiKeyValue) === '') {
        $apiKeyValue = getenv('ROBLOX_ASSET_DELIVERY_API_KEY')
            ?: ($_SERVER['ROBLOX_ASSET_DELIVERY_API_KEY'] ?? '')
            ?: ($_ENV['ROBLOX_ASSET_DELIVERY_API_KEY'] ?? '');
    }
    $apiKey = is_string($apiKeyValue) ? trim($apiKeyValue) : '';

    if ($apiKey === '') {
        // Safe troubleshooting: report only whether each source is populated.
        // Never include or log the secret itself in an HTTP response.
        return response()->json([
            'message' => 'RONIX Roblox asset access is not configured on the server yet.',
            'diagnostics' => [
                'render_runtime_detected' => (getenv('RENDER') ?: '') === 'true',
                'laravel_config_has_key' => is_string(config('services.roblox.asset_delivery_api_key', null))
                    && trim((string) config('services.roblox.asset_delivery_api_key', '')) !== '',
                'getenv_has_key' => is_string(getenv('ROBLOX_ASSET_DELIVERY_API_KEY'))
                    && trim((string) getenv('ROBLOX_ASSET_DELIVERY_API_KEY')) !== '',
                'server_has_key' => isset($_SERVER['ROBLOX_ASSET_DELIVERY_API_KEY'])
                    && trim((string) $_SERVER['ROBLOX_ASSET_DELIVERY_API_KEY']) !== '',
                'env_has_key' => isset($_ENV['ROBLOX_ASSET_DELIVERY_API_KEY'])
                    && trim((string) $_ENV['ROBLOX_ASSET_DELIVERY_API_KEY']) !== '',
            ],
        ], 503);
    }

    try {
        if ($parentId !== '') {
            // A component ID is allowed only when the currently worn parent
            // accessory XML explicitly references that exact component ID.
            $parentLocationResponse = Http::withHeaders([
                'x-api-key' => $apiKey,
            ])->acceptJson()->timeout(20)->get(
                'https://apis.roblox.com/asset-delivery-api/v1/assetId/' . rawurlencode($parentId)
            );

            if (!$parentLocationResponse->successful()) {
                report(new RuntimeException(
                    'Roblox Asset Delivery could not verify parent asset ' . $parentId .
                    ' (HTTP ' . $parentLocationResponse->status() . ').'
                ));
                return response()->json(['message' => 'RONIX could not verify the parent accessory.'], 502);
            }

            $parentUrl = data_get($parentLocationResponse->json(), 'location');
            $parentHost = is_string($parentUrl) ? parse_url($parentUrl, PHP_URL_HOST) : null;
            $parentScheme = is_string($parentUrl) ? parse_url($parentUrl, PHP_URL_SCHEME) : null;
            if (
                !is_string($parentUrl) ||
                $parentScheme !== 'https' ||
                !is_string($parentHost) ||
                !preg_match('/(^|\\.)rbxcdn\\.com$/i', $parentHost)
            ) {
                return response()->json(['message' => 'Roblox returned an invalid parent asset location.'], 502);
            }

            $parentDownload = Http::timeout(30)->get($parentUrl);
            if (!$parentDownload->successful()) {
                return response()->json(['message' => 'RONIX could not download the parent accessory metadata.'], 502);
            }

            $componentPattern = '/(?:\\?|&amp;|&)id=' . preg_quote((string) $assetId, '/') . '(?:[^0-9]|$)/i';
            if (!preg_match('/^\\s*<roblox\\b/i', $parentDownload->body()) ||
                !preg_match($componentPattern, $parentDownload->body())) {
                return response()->json([
                    'message' => 'That asset ID is not referenced by the equipped parent accessory.',
                ], 403);
            }
        }

        $locationResponse = Http::withHeaders([
            'x-api-key' => $apiKey,
        ])->acceptJson()->timeout(20)->get(
            'https://apis.roblox.com/asset-delivery-api/v1/assetId/' . rawurlencode((string) $assetId)
        );

        if (!$locationResponse->successful()) {
            if ($locationResponse->status() === 404) {
                return response()->json(['message' => 'Roblox could not find that asset.'], 404);
            }

            report(new RuntimeException(
                'Roblox Asset Delivery returned HTTP ' . $locationResponse->status() . ' for asset ' . $assetId
            ));

            return response()->json([
                'message' => in_array($locationResponse->status(), [401, 403], true)
                    ? 'The configured Roblox key is not authorized to retrieve this asset.'
                    : 'Roblox could not provide the original asset file right now.',
            ], 502);
        }

        $downloadUrl = data_get($locationResponse->json(), 'location');
        $downloadHost = is_string($downloadUrl) ? parse_url($downloadUrl, PHP_URL_HOST) : null;
        $downloadScheme = is_string($downloadUrl) ? parse_url($downloadUrl, PHP_URL_SCHEME) : null;

        // Only follow Roblox's HTTPS CDN URLs; never allow a caller-controlled URL.
        if (
            !is_string($downloadUrl) ||
            $downloadScheme !== 'https' ||
            !is_string($downloadHost) ||
            !preg_match('/(^|\\.)rbxcdn\\.com$/i', $downloadHost)
        ) {
            report(new RuntimeException('Roblox Asset Delivery returned an unexpected asset URL.'));
            return response()->json(['message' => 'Roblox returned an invalid asset download location.'], 502);
        }

        $assetResponse = Http::timeout(30)->get($downloadUrl);
        if (!$assetResponse->successful()) {
            report(new RuntimeException(
                'Roblox CDN returned HTTP ' . $assetResponse->status() . ' for asset ' . $assetId
            ));
            return response()->json(['message' => 'The original Roblox asset file could not be downloaded.'], 502);
        }

        $assetBytes = $assetResponse->body();

        // Return harmless file metadata when diagnosing formats; never return
        // the downloaded content or any credential in inspection mode.
        if (request()->boolean('inspect')) {
            $headerBytes = substr($assetBytes, 0, 32);
            $headerText = preg_replace('/[^\\x20-\\x7E]/', '.', $headerBytes);
            $format = 'unknown';
            $instances = [];

            if (preg_match('/^\\s*<roblox\\b/i', $assetBytes)) {
                $format = 'roblox_xml_model';

                // Read only safe, useful model metadata. Never return scripts,
                // arbitrary XML, or the original asset bytes from inspect mode.
                preg_match_all(
                    '/<Item\\b(?=[^>]*\\bclass="([^"]+)")[^>]*>/i',
                    $assetBytes,
                    $itemMatches,
                    PREG_OFFSET_CAPTURE
                );

                $itemCount = count($itemMatches[0]);
                for ($itemIndex = 0; $itemIndex < $itemCount && $itemIndex < 80; $itemIndex++) {
                    $itemTag = $itemMatches[0][$itemIndex][0];
                    $itemTagOffset = $itemMatches[0][$itemIndex][1];
                    $itemBodyStart = $itemTagOffset + strlen($itemTag);
                    $nextItemOffset = $itemIndex + 1 < $itemCount
                        ? $itemMatches[0][$itemIndex + 1][1]
                        : strlen($assetBytes);
                    $itemSegment = substr($assetBytes, $itemBodyStart, max(0, $nextItemOffset - $itemBodyStart));

                    if (!preg_match('/<Properties\\b[^>]*>(.*?)<\\/Properties>/s', $itemSegment, $propertyMatches)) {
                        continue;
                    }

                    $properties = $propertyMatches[1];
                    $readProperty = function ($propertyName) use ($properties) {
                        $pattern = '/<(?:Content|string|token)\\b(?=[^>]*\\bname="' .
                            preg_quote($propertyName, '/') .
                            '")[^>]*>(.*?)<\\/(?:Content|string|token)>/s';

                        if (!preg_match($pattern, $properties, $matches)) {
                            return null;
                        }

                        $value = trim(html_entity_decode(strip_tags($matches[1]), ENT_QUOTES | ENT_XML1, 'UTF-8'));
                        return $value !== '' ? mb_substr($value, 0, 240) : null;
                    };

                    $className = (string) ($itemMatches[1][$itemIndex][0] ?? 'Unknown');
                    $instance = ['class' => mb_substr($className, 0, 80)];
                    $instanceName = $readProperty('Name');
                    $meshId = $readProperty('MeshId') ?: $readProperty('MeshContent');
                    $textureId = $readProperty('TextureID') ?: $readProperty('TextureId') ?: $readProperty('TextureContent');
                    $meshType = $readProperty('MeshType');

                    if ($instanceName !== null) $instance['name'] = $instanceName;
                    if ($meshId !== null) $instance['mesh_id'] = $meshId;
                    if ($textureId !== null) $instance['texture_id'] = $textureId;
                    if ($meshType !== null) $instance['mesh_type'] = $meshType;

                    // Extract only attachment and mesh placement properties needed
                    // for exact avatar alignment. Do not expose arbitrary model XML.
                    if (in_array($className, ['Part', 'MeshPart', 'SpecialMesh', 'Attachment', 'Fire'], true)) {
                        $selectedProperties = [];
                        foreach (['CFrame', 'Size', 'Scale', 'Offset', 'AttachmentPoint', 'Color', 'SecondaryColor', 'Heat', 'Enabled', 'TimeScale'] as $selectedName) {
                            $selectedPattern = '/<([A-Za-z0-9_]+)\\b(?=[^>]*\\bname="' .
                                preg_quote($selectedName, '/') .
                                '")[^>]*>(.*?)<\\/\\1>/s';

                            if (preg_match($selectedPattern, $properties, $selectedMatch)) {
                                $selectedInner = $selectedMatch[2];
                                $components = [];
                                preg_match_all(
                                    '/<([A-Za-z0-9_]+)\\b[^>]*>([^<>]*)<\\/\\1>/s',
                                    $selectedInner,
                                    $componentMatches,
                                    PREG_SET_ORDER
                                );

                                foreach ($componentMatches as $componentMatch) {
                                    $componentName = (string) $componentMatch[1];
                                    $componentValue = trim(html_entity_decode(
                                        strip_tags($componentMatch[2]),
                                        ENT_QUOTES | ENT_XML1,
                                        'UTF-8'
                                    ));
                                    if ($componentValue !== '' && count($components) < 16) {
                                        $components[$componentName] = mb_substr($componentValue, 0, 48);
                                    }
                                }

                                if (!empty($components)) {
                                    $selectedProperties[$selectedName] = $components;
                                } else {
                                    $selectedValue = trim(html_entity_decode(
                                        strip_tags($selectedInner),
                                        ENT_QUOTES | ENT_XML1,
                                        'UTF-8'
                                    ));
                                    if ($selectedValue !== '') {
                                        $selectedProperties[$selectedName] = mb_substr($selectedValue, 0, 120);
                                    }
                                }
                            }
                        }

                        if (!empty($selectedProperties)) {
                            $instance['placement_properties'] = $selectedProperties;
                        }
                    }

                    $instances[] = $instance;
                }
            } elseif (strncmp($assetBytes, 'version ', 8) === 0 || preg_match('/^version [0-9]/', $headerText)) {
                $format = 'roblox_filemesh';
            } elseif (strncmp($assetBytes, 'PK', 2) === 0) {
                $format = 'zip_archive';
            }

            return response()->json([
                'asset_id' => (string) $assetId,
                'format' => $format,
                'content_type' => (string) $assetResponse->header('Content-Type'),
                'byte_length' => strlen($assetBytes),
                'header_hex' => bin2hex($headerBytes),
                'header_text' => $headerText,
                'instances' => $instances,
            ])->header('Cache-Control', 'private, no-store');
        }

        return response($assetBytes, 200, [
            'Content-Type' => 'application/octet-stream',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
            'X-Ronix-Roblox-Asset-Id' => (string) $assetId,
        ]);
    } catch (Throwable $exception) {
        report($exception);
        return response()->json(['message' => 'RONIX could not reach Roblox Asset Delivery.'], 502);
    }
})->whereNumber('assetId')->middleware(['auth', 'verified', 'throttle:30,1'])->name('roblox.item-asset');

Route::get('/avatar3d', function () {
    $user = Auth::user();
    $wornItems = DB::table('owneditems')
        ->leftJoin('shop', 'owneditems.itemid', '=', 'shop.itemid')
        ->where('owneditems.user', $user->id)
        ->where('owneditems.wearing', 1)
        ->select(
            'owneditems.itemid',
            'owneditems.itemname',
            'owneditems.type',
            'owneditems.robloxid',
            'shop.name as catalog_name',
            'shop.robloxid as catalog_robloxid',
            'shop.thumbnail'
        )
        ->get();

    return view('avatar3d', ['user' => $user, 'wornItems' => $wornItems]);
})->middleware(['auth', 'verified'])->name('avatar3d');

Route::any('/profile', function () {
    return view('profile');
})->middleware(['auth', 'verified'])->name('profile');

Route::any('/games', function () {
    return view('games');
})->middleware(['auth', 'verified'])->name('games');

Route::any('/users', function () {
    return view('users');
})->middleware(['auth', 'verified'])->name('users');

Route::any('/download', function () {
    return view('download');
})->middleware(['auth', 'verified'])->name('download');

Route::any('/item', function () {
    return view('item');
})->middleware(['auth', 'verified'])->name('item');

Route::get('/downloadfile', function () {
    return Storage::download('Rainway Setup.exe');
})->middleware(['auth', 'verified'])->name('downloadfile');

Route::get('/join', function () {
    return view('join');
})->middleware(['auth', 'verified'])->name('join');

Route::any('/search', function () {
    session(['searched' => 'true']);

    $q = rainwayInput(Request::get('q', ''));

    if ($q != '') {
        $users = DB::table('users')
            ->where('name', 'LIKE', '%' . $q . '%')
            ->where('status', 1)
            ->whereNotNull('email_verified_at')
            ->paginate(10);

        if ($users->isEmpty()) {
            session(['data' => '']);
        } else {
            session(['data' => $users]);
        }

        $users->setPath('/search?q=' . urlencode($q));
    }

    return view('users');
})->middleware(['auth', 'verified'])->name('search');

Route::any('/itemsearch', function () {
    session(['itemsearched' => 'true']);

    $q = rainwayInput(Request::get('q', ''));
    $filter = rainwayInput(Request::get('filter', ''));

    if ($q != '') {
        if ($filter != '') {
            if ($filter == 'clothing') {
                $items = DB::table('shop')
                    ->where(function ($query) {
                        $query->where('type', 'shirt')
                            ->orWhere('type', 't-shirt')
                            ->orWhere('type', 'pants');
                    })
                    ->where('name', 'LIKE', '%' . $q . '%')
                    ->paginate(12);
            } else {
                $items = DB::table('shop')
                    ->where('type', $filter)
                    ->where('name', 'LIKE', '%' . $q . '%')
                    ->paginate(12);
            }

            $items->setPath('/itemsearch?q=' . urlencode($q) . '&filter=' . urlencode($filter));
        } else {
            $items = DB::table('shop')
                ->where('name', 'LIKE', '%' . $q . '%')
                ->paginate(12);

            $items->setPath('/itemsearch?q=' . urlencode($q));
        }

        if ($items->isEmpty()) {
            session(['itemdata' => '']);
        } else {
            session(['itemdata' => $items]);
        }
    }

    return view('shop');
})->middleware(['auth', 'verified'])->name('itemsearch');

Route::any('/avatarsearch', function () {
    // Search parameters remain in the URL; the Avatar view queries the live inventory.
    ronixPurgeOrphanedInventory(Auth::id());
    return view('avatar');
})->middleware(['auth', 'verified'])->name('avatarsearch');

Route::any('/adminsearch', function () {
    ronixRequireAdminKey();

    session(['adminsearched' => 'true']);

    $q = rainwayInput(Request::get('q', ''));

    if ($q != '') {
        $users = DB::table('users')
            ->where('status', 1)
            ->where('name', 'LIKE', '%' . $q . '%')
            ->paginate(10);

        if ($users->isEmpty()) {
            session(['admindata' => '']);
        } else {
            session(['admindata' => $users]);
        }

        $users->setPath('/adminsearch?q=' . urlencode($q));
    }

    return view('adminpanel');
})->middleware(['auth', 'verified'])->name('adminsearch');

Route::post('/banuser', function () {
    ronixRequireAdminKey();

    $username = rainwayInput($_POST['username_ban'] ?? '');

    $id = DB::table('users')->where('name', $username)->value('id');
    $page = max(1, (int) ceil(($id ?? 1) / 10));

    // The signed-in administrator cannot ban themselves or protected system accounts.
    if ($id !== null && (int) $id !== (int) Auth::id() && !in_array((int) $id, [1, 2], true)) {
        DB::table('users')
            ->where('name', $username)
            ->update([
                'status' => 0,
                'admin' => 0
            ]);
    }

    return redirect('/adminpanel?page=' . $page);
})->middleware(['auth', 'verified'])->name('banuser');

Route::post('/unbanuser', function () {
    ronixRequireAdminKey();
    ronixRequireOwner();

    $username = rainwayInput($_POST['username_unban'] ?? '');

    $id = DB::table('users')->where('name', $username)->value('id');
    $page = max(1, (int) ceil(($id ?? 1) / 10));

    if ($id !== null && !in_array((int) $id, [1, 2], true)) {
        DB::table('users')
            ->where('name', $username)
            ->update(['status' => 1]);
    }

    return redirect('/adminpanel?page=' . $page);
})->middleware(['auth', 'verified'])->name('unbanuser');

// RONIX avatar actions update the user's saved appearance locally. They no longer
// depend on the retired Rainway rendering host.
Route::get('/renderavatar', function () {
    return redirect()->route('avatar')->with('avatar_notice', 'Your avatar settings are up to date.');
})->middleware(['auth', 'verified'])->name('renderavatar');

Route::get('/bodycolors', function () {
    $bodypart = rainwayInput(Request::get('bpart', ''));
    $color = rainwayInput(Request::get('color', ''));

    $allowedParts = ['Head', 'Torso', 'LeftArm', 'RightArm', 'LeftLeg', 'RightLeg'];
    $allowedColors = [364,217,359,18,125,361,192,351,352,5,153,1007,101,1025,330,135,305,11,1026,321,107,310,317,29,105,24,334,199,1002,1001,26,1016,1004,21,1015,1010,1012,226,37];

    abort_unless($bodypart === 'all' || in_array($bodypart, $allowedParts, true), 400, 'Invalid body part.');
    abort_unless(ctype_digit($color) && in_array((int) $color, $allowedColors, true), 400, 'Invalid body color.');

    $changes = $bodypart === 'all'
        ? array_fill_keys($allowedParts, (int) $color)
        : [$bodypart => (int) $color];

    DB::table('users')->where('id', Auth::id())->update($changes);

    return redirect()->route('avatar')->with('avatar_notice', 'Body color selection saved.');
})->middleware(['auth', 'verified'])->name('bodycolors');

Route::get('/redraw', function () {
    return redirect()->route('avatar')->with('avatar_notice', 'Your saved avatar settings are loaded.');
})->middleware(['auth', 'verified'])->name('redraw');

Route::post('/changeblurb', function () {
    $blurb = rainwayInput($_POST['blurb'] ?? '');
    $userid = Auth::user()->id;

    $url = '/profile?id=' . $userid;

    if (strlen($blurb) <= 765) {
        DB::table('users')
            ->where('id', $userid)
            ->update(['blurb' => $blurb]);
    } else {
        $url = '/settings?error=true';
    }

    return redirect($url);
})->middleware(['auth', 'verified'])->name('changeblurb');

Route::post('/createitem', function () {
    ronixRequireAdminKey();

    $name = rainwayInput($_POST['name'] ?? '');
    $description = rainwayInput($_POST['desc'] ?? '');
    $price = abs((float) ($_POST['price'] ?? 0));
    $assetid = abs((int) rainwayInput($_POST['id'] ?? '0'));
    $type = rainwayInput($_POST['type'] ?? '');

    $thumbnail = ronixRobloxThumbnailUrl($assetid);

    $creator = Auth::user()->id;

    $query = DB::table('shop')->where('robloxid', $assetid)->value('name');
    $q = DB::table('shop')->where('name', $name)->value('name');

    $supportedtypes = ['hat', 'face', 'bundle', 'head', 'torso', 'right-leg', 'left-leg', 'right-arm', 'left-arm', 'shirt', 't-shirt', 'pants'];
    $found = in_array($type, $supportedtypes, true);

    if (
        empty($query) &&
        empty($q) &&
        $assetid > 0 &&
        $found &&
        !empty($name) &&
        !empty($description) &&
        !empty($thumbnail)
    ) {
        if ($type != 'hat') {
            $target_dir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/' . $type;

            if (
                isset($_FILES['item_png']) &&
                $_FILES['item_png']['error'] === UPLOAD_ERR_OK
            ) {
                $tmp = $_FILES['item_png']['tmp_name'];
                $check = getimagesize($tmp);

                if ($check !== false) {
                    move_uploaded_file($tmp, $target_dir . '/' . $assetid . '.png');
                }
            }
        } else {
            $textureDir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/hat/textures';
            $meshDir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/hat/meshlinks';
            $hatDir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/hat';

            if (isset($_FILES['texture']) && $_FILES['texture']['error'] === UPLOAD_ERR_OK) {
                $tmp = $_FILES['texture']['tmp_name'];

                if (getimagesize($tmp) !== false) {
                    move_uploaded_file($tmp, $textureDir . '/' . $assetid . '.png');
                }
            }

            if (
                isset($_FILES['mesh']) &&
                $_FILES['mesh']['error'] === UPLOAD_ERR_OK &&
                strtolower(pathinfo($_FILES['mesh']['name'], PATHINFO_EXTENSION)) === 'mesh'
            ) {
                move_uploaded_file(
                    $_FILES['mesh']['tmp_name'],
                    $meshDir . '/' . $assetid . '.mesh'
                );
            }

            if (
                isset($_FILES['rbxm']) &&
                $_FILES['rbxm']['error'] === UPLOAD_ERR_OK &&
                in_array(
                    strtolower(pathinfo($_FILES['rbxm']['name'], PATHINFO_EXTENSION)),
                    ['rbxm', 'rbxmx'],
                    true
                )
            ) {
                move_uploaded_file(
                    $_FILES['rbxm']['tmp_name'],
                    $hatDir . '/' . $assetid . '.rbxm'
                );
            }
        }

        DB::table('shop')->insert([
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'thumbnail' => $thumbnail,
            'robloxid' => $assetid,
            'onsale' => 1,
            'creator' => $creator,
            'type' => $type,
            'published_at' => now()
        ]);
    }

    return redirect('/shop');
})->middleware(['auth', 'verified'])->name('createitem');

Route::post('/edititem', function () {
    ronixRequireAdminKey();

    $itemid = abs((int) rainwayInput($_POST['itemid'] ?? '0'));
    $name = rainwayInput($_POST['name'] ?? '');
    $description = rainwayInput($_POST['desc'] ?? '');
    $price = abs((float) ($_POST['price'] ?? 0));
    $assetid = abs((int) rainwayInput($_POST['id'] ?? '0'));
    $type = rainwayInput($_POST['type'] ?? '');

    $thumbnail = ronixRobloxThumbnailUrl($assetid);

    $supportedtypes = ['hat', 'face', 'bundle', 'head', 'torso', 'right-leg', 'left-leg', 'right-arm', 'left-arm', 'shirt', 't-shirt', 'pants'];
    $found = in_array($type, $supportedtypes, true);

    if (
        $assetid > 0 &&
        $itemid > 0 &&
        $found &&
        !empty($name) &&
        !empty($description) &&
        !empty($thumbnail)
    ) {
        if ($type != 'hat') {
            $target_dir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/' . $type;

            if (
                isset($_FILES['item_png']) &&
                $_FILES['item_png']['error'] === UPLOAD_ERR_OK
            ) {
                $tmp = $_FILES['item_png']['tmp_name'];

                if (getimagesize($tmp) !== false) {
                    move_uploaded_file($tmp, $target_dir . '/' . $assetid . '.png');
                }
            }
        } else {
            $textureDir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/hat/textures';
            $meshDir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/hat/meshlinks';
            $hatDir = $_SERVER['DOCUMENT_ROOT'] . '/../rainway.cf/API/Assets/hat';

            if (isset($_FILES['texture']) && $_FILES['texture']['error'] === UPLOAD_ERR_OK) {
                $tmp = $_FILES['texture']['tmp_name'];

                if (getimagesize($tmp) !== false) {
                    move_uploaded_file($tmp, $textureDir . '/' . $assetid . '.png');
                }
            }

            if (
                isset($_FILES['mesh']) &&
                $_FILES['mesh']['error'] === UPLOAD_ERR_OK &&
                strtolower(pathinfo($_FILES['mesh']['name'], PATHINFO_EXTENSION)) === 'mesh'
            ) {
                move_uploaded_file(
                    $_FILES['mesh']['tmp_name'],
                    $meshDir . '/' . $assetid . '.mesh'
                );
            }

            if (
                isset($_FILES['rbxm']) &&
                $_FILES['rbxm']['error'] === UPLOAD_ERR_OK &&
                in_array(
                    strtolower(pathinfo($_FILES['rbxm']['name'], PATHINFO_EXTENSION)),
                    ['rbxm', 'rbxmx'],
                    true
                )
            ) {
                move_uploaded_file(
                    $_FILES['rbxm']['tmp_name'],
                    $hatDir . '/' . $assetid . '.rbxm'
                );
            }
        }

        DB::table('shop')
            ->where('itemid', $itemid)
            ->update([
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'thumbnail' => $thumbnail,
                'robloxid' => $assetid,
                'onsale' => 1,
                'type' => $type
            ]);

        DB::table('owneditems')
            ->where('itemid', $itemid)
            ->update([
                'itemname' => $name,
                'robloxid' => $assetid,
                'type' => $type
            ]);
    }

    return redirect('/item?id=' . $itemid);
})->middleware(['auth', 'verified'])->name('edititem');

Route::post('/buyitem', function () {
    $userid = Auth::user()->id;
    $id = abs((int) rainwayInput($_POST['itemid'] ?? '0'));

    DB::transaction(function () use ($userid, $id) {
        // Lock the buyer's wallet row so simultaneous purchases are processed one at a time.
        $buyer = DB::table('users')->where('id', $userid)->lockForUpdate()->first();
        $item = DB::table('shop')->where('itemid', $id)->where('onsale', 1)->lockForUpdate()->first();

        if (!$buyer || !$item) {
            return;
        }

        $alreadyOwned = DB::table('owneditems')
            ->where('user', $userid)
            ->where('itemid', $id)
            ->exists();

        if ($alreadyOwned) {
            return;
        }

        // Limited stock is decremented under a row lock so the final copy cannot sell twice.
        if (!empty($item->limited)) {
            if (!isset($item->copies_remaining) || (int) $item->copies_remaining < 1) {
                return;
            }
        }

        $balance = (int) ($buyer->ronix_robux ?? 0);
        $price = max(0, (int) $item->price);

        if ($balance < $price) {
            return;
        }

        if (!empty($item->limited)) {
            DB::table('shop')->where('itemid', $id)->decrement('copies_remaining');
        }

        DB::table('users')->where('id', $userid)->decrement('ronix_robux', $price);
        DB::table('owneditems')->insert([
            'user' => $userid,
            'itemid' => $id,
            'robloxid' => $item->robloxid,
            'itemname' => $item->name,
            'type' => $item->type
        ]);
    });

    return redirect('/item?id=' . $id);
})->middleware(['auth', 'verified'])->name('buyitem');

Route::get('/adminpanel', function () {
    if (!ronixAdminKeyIsValid()) {
        return view('admin-key', [
            'keyConfigured' => (string) config('services.ronix_admin_key', '') !== '',
        ]);
    }

    return view('adminpanel');
})->middleware(['auth', 'verified'])->name('adminpanel');

Route::post('/adminpanel/unlock', function (\Illuminate\Http\Request $request) {
    $expectedKey = (string) config('services.ronix_admin_key', '');
    abort_unless($expectedKey !== '', 503, 'RONIX_ADMIN_KEY is not configured on the server.');

    $providedKey = (string) $request->input('key', '');
    if ($providedKey === '' || !hash_equals($expectedKey, $providedKey)) {
        return back()->withErrors(['key' => 'Incorrect admin key.']);
    }

    $request->session()->regenerate();
    $request->session()->put('ronix_admin_key_hash', hash('sha256', $expectedKey));

    return redirect()->route('adminpanel');
})->middleware(['auth', 'verified', 'throttle:5,1'])->name('adminpanel.unlock');

Route::post('/adminpanel/lock', function (\Illuminate\Http\Request $request) {
    $request->session()->forget('ronix_admin_key_hash');
    $request->session()->regenerateToken();

    return redirect()->route('adminpanel');
})->middleware(['auth', 'verified'])->name('adminpanel.lock');

Route::post('/admin/announcement', function (\Illuminate\Http\Request $request) {
    ronixRequireAdminKey();
    $validated = $request->validate(['message' => 'required|string|max:240']);
    $message = trim($validated['message']);
    if ($message === '') return back()->withErrors(['message' => 'Please enter an announcement.'])->withInput();
    DB::transaction(function () use ($message) {
        DB::table('site_announcements')->delete();
        DB::table('site_announcements')->insert(['message' => $message, 'created_at' => now(), 'updated_at' => now()]);
    });
    return redirect('/adminpanel')->with('admin_notice', 'Announcement posted for everyone.');
})->middleware(['auth', 'verified'])->name('admin.announcement.store');

Route::post('/admin/announcement/delete', function () {
    ronixRequireAdminKey();
    DB::table('site_announcements')->delete();
    return redirect('/adminpanel')->with('admin_notice', 'Announcement deleted for everyone.');
})->middleware(['auth', 'verified'])->name('admin.announcement.delete');

Route::post('/admin/users/{user}/badge', function (\Illuminate\Http\Request $request, $user) {
    ronixRequireAdminKey();
    $validated = $request->validate(['badge' => 'required|in:verified,star_creator', 'enabled' => 'required|boolean']);
    $column = $validated['badge'] === 'verified' ? 'ronix_verified' : 'ronix_star_creator';
    abort_unless(DB::table('users')->where('id', $user)->exists(), 404);
    DB::table('users')->where('id', $user)->update([$column => (bool) $validated['enabled']]);
    return back()->with('admin_notice', 'User badge updated.');
})->middleware(['auth', 'verified'])->name('admin.users.badge');

Route::post('/admin/users/{user}/robux', function (\Illuminate\Http\Request $request, $user) {
    ronixRequireAdminKey();
    $validated = $request->validate([
        'amount' => ['required', 'integer', 'min:1', 'max:2147483647'],
    ]);
    abort_unless(DB::table('users')->where('id', $user)->exists(), 404);
    DB::table('users')->where('id', $user)->increment('ronix_robux', (int) $validated['amount']);
    return back()->with('admin_notice', 'Added ' . number_format((int) $validated['amount']) . ' Robux to the selected user.');
})->middleware(['auth', 'verified'])->name('admin.users.robux');

Route::post('/admin/users/{user}/robux/set', function (\Illuminate\Http\Request $request, $user) {
    ronixRequireAdminKey();
    $validated = $request->validate([
        'balance' => ['required', 'integer', 'min:0', 'max:2147483647'],
    ]);
    $updated = DB::table('users')->where('id', $user)->update([
        'ronix_robux' => (int) $validated['balance'],
    ]);
    abort_unless($updated, 404);
    return back()->with('admin_notice', 'Set the selected user Robux balance to ' . number_format((int) $validated['balance']) . '.');
})->middleware(['auth', 'verified'])->name('admin.users.robux.set');

Route::post('/admin/catalog-items', function () {
    ronixRequireAdminKey();
    $validated = request()->validate([
        // Bundle names and descriptions are read from Roblox; regular assets use the admin-entered name.
        'name' => 'nullable|string|max:60',
        'type' => 'required|in:hat,face,bundle,head,torso,right-leg,left-leg,right-arm,left-arm,shirt,t-shirt,pants',
        'price' => 'required|integer|min:0|max:2147483647',
        'old_price' => 'nullable|integer|min:0|max:2147483647',
        'limited' => 'nullable|boolean',
        'copies' => 'nullable|integer|min:1|max:1000000',
        'description' => 'nullable|string|max:220',
        'asset_id' => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/'],
    ]);

    $assetId = ltrim(trim((string) $validated['asset_id']), '0');
    if ($assetId === '') {
        return back()->withErrors(['asset_id' => 'Enter a valid Roblox asset or bundle ID.'])->withInput();
    }
    if (DB::table('shop')->where('robloxid', (string) $assetId)->exists()) {
        return back()->withErrors(['asset_id' => 'That Roblox ID is already in the catalog.'])->withInput();
    }

    $name = trim((string) ($validated['name'] ?? ''));
    $description = trim((string) ($validated['description'] ?? ''));
    $price = (int) $validated['price'];
    $thumbnail = null;

    if ($validated['type'] === 'bundle') {
        // Bundle IDs use Roblox's bundle details and bundle thumbnail APIs, not asset endpoints.
        try {
            $bundleResponse = Http::timeout(15)->get('https://catalog.roblox.com/v1/bundles/' . rawurlencode($assetId) . '/details');
            $bundle = $bundleResponse->successful() ? $bundleResponse->json() : null;

            if (!is_array($bundle) || (string) ($bundle['id'] ?? '') !== (string) $assetId) {
                return back()->withErrors(['asset_id' => 'Roblox did not return a valid bundle for that ID.'])->withInput();
            }

            $officialName = trim((string) ($bundle['name'] ?? ''));
            if ($officialName === '') {
                return back()->withErrors(['asset_id' => 'Roblox returned bundle details without a name.'])->withInput();
            }
            $name = $officialName;
            $officialDescription = trim((string) ($bundle['description'] ?? ''));
            if ($officialDescription !== '') {
                $description = $officialDescription;
            }

            // Headless Horseman (bundle 201) is free in RONIX as requested.
            // Roblox currently lists the original bundle as off sale; this is a RONIX catalog price only.
            if ((string) $assetId === '201') {
                $price = 0;
            }

            for ($attempt = 0; $attempt < 3 && !$thumbnail; $attempt++) {
                $thumbnailLookup = Http::timeout(12)->get('https://thumbnails.roblox.com/v1/bundles/thumbnails', [
                    'bundleIds' => (string) $assetId,
                    'size' => '150x150',
                    'format' => 'Png',
                    'isCircular' => 'false',
                ]);

                if ($thumbnailLookup->successful()) {
                    $candidate = data_get($thumbnailLookup->json(), 'data.0.imageUrl');
                    if (is_string($candidate) && filter_var($candidate, FILTER_VALIDATE_URL)) {
                        $thumbnail = $candidate;
                    }
                }
                if (!$thumbnail && $attempt < 2) {
                    usleep(500000);
                }
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    } else {
        if ($name === '') {
            return back()->withErrors(['name' => 'Enter a name for this catalog item.'])->withInput();
        }

        try {
            for ($attempt = 0; $attempt < 3 && !$thumbnail; $attempt++) {
                $thumbnailLookup = Http::timeout(12)->get('https://thumbnails.roblox.com/v1/assets', [
                    'assetIds' => (string) $assetId,
                    'returnPolicy' => 'PlaceHolder',
                    'size' => '150x150',
                    'format' => 'Png',
                    'isCircular' => 'false',
                ]);

                if ($thumbnailLookup->successful()) {
                    $candidate = data_get($thumbnailLookup->json(), 'data.0.imageUrl');
                    if (is_string($candidate) && filter_var($candidate, FILTER_VALIDATE_URL)) {
                        $thumbnail = $candidate;
                    }
                }
                if (!$thumbnail && $attempt < 2) {
                    usleep(500000);
                }
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    if (!$thumbnail) {
        return back()->withErrors([
            'asset_id' => $validated['type'] === 'bundle'
                ? 'Roblox returned the bundle details, but its bundle thumbnail is not ready. Try again later.'
                : 'Roblox has not returned a thumbnail for this asset yet. Check the asset ID or try again in a moment.',
        ])->withInput();
    }

    DB::table('shop')->insert([
        'name' => $name,
        'price' => $price,
        'thumbnail' => $thumbnail,
        'type' => $validated['type'],
        'description' => $description,
        'creator' => Auth::id(),
        'robloxid' => (string) $assetId,
        'onsale' => 1,
        'category' => null,
        'old_price' => (string) $assetId === '201' ? null : (isset($validated['old_price']) && $validated['old_price'] !== '' ? (int) $validated['old_price'] : null),
        'limited' => (string) $assetId === '201' ? false : (bool) ($validated['limited'] ?? false),
        'copies_total' => (string) $assetId === '201' ? null : (!empty($validated['limited']) ? (int) ($validated['copies'] ?? 1) : null),
        'copies_remaining' => (string) $assetId === '201' ? null : (!empty($validated['limited']) ? (int) ($validated['copies'] ?? 1) : null),
        'currency' => 'robux',
        'published_at' => now(),
    ]);

    return redirect('/adminpanel')->with('admin_notice', (string) $assetId === '201'
        ? 'Headless Horseman was added to the catalog for free.'
        : 'Catalog item added and listed for Robux.');
})->middleware(['auth', 'verified'])->name('admin.catalog-items.store');


Route::post('/admin/catalog-items/price', function (\Illuminate\Http\Request $request) {
    ronixRequireAdminKey();
    $validated = $request->validate([
        'item_id' => 'required|integer|min:1',
        'price' => 'required|integer|min:0|max:2147483647',
    ]);
    $updated = DB::table('shop')->where('itemid', (int) $validated['item_id'])->update([
        'price' => (int) $validated['price'],
    ]);
    abort_unless($updated, 404);
    return redirect('/adminpanel#rw-admin-catalog')->with('admin_notice', 'Catalog price updated.');
})->middleware(['auth', 'verified'])->name('admin.catalog-items.price');

Route::post('/admin/catalog-items/delete', function (\Illuminate\Http\Request $request) {
    ronixRequireAdminKey();
    $validated = $request->validate([
        'item_id' => 'required|integer|min:1',
    ]);
    $itemId = (int) $validated['item_id'];

    // Also clean up orphaned inventory if the catalog row was removed earlier.
    DB::transaction(function () use ($itemId) {
        $item = DB::table('shop')->where('itemid', $itemId)->lockForUpdate()->first();

        $ownedItems = DB::table('owneditems')->where('itemid', $itemId);
        if ($item && !empty($item->robloxid)) {
            $ownedItems->orWhere('robloxid', (string) $item->robloxid);
        }
        $ownedItems->delete();

        if ($item) {
            DB::table('shop')->where('itemid', $itemId)->delete();
        }
    });

    return redirect('/adminpanel#rw-admin-catalog')->with('admin_notice', 'Catalog item and matching owned copies removed.');
})->middleware(['auth', 'verified'])->name('admin.catalog-items.delete');


Route::post('/wearitem', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate(['id' => 'required|integer|min:1']);
    $itemid = (int) $validated['id'];
    $userid = Auth::id();
    $tooMany = false;
    $found = false;

    DB::transaction(function () use ($itemid, $userid, &$tooMany, &$found) {
        $owned = DB::table('owneditems')
            ->where('user', $userid)
            ->where('itemid', $itemid)
            ->lockForUpdate()
            ->first();

        if (!$owned) return;
        $found = true;

        if ((int) $owned->wearing === 1) {
            DB::table('owneditems')->where('user', $userid)->where('itemid', $itemid)->update(['wearing' => 0]);
            return;
        }

        $limit = strtolower((string) $owned->type) === 'hat' ? 5 : 1;
        $currentlyWearing = DB::table('owneditems')
            ->where('user', $userid)
            ->where('type', $owned->type)
            ->where('wearing', 1)
            ->count();

        if ($currentlyWearing >= $limit) {
            $tooMany = true;
            return;
        }

        DB::table('owneditems')->where('user', $userid)->where('itemid', $itemid)->update(['wearing' => 1]);
    });

    abort_unless($found, 404, 'You do not own that item.');
    if ($tooMany) {
        return redirect()->route('avatar')->with('avatar_error', 'You have reached the wearing limit for this item type.');
    }

    return redirect()->route('avatar');
})->middleware(['auth', 'verified'])->name('wearitem');


Route::get('/builders-club', function () {
    return view('builders-club');
})->middleware(['auth', 'verified'])->name('builders-club');

Route::post('/builders-club/join', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate(['tier' => 'required|in:free,classic,turbo,outrageous']);
    $alreadyInClub = false;
    $bonusAwarded = false;

    DB::transaction(function () use ($validated, &$alreadyInClub, &$bonusAwarded) {
        $user = DB::table('users')->where('id', Auth::id())->lockForUpdate()->first();
        if (!$user || !empty($user->ronix_builders_club)) {
            $alreadyInClub = true;
            return;
        }

        $changes = ['ronix_builders_club' => $validated['tier']];
        if (!(bool) $user->ronix_bc_bonus_claimed) {
            $changes['ronix_robux'] = (int) $user->ronix_robux + 100;
            $changes['ronix_bc_bonus_claimed'] = true;
            $bonusAwarded = true;
        }
        DB::table('users')->where('id', Auth::id())->update($changes);
    });

    if ($alreadyInClub) {
        return redirect()->route('builders-club')->with('status', 'Your already In a club');
    }

    $message = 'You joined ' . ucfirst($validated['tier']) . ' Builders Club!';
    if ($bonusAwarded) $message .= ' Your one-time R$100 signing bonus has been added.';
    return redirect()->route('builders-club')->with('status', $message);
})->middleware(['auth', 'verified'])->name('builders-club.join');


Route::get('/avatar3d/{id}', function ($id) {
    $user = DB::table('users')->where('id', (int) $id)->first();
    abort_if(!$user, 404);

    $wornItems = DB::table('owneditems')
        ->leftJoin('shop', 'owneditems.itemid', '=', 'shop.itemid')
        ->where('owneditems.user', $user->id)
        ->where('owneditems.wearing', 1)
        ->select(
            'owneditems.itemid',
            'owneditems.itemname',
            'owneditems.type',
            'owneditems.robloxid',
            'shop.name as catalog_name',
            'shop.robloxid as catalog_robloxid',
            'shop.thumbnail'
        )
        ->get();

    return view('avatar3d', ['user' => $user, 'wornItems' => $wornItems]);
})->middleware(['auth', 'verified'])->name('avatar3d.user');


Route::post('/maintenance-toggle', function (\Illuminate\Http\Request $request) {
    abort_unless(ronixAdminKeyIsValid(), 403, 'RONIX Admin key required.');

    $current = DB::table('site_settings')->where('key', 'maintenance')->value('value') === '1';
    $next = $current ? '0' : '1';

    DB::table('site_settings')->updateOrInsert(
        ['key' => 'maintenance'],
        ['value' => $next, 'updated_at' => now()]
    );

    return redirect('/adminpanel')->with(
        'admin_notice',
        $next === '1' ? 'Maintenance mode setting enabled.' : 'Maintenance mode setting disabled.'
    );
})->middleware(['auth', 'verified'])->name('maintenance.toggle');

require __DIR__ . '/auth.php';
