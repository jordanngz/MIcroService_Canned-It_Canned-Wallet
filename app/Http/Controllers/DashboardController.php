<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\LoyaltyPoint;
use App\Models\LoyaltyTransaction;
use App\Models\UserVoucher;
use App\Models\Promo;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        // Get or create wallet
        $wallet = $user->wallet;
        if (!$wallet) {
            $wallet = Wallet::create([
                'user_id' => $user->id,
                'balance' => 0,
                'total_topup' => 0,
                'total_spent' => 0,
            ]);
        }

        // Get or create loyalty points
        $loyaltyPoints = $user->loyaltyPoints;
        if (!$loyaltyPoints) {
            $loyaltyPoints = LoyaltyPoint::create([
                'user_id' => $user->id,
                'total_points' => 0,
                'earned_points' => 0,
                'redeemed_points' => 0,
                'current_tier' => 'Bronze',
            ]);
        }

        // Get recent wallet transactions (limit 5)
        $recentTransactions = WalletTransaction::where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        // Get recent loyalty transactions (limit 5)
        $recentLoyaltyTransactions = LoyaltyTransaction::whereHas('loyaltyPoint', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->latest()
            ->limit(5)
            ->get();

        // Get active vouchers count
        $activeVouchers = UserVoucher::where('user_id', $user->id)
            ->whereNull('used_at')
            ->where('expired_at', '>', now())
            ->count();

        // Get used vouchers count
        $usedVouchers = UserVoucher::where('user_id', $user->id)
            ->whereNotNull('used_at')
            ->count();

        // Get expired vouchers count
        $expiredVouchers = UserVoucher::where('user_id', $user->id)
            ->where('expired_at', '<=', now())
            ->count();

        // Get active promos (not claimed by user)
        $activePromos = Promo::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->count();

        // Get total top-ups count
        $totalTopupCount = WalletTransaction::where('user_id', $user->id)
            ->where('type', 'topup')
            ->where('status', 'completed')
            ->count();

        // Get all data needed for display
        $data = [
            'user' => $user,
            'wallet' => $wallet,
            'loyaltyPoints' => $loyaltyPoints,
            'recentTransactions' => $recentTransactions,
            'recentLoyaltyTransactions' => $recentLoyaltyTransactions,
            'activeVouchers' => $activeVouchers,
            'usedVouchers' => $usedVouchers,
            'expiredVouchers' => $expiredVouchers,
            'activePromos' => $activePromos,
            'totalTopupCount' => $totalTopupCount,
            'totalVouchers' => $activeVouchers + $usedVouchers + $expiredVouchers,
        ];

        return view('dashboard.index', $data);
    }
}
