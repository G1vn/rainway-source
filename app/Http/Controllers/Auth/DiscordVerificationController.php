<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DiscordVerificationController extends Controller
{
    public function redirect(Request $request)
    {
        $clientId = (string) config('services.discord.client_id');
        $clientSecret = (string) config('services.discord.client_secret');

        if ($clientId === '' || $clientSecret === '') {
            return redirect()->route('register')->with(
                'discord_error',
                'Discord verification is not connected yet. RONIX staff must finish the Discord OAuth setup first.'
            );
        }

        $state = Str::random(48);
        $request->session()->put('discord_oauth_state', $state);

        $redirectUri = $this->redirectUri();
        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'identify',
            'state' => $state,
        ], '', '&', PHP_QUERY_RFC3986);

        return redirect('https://discord.com/oauth2/authorize?' . $query);
    }

    public function callback(Request $request)
    {
        $expectedState = (string) $request->session()->pull('discord_oauth_state', '');
        $receivedState = (string) $request->query('state', '');

        if ($expectedState === '' || $receivedState === '' || !hash_equals($expectedState, $receivedState)) {
            return redirect()->route('register')->with('discord_error', 'Discord verification expired. Please try again.');
        }

        if ($request->filled('error')) {
            return redirect()->route('register')->with('discord_error', 'Discord verification was cancelled.');
        }

        $code = (string) $request->query('code', '');
        if ($code === '') {
            return redirect()->route('register')->with('discord_error', 'Discord did not return a verification code. Please try again.');
        }

        try {
            $tokenResponse = Http::asForm()
                ->acceptJson()
                ->timeout(15)
                ->post('https://discord.com/api/v10/oauth2/token', [
                    'client_id' => config('services.discord.client_id'),
                    'client_secret' => config('services.discord.client_secret'),
                    'grant_type' => 'authorization_code',
                    'code' => $code,
                    'redirect_uri' => $this->redirectUri(),
                ]);

            if (!$tokenResponse->successful() || !$tokenResponse->json('access_token')) {
                return redirect()->route('register')->with('discord_error', 'Discord could not verify this account. Please try again.');
            }

            $identityResponse = Http::withToken($tokenResponse->json('access_token'))
                ->acceptJson()
                ->timeout(15)
                ->get('https://discord.com/api/v10/users/@me');

            if (!$identityResponse->successful()) {
                return redirect()->route('register')->with('discord_error', 'Could not read your Discord account. Please try again.');
            }

            $discordId = (string) data_get($identityResponse->json(), 'id', '');
            $discordName = (string) (data_get($identityResponse->json(), 'global_name') ?: data_get($identityResponse->json(), 'username', ''));

            if ($discordId === '' || !ctype_digit($discordId)) {
                return redirect()->route('register')->with('discord_error', 'Discord returned an invalid account identity.');
            }

            if (DB::table('users')->where('discord_id', $discordId)->exists()) {
                return redirect()->route('register')->with('discord_error', 'That Discord account is already linked to a RONIX account.');
            }

            $request->session()->put([
                'discord_verified_id' => $discordId,
                'discord_verified_name' => $discordName,
            ]);

            return redirect()->route('register')->with('discord_verified', $discordName !== '' ? $discordName : 'your Discord account');
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->route('register')->with('discord_error', 'Discord verification could not be completed right now. Please try again later.');
        }
    }

    private function redirectUri(): string
    {
        $configured = (string) config('services.discord.redirect');

        return $configured !== ''
            ? $configured
            : rtrim((string) config('app.url'), '/') . '/discord/callback';
    }
}
