<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use App\Models\LoyaltyPoint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect to Google OAuth
     */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Log raw data for debugging (will appear in storage/logs/laravel.log)
            logger()->info('Google OAuth callback payload', [
                'id' => $googleUser->id ?? null,
                'email' => $googleUser->email ?? null,
                'name' => $googleUser->name ?? null,
                'avatar' => $googleUser->avatar ?? null,
                'raw' => $googleUser->user ?? null,
            ]);

            // Try to find user by google_id first, then by email
            $user = null;
            if (!empty($googleUser->id)) {
                $user = User::where('google_id', $googleUser->id)->first();
            }

            if (!$user && !empty($googleUser->email)) {
                $user = User::where('email', $googleUser->email)->first();
            }

            if ($user) {
                // If user exists but google_id not set, update it
                if (empty($user->google_id) && !empty($googleUser->id)) {
                    $user->update([
                        'google_id' => $googleUser->id,
                        'avatar' => $googleUser->avatar ?? $user->avatar,
                    ]);
                }

                Auth::login($user);
                return redirect()->intended(route('dashboard'))->with('success', 'Berhasil login dengan Google!');
            }

            // If we still don't have a user, create one (ensure email exists)
            if (empty($googleUser->email)) {
                logger()->warning('Google OAuth returned no email for user', ['id' => $googleUser->id ?? null]);
                return redirect()->route('login')->with('error', 'Google tidak mengembalikan alamat email. Pastikan akun Google Anda memiliki email yang dapat diakses.');
            }

            $user = User::create([
                'name' => $googleUser->name ?? $googleUser->nickname ?? 'Pengguna Google',
                'email' => $googleUser->email,
                'google_id' => $googleUser->id ?? null,
                'avatar' => $googleUser->avatar ?? null,
                'email_verified_at' => now(),
                'password' => Hash::make(Str::random(24)), // Random password since they'll login via Google
            ]);

            // Create wallet for new user
            Wallet::create([
                'user_id' => $user->id,
                'balance' => 0,
                'total_topup' => 0,
                'total_spent' => 0,
            ]);

            // Create loyalty points for new user
            LoyaltyPoint::create([
                'user_id' => $user->id,
                'total_points' => 0,
                'earned_points' => 0,
                'redeemed_points' => 0,
                'current_tier' => 'Bronze',
            ]);

            Auth::login($user);
            return redirect()->intended(route('dashboard'))->with('success', 'Akun berhasil dibuat dan login dengan Google!');

        } catch (\Exception $e) {
            // Log exception for debugging
            logger()->error('Google OAuth callback error', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->route('login')->with('error', 'Terjadi kesalahan saat login dengan Google. Silakan coba lagi atau periksa log.');
        }
    }
}
