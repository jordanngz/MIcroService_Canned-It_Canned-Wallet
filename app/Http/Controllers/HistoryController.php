<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\WalletTransaction;
use App\Models\LoyaltyTransaction;
use App\Models\UserVoucher;

class HistoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show history page
     */
    public function index()
    {
        $user = Auth::user();

        // Ensure wallet exists and load transactions similar to WalletController::history
        $wallet = $user->wallet()->first() ?? \App\Models\Wallet::create(['user_id' => $user->id]);
        $transactions = $wallet->transactions()->latest()->paginate(10);

        return view('wallet.history', compact('wallet', 'transactions'));
    }

    /**
     * Return JSON history data for current user
     */
    public function data(Request $request)
    {
        $user = Auth::user();

        // Wallet transactions
        $walletTx = WalletTransaction::where('user_id', $user->id)
            ->select('id', 'type', 'amount', 'payment_method', 'status', 'created_at', 'description', 'payment_reference')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($t) {
                return [
                    'date' => $t->created_at->toDateTimeString(),
                    'type' => $t->type,
                    'amount' => $t->amount,
                    'code' => $t->payment_reference ?? null,
                    'description' => $t->description,
                ];
            });

        // Loyalty transactions (redeem events)
        $loyalty = $user->loyaltyPoints;
        $loyaltyTx = [];
        if ($loyalty) {
            $loyaltyTx = LoyaltyTransaction::where('loyalty_point_id', $loyalty->id)
                ->where('type', 'redeem')
                ->select('id', 'type', 'points', 'description', 'created_at')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($t) {
                    return [
                        'date' => $t->created_at->toDateTimeString(),
                        'type' => 'redeem_points',
                        'amount' => $t->points,
                        'code' => null,
                        'description' => $t->description,
                    ];
                });
        }

        // User voucher usage
        $voucherUsed = UserVoucher::where('user_id', $user->id)
            ->whereNotNull('used_at')
            ->select('id', 'voucher_code', 'promo_id', 'used_at')
            ->orderBy('used_at', 'desc')
            ->get()
            ->map(function ($v) {
                return [
                    'date' => $v->used_at->toDateTimeString(),
                    'type' => 'voucher_used',
                    'amount' => null,
                    'code' => $v->voucher_code,
                    'description' => null,
                ];
            });

        $merged = collect()
            ->merge($walletTx)
            ->merge($loyaltyTx)
            ->merge($voucherUsed)
            ->sortByDesc('date')
            ->values();

        return response()->json(['success' => true, 'data' => $merged]);
    }
}
