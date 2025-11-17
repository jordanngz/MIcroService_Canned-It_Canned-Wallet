<?php

namespace App\Http\Middleware;

use App\Models\Wallet;
use App\Models\LoyaltyPoint;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserWalletExists
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Ensure wallet exists
            if (!$user->wallet) {
                Wallet::create([
                    'user_id' => $user->id,
                    'balance' => 0,
                    'total_topup' => 0,
                    'total_spent' => 0,
                ]);
            }

            // Ensure loyalty points exist
            if (!$user->loyaltyPoints) {
                LoyaltyPoint::create([
                    'user_id' => $user->id,
                    'total_points' => 0,
                    'earned_points' => 0,
                    'redeemed_points' => 0,
                    'current_tier' => 'Bronze',
                ]);
            }
        }

        return $next($request);
    }
}
