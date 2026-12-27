<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    public function create(): View|RedirectResponse
    {
        return Auth::check()
            ? redirect()->intended(route('booking.create'))
            : view('auth.login');
    }

    public function redirectToGoogle(Request $request): RedirectResponse
    {
        if (! config('services.google.client_id') || ! config('services.google.redirect')) {
            return back()->withErrors(['google' => 'Login Google belum dikonfigurasi.']);
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => config('services.google.redirect'),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]));
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        abort_unless(
            $request->filled('state') && hash_equals((string) $request->session()->pull('google_oauth_state'), (string) $request->input('state')),
            403,
            'Permintaan login Google tidak valid.'
        );

        if ($request->filled('error') || ! $request->filled('code')) {
            return redirect()->route('login')->withErrors(['google' => 'Login Google dibatalkan.']);
        }

        $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $request->input('code'),
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => config('services.google.redirect'),
            'grant_type' => 'authorization_code',
        ]);

        if (! $tokenResponse->successful() || ! $tokenResponse->json('access_token')) {
            return redirect()->route('login')->withErrors(['google' => 'Google tidak dapat memverifikasi akun.']);
        }

        $profileResponse = Http::withToken($tokenResponse->json('access_token'))
            ->get('https://www.googleapis.com/oauth2/v2/userinfo');
        $profile = $profileResponse->json();

        if (! $profileResponse->successful() || empty($profile['email']) || ! filter_var($profile['email'], FILTER_VALIDATE_EMAIL) || ! ($profile['verified_email'] ?? false)) {
            return redirect()->route('login')->withErrors(['google' => 'Email Google belum terverifikasi.']);
        }

        $user = User::firstOrNew(['email' => strtolower($profile['email'])]);
        if ($user->exists && $user->is_admin) {
            return redirect()->route('login')->withErrors(['google' => 'Gunakan halaman login admin untuk akun ini.']);
        }

        $user->fill([
            'name' => $profile['name'] ?? $profile['email'],
            'google_id' => $profile['id'] ?? null,
            'email_verified_at' => now(),
            'is_admin' => false,
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('booking.create'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
