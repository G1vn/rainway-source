<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;

class MaintenanceGate
{
    public function handle($request, Closure $next)
    {
        // Keep the site available if the settings table is temporarily unavailable.
        try {
            $enabled = DB::table('site_settings')
                ->where('key', 'maintenance')
                ->value('value') === '1';
        } catch (\Throwable $e) {
            report($e);
            return $next($request);
        }

        if (! $enabled) {
            return $next($request);
        }

        // These endpoints must remain reachable so users can sign in and the
        // authorized administrator can disable maintenance mode.
        $path = trim($request->path(), '/');
        if (in_array($path, ['login', 'logout', 'forgot-password', 'maintenance-toggle'], true)
            || $path === 'adminpanel'
            || str_starts_with($path, 'adminpanel/')) {
            return $next($request);
        }

        $user = $request->user();
        if ($user && (
            (bool) $user->getAttribute('admin')
            || (bool) $user->getAttribute('is_owner')
            || (bool) $user->getAttribute('is_tester')
        )) {
            return $next($request);
        }

        return response()->view('maintenance', [], 503)
            ->header('Retry-After', '3600');
    }
}
