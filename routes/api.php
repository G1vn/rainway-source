<?php

use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public read endpoint: every RONIX visitor can receive the current announcement.
Route::get('/announcements', function () {
    $announcement = DB::table('site_announcements')->orderByDesc('id')->first();

    return response()->json([
        'message' => $announcement ? $announcement->message : null,
        'updated_at' => $announcement ? $announcement->updated_at : null,
    ]);
});

// Only someone holding the server-side admin key may publish or clear the banner.
$authorizeRonixAnnouncementAdmin = function (Request $request) {
    $expectedKey = (string) config('services.ronix_admin_key');
    $providedKey = (string) $request->header('X-RONIX-ADMIN-KEY', '');

    abort_unless(
        $expectedKey !== '' && $providedKey !== '' && hash_equals($expectedKey, $providedKey),
        403,
        'Admin authorization failed.'
    );
};

Route::post('/announcements', function (Request $request) use ($authorizeRonixAnnouncementAdmin) {
    $authorizeRonixAnnouncementAdmin($request);
    $validated = $request->validate([
        'message' => 'required|string|max:240',
    ]);

    $now = now();
    DB::table('site_announcements')->delete();
    $id = DB::table('site_announcements')->insertGetId([
        'message' => trim($validated['message']),
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    return response()->json([
        'message' => trim($validated['message']),
        'id' => $id,
        'updated_at' => $now,
    ]);
});

Route::delete('/announcements', function (Request $request) use ($authorizeRonixAnnouncementAdmin) {
    $authorizeRonixAnnouncementAdmin($request);
    DB::table('site_announcements')->delete();

    return response()->json(['message' => null]);
});
