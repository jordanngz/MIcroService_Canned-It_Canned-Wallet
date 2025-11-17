<?php

namespace App\Http\Controllers;

use App\Models\UserVoucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoucherController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display all user vouchers
     */
    public function index()
    {
        $user = Auth::user();

        $activeVouchers = UserVoucher::activeForUser($user->id);
        $usedVouchers = UserVoucher::usedForUser($user->id);
        $expiredVouchers = UserVoucher::expiredForUser($user->id);

        return view('voucher.index', compact(
            'activeVouchers',
            'usedVouchers',
            'expiredVouchers'
        ));
    }

    /**
     * Get available vouchers for topup (AJAX)
     */
    public function getAvailable()
    {
        $user = Auth::user();
        $vouchers = UserVoucher::activeForUser($user->id);

        return response()->json([
            'success' => true,
            'vouchers' => $vouchers->map(function ($voucher) {
                return [
                    'id' => $voucher->id,
                    'code' => $voucher->voucher_code,
                    'discount_type' => $voucher->promo->discount_type,
                    'discount_value' => $voucher->promo->discount_value,
                    'description' => $voucher->promo->name,
                ];
            })->toArray()
        ]);
    }

    /**
     * Validate voucher code (named validateVoucher to avoid overriding base Controller::validate())
     */
    public function validateVoucher(Request $request)
    {
        $request->validate([
            'voucher_code' => 'required|string',
            'amount' => 'required|numeric|min:10000',
        ]);

        $user = Auth::user();
        $voucher = UserVoucher::where('user_id', $user->id)
            ->where('voucher_code', $request->voucher_code)
            ->first();

        // If the user doesn't own the voucher, attempt to find a global promo by code
        $promoFallback = null;
        if (!$voucher) {
            $promoFallback = \App\Models\Promo::where('code', $request->voucher_code)->first();
            if (!$promoFallback) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Voucher atau kode promo tidak ditemukan'
                ], 404);
            }

            // Check promo validity
            if (!$promoFallback->isValid() || !$promoFallback->canBeUsed()) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Kode promo tidak valid atau tidak dapat digunakan'
                ], 400);
            }
        }

        if ($voucher) {
            if ($voucher->isUsed()) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Voucher sudah digunakan'
                ], 400);
            }

            if ($voucher->isExpired()) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Voucher sudah kadaluarsa'
                ], 400);
            }

            // Calculate discount using the linked promo
            $discount = $voucher->promo->calculateDiscount($request->amount);
            $finalAmount = $request->amount - $discount;

            return response()->json([
                'valid' => true,
                'voucher_id' => $voucher->id,
                'promo_id' => $voucher->promo_id,
                'discount_type' => $voucher->promo->discount_type,
                'discount_value' => $voucher->promo->discount_value,
                'benefit_type' => $voucher->promo->benefit_type ?? 'discount',
                'original_amount' => $request->amount,
                'discount_amount' => $discount,
                'final_amount' => $finalAmount,
            ]);
        }

        // If we reach here, we have a global Promo in $promoFallback
        $promo = $promoFallback;
        $discount = $promo->calculateDiscount($request->amount);
        $finalAmount = $request->amount - $discount;

        return response()->json([
            'valid' => true,
            'voucher_id' => null,
            'promo_id' => $promo->id,
            'discount_type' => $promo->discount_type,
            'discount_value' => $promo->discount_value,
            'benefit_type' => $promo->benefit_type ?? 'discount',
            'original_amount' => $request->amount,
            'discount_amount' => $discount,
            'final_amount' => $finalAmount,
        ]);
    }
}
