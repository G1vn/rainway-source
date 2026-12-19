<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // Treat emails case-insensitively
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email', ''))),
        ]);

        $reserved = ['admin', 'administrator', 'rainway', 'moderator', 'mod', 'system', 'support', 'staff', 'roblox'];

        $rules = [
            'name' => [
                'required',
                'string',
                'min:3',
                'max:32',
                'alpha_num',
                function ($attribute, $value, $fail) use ($reserved) {
                    $lower = Str::lower((string) $value);

                    // Usernames are unique regardless of upper/lower case
                    if (DB::table('users')->whereRaw('LOWER(name) = ?', [$lower])->exists()) {
                        $fail('That username is already taken.');
                    }

                    if (in_array($lower, $reserved, true)) {
                        $fail('That username is reserved.');
                    }
                },
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ];

        // Only require the captcha when real keys are configured,
        // otherwise nobody can register (the widget never appears).
        if ($this->captchaConfigured()) {
            $rules['g-recaptcha-response'] = ['required', 'captcha'];
        }

        $validated = $request->validate($rules);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $discordId = (string) $request->session()->get('discord_verified_id', '');
        if ($discordId !== '') {
            DB::table('users')->where('id', $user->id)->update(['discord_id' => $discordId]);
            $request->session()->forget(['discord_verified_id', 'discord_verified_name', 'discord_oauth_state']);
        }

        // Render's free plan blocks SMTP, so if no real mail service is set up
        // (MAIL_MAILER=log) accounts are verified automatically.
        if (! $this->emailDeliveryConfigured()) {
            $user->markEmailAsVerified();
        }

        event(new Registered($user));

        Auth::login($user);

        $request->session()->regenerate();

        return redirect(RouteServiceProvider::HOME);
    }

    private function captchaConfigured(): bool
    {
        $secret = (string) config('captcha.secret');
        $sitekey = (string) config('captcha.sitekey');

        return $secret !== ''
            && $sitekey !== ''
            && $secret !== 'yoursecretkey'
            && $sitekey !== 'yoursitekey';
    }

    private function emailDeliveryConfigured(): bool
    {
        return ! in_array(config('mail.default'), ['log', 'array'], true);
    }
}
