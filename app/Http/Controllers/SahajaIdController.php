<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class SahajaIdController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('sahaja_id')->redirect();
    }

    public function callback(Request $request)
    {
        try {
            $sahajaUser = Socialite::driver('sahaja_id')->user();
        } catch (\Throwable $e) {
            Log::warning('SAHAJA ID SSO callback failed', ['error' => $e->getMessage()]);

            return redirect()->route('store.index')
                ->with('error', 'Login SAHAJA ID gagal. Silakan coba lagi.');
        }

        $raw = $sahajaUser->getRaw();

        $sahajaIsAdmin = (bool) ($raw['is_admin'] ?? false);
        $envWhitelist = collect(explode(',', (string) env('STORE_ADMIN_EMAILS', '')))
            ->map(fn ($e) => strtolower(trim($e)))
            ->filter()
            ->all();

        $email    = strtolower((string) ($sahajaUser->getEmail() ?? ''));
        $username = strtolower((string) ($raw['username'] ?? ''));

        $isAdmin = $sahajaIsAdmin
            || in_array($email, $envWhitelist, true)
            || in_array($username, $envWhitelist, true);

        $user = User::updateOrCreate(
            ['provider_user_id' => (string) $sahajaUser->getId()],
            [
                'provider'         => 'sahaja_id',
                'username'         => $raw['username'] ?? null,
                'sahaja_email'     => $raw['sahaja_email'] ?? null,
                'name'             => $sahajaUser->getName() ?? $raw['username'] ?? 'User',
                'email'            => $sahajaUser->getEmail(),
                'avatar'           => $sahajaUser->getAvatar(),
                'access_token'     => $sahajaUser->token,
                'refresh_token'    => $sahajaUser->refreshToken ?? null,
                'token_expires_at' => isset($sahajaUser->expiresIn)
                    ? now()->addSeconds($sahajaUser->expiresIn)
                    : null,
                'is_admin'         => $isAdmin,
            ]
        );

        if ($user->is_banned) {
            return redirect()->route('store.index')
                ->with('error', 'Akun Anda dinonaktifkan.');
        }

        Auth::login($user, remember: true);

        return redirect()->intended(route('user.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('store.index');
    }
}

