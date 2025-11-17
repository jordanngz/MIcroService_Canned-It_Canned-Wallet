<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\LoyaltyPoint;
use App\Services\XenditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    protected $xenditService;

    public function __construct(XenditService $xenditService)
    {
        $this->middleware('auth');
        $this->xenditService = $xenditService;
    }

    public function topup()
    {
        $user = Auth::user();
        $wallet = $user->wallet()->first() ?? Wallet::create(['user_id' => $user->id]);
        $userVouchers = $user->userVouchers()
            ->whereNull('used_at')
            ->where('expired_at', '>', now())
            ->with('promo')
            ->get();
        
        $loyalty = $user->loyaltyPoints;
        $tierBenefits = $loyalty ? $loyalty->getTierBenefits() : ['discount' => 0, 'cashback' => 0];

        return view('wallet.topup', compact('wallet', 'userVouchers', 'tierBenefits'));
    }

    public function storeTopup(Request $request)
    {
        // Check if custom amount or preset amount is provided
        $amount = $request->input('amount') ?? $request->input('custom_amount');
        
        $request->validate([
            'amount' => 'nullable|numeric|min:10000|max:50000000',
            'custom_amount' => 'nullable|numeric|min:10000|max:50000000',
            'voucher_id' => 'nullable|exists:user_vouchers,id',
        ]);

        // Verify that either preset or custom amount is provided
        if (!$amount) {
            return back()->withErrors(['amount' => 'Pilih atau masukkan jumlah top-up'])->withInput();
        }

        $user = Auth::user();
        $wallet = $user->wallet()->first() ?? Wallet::create(['user_id' => $user->id]);

        $finalAmount = $amount;
        $discount = 0;
        $voucherUsed = null;
        $promoUsed = null;

        // Process voucher if provided (user-owned voucher)
        if ($request->has('voucher_id') && $request->voucher_id) {
            $userVoucher = $user->userVouchers()
                ->where('id', $request->voucher_id)
                ->whereNull('used_at')
                ->where('expired_at', '>', now())
                ->first();

            if (!$userVoucher) {
                return back()->withErrors(['voucher_id' => 'Voucher tidak valid atau sudah kadaluarsa'])->withInput();
            }

            // Calculate discount
            $discount = $userVoucher->promo->calculateDiscount($amount);
            $finalAmount = $amount - $discount;
            $voucherUsed = $userVoucher;
        }

        // Process direct promo (promo_id) if provided (global promo code)
        if ($request->has('promo_id') && $request->promo_id) {
            $promo = \App\Models\Promo::find($request->promo_id);
            if (!$promo || !$promo->isValid() || !$promo->canBeUsed()) {
                return back()->withErrors(['voucher_id' => 'Promo tidak valid atau tidak dapat digunakan'])->withInput();
            }

            // Calculate discount
            $discount = $promo->calculateDiscount($amount);
            $finalAmount = $amount - $discount;
            $promoUsed = $promo;
        }

        // Create pending transaction
        $desc = 'Top-up wallet via payment gateway';
        if ($voucherUsed) {
            $desc .= ' (dengan voucher: ' . $voucherUsed->voucher_code . ')';
        }
        if ($promoUsed) {
            $desc .= ' (promo: ' . $promoUsed->code . ')';
        }

        // Keep original amount marker in description so webhooks can compute points based on original
        $desc .= ' (original_amount:' . intval($amount) . ')';

        // Apply loyalty tier benefits (discount/cashback)
        $loyaltyDiscountAmount = 0;
        $loyaltyCashbackAmount = 0;
        $loyaltyDiscountPercent = 0;
        $loyaltyCashbackPercent = 0;

        if ($user->loyaltyPoints) {
            $benefits = $user->loyaltyPoints->getTierBenefits();
            $loyaltyDiscountPercent = $benefits['discount'] ?? 0;
            $loyaltyCashbackPercent = $benefits['cashback'] ?? 0;

            if ($loyaltyDiscountPercent > 0) {
                $loyaltyDiscountAmount = round(($finalAmount * $loyaltyDiscountPercent) / 100);
                $finalAmount = max(0, $finalAmount - $loyaltyDiscountAmount);
                $desc .= ' (loyalty discount: ' . $loyaltyDiscountPercent . '%)';
            }

            if ($loyaltyCashbackPercent > 0) {
                $loyaltyCashbackAmount = round(($finalAmount * $loyaltyCashbackPercent) / 100);
                if ($loyaltyCashbackAmount > 0) {
                    $desc .= ' (loyalty cashback: ' . $loyaltyCashbackPercent . '%)';
                }
            }
        }

        // NOTE: store the final credited amount in transaction->amount. Keep original amount in session for loyalty points calculation
        $transaction = WalletTransaction::create([
            'user_id' => $user->id,
            'type' => 'topup',
            'amount' => $finalAmount,
            'balance_before' => $wallet->balance,
            'balance_after' => $wallet->balance + $finalAmount,
            'description' => $desc,
            'payment_method' => 'xendit',
            'status' => 'pending',
        ]);

        // Store transaction info in session
        session([
            'pending_topup_transaction' => $transaction->id,
            'original_topup_amount' => $amount,
            'voucher_id' => $voucherUsed?->id,
            'promo_id' => $promoUsed?->id,
            'discount_amount' => $discount,
            'loyalty_discount_amount' => $loyaltyDiscountAmount,
            'loyalty_cashback_amount' => $loyaltyCashbackAmount,
            'loyalty_discount_percent' => $loyaltyDiscountPercent,
            'loyalty_cashback_percent' => $loyaltyCashbackPercent,
        ]);

        // Create invoice with Xendit (using final amount after discount)
        $result = $this->xenditService->createTopupInvoice($user, $finalAmount);

        if (!$result['success']) {
            $transaction->update(['status' => 'failed']);
            session()->forget(['pending_topup_transaction', 'voucher_id', 'discount_amount']);
            return back()->withErrors(['error' => $result['message']])->withInput();
        }

        // Store invoice info in transaction
        $transaction->update([
            'payment_reference' => $result['invoice_id'],
            'external_id' => $result['external_id'],
        ]);

        // Redirect to Xendit payment URL
        return redirect($result['invoice_url']);
    }

    public function paymentSuccess(Request $request)
    {
        $transactionId = session('pending_topup_transaction');
        $voucherId = session('voucher_id');

        if (!$transactionId) {
            return redirect()->route('wallet.history')->with('error', 'Transaksi tidak ditemukan');
        }

        $transaction = WalletTransaction::findOrFail($transactionId);
        $user = Auth::user();

        // Verify this transaction belongs to current user
        if ($transaction->user_id !== $user->id) {
            return redirect()->route('wallet.history')->with('error', 'Akses tidak diizinkan');
        }

        // Update transaction status to completed
        $transaction->update(['status' => 'completed']);

        // Add balance to wallet without creating new transaction
        $wallet = $user->wallet;
        $wallet->addBalanceWithoutTransaction($transaction->amount);

        // Mark voucher as used if it was applied
        if ($voucherId) {
            $userVoucher = $user->userVouchers()->find($voucherId);
            if ($userVoucher && !$userVoucher->isUsed()) {
                $userVoucher->markAsUsed();
            }
        }

        // If promo_id was applied directly (global promo code), increment usage and apply cashback if any
        $promoId = session('promo_id');
        if ($promoId) {
            $promo = \App\Models\Promo::find($promoId);
            if ($promo) {
                // Increment usage
                $promo->incrementUsage();

                // If benefit is cashback, credit cashback amount
                $benefit = $promo->benefit_type ?? 'discount';
                if ($benefit === 'cashback') {
                    $cashback = 0;
                    if ($promo->discount_type === 'fixed') {
                        $cashback = min($promo->discount_value, $transaction->amount);
                    } else {
                        $cashback = ($transaction->amount * $promo->discount_value) / 100;
                    }

                    if ($cashback > 0) {
                        // Add cashback as separate wallet transaction and credit
                        $wallet->addBalanceWithoutTransaction($cashback);
                        WalletTransaction::create([
                            'user_id' => $user->id,
                            'type' => 'cashback',
                            'amount' => $cashback,
                            'balance_before' => $wallet->balance - $cashback,
                            'balance_after' => $wallet->balance,
                            'description' => 'Cashback promo: ' . $promo->code,
                            'payment_method' => 'system',
                            'status' => 'completed',
                        ]);
                    }
                }
            }
        }

        // Add loyalty points on successful topup
        // Apply loyalty cashback if stored in session
        $loyaltyCashbackAmount = session('loyalty_cashback_amount', 0);
        if ($loyaltyCashbackAmount && $loyaltyCashbackAmount > 0) {
            $wallet->addBalanceWithoutTransaction($loyaltyCashbackAmount);
            WalletTransaction::create([
                'user_id' => $user->id,
                'type' => 'cashback',
                'amount' => $loyaltyCashbackAmount,
                'balance_before' => $wallet->balance - $loyaltyCashbackAmount,
                'balance_after' => $wallet->balance,
                'description' => 'Cashback loyalty',
                'payment_method' => 'system',
                'status' => 'completed',
            ]);
        }

        // Add loyalty points on successful topup (try to use original amount if available)
        $loyaltyPoints = $user->loyaltyPoints ?? LoyaltyPoint::create([
            'user_id' => $user->id,
            'total_points' => 0,
            'earned_points' => 0,
            'redeemed_points' => 0,
            'current_tier' => 'Bronze',
        ]);

        $originalAmount = session('original_topup_amount');
        if (!$originalAmount) {
            // try to parse from description
            $desc = $transaction->description ?? '';
            if (preg_match('/original_amount:(\d+)/', $desc, $m)) {
                $originalAmount = intval($m[1]);
            }
        }

        $pointsBasis = $originalAmount ?: $transaction->amount;
        $pointsEarned = intval($pointsBasis / 100);
        $loyaltyPoints->addPoints($pointsEarned, 'Bonus poin dari top-up wallet');

        // Update current tier
        $loyaltyPoints->update(['current_tier' => $loyaltyPoints->getTierName()]);

        // Clear session
        session()->forget(['pending_topup_transaction', 'voucher_id', 'promo_id', 'discount_amount', 'original_topup_amount', 'loyalty_discount_amount', 'loyalty_cashback_amount', 'loyalty_discount_percent', 'loyalty_cashback_percent']);

        $successMessage = 'Top-up berhasil! Saldo wallet Anda telah ditambahkan dan Anda mendapat ' . $pointsEarned . ' poin loyalitas!';

        if ($voucherId) {
            $successMessage .= ' Voucher Anda juga telah digunakan.';
        }

        return redirect()->route('wallet.history')->with('success', $successMessage);
    }

    public function paymentFailed(Request $request)
    {
        $transactionId = session('pending_topup_transaction');

        if ($transactionId) {
            $transaction = WalletTransaction::find($transactionId);
            if ($transaction) {
                $transaction->update(['status' => 'failed']);
            }
            session()->forget('pending_topup_transaction');
        }

        return redirect()->route('wallet.topup')->with('error', 'Pembayaran gagal. Silakan coba lagi.');
    }

    public function handleXenditCallback(Request $request)
    {
        \Log::info('Xendit Callback Received', $request->all());

        // Verify callback token
        $callbackToken = $request->header('X-Callback-Token');
        if (!$this->xenditService->verifyCallback($callbackToken)) {
            \Log::warning('Invalid Xendit Callback Token');
            return response()->json(['error' => 'Invalid callback token'], 401);
        }

        $data = $request->json();
        
        // Handle invoice notification
        if ($data['status'] === 'PAID' && isset($data['external_id'])) {
            // Find transaction by external_id
            $transaction = WalletTransaction::where('external_id', $data['external_id'])->first();
            
            if ($transaction && $transaction->status !== 'completed') {
                $transaction->update([
                    'status' => 'completed',
                    'payment_reference' => $data['id'],
                ]);

                // Add balance to wallet without creating new transaction
                $wallet = $transaction->user->wallet;
                $wallet->addBalanceWithoutTransaction($transaction->amount);

                // Try to find and mark voucher as used (if any)
                // Prefer exact voucher code in description
                $desc = $transaction->description ?? '';
                preg_match('/voucher:\s*([A-Z0-9\-]+)/i', $desc, $m);
                if (!empty($m[1])) {
                    $code = $m[1];
                    $userVoucher = $transaction->user->userVouchers()->where('voucher_code', $code)->first();
                    if ($userVoucher && !$userVoucher->isUsed()) {
                        $userVoucher->markAsUsed();
                    }
                } else {
                    // fallback: mark first active voucher as used
                    $userVouchers = $transaction->user->userVouchers()
                        ->whereNull('used_at')
                        ->where('expired_at', '>', now())
                        ->first();

                    if ($userVouchers) {
                        $userVouchers->markAsUsed();
                    }
                }

                // Check for promo code in description and apply promo usage/cashback
                preg_match('/promo:\s*([A-Z0-9\-]+)/i', $desc, $pm);
                if (!empty($pm[1])) {
                    $code = $pm[1];
                    $promo = \App\Models\Promo::where('code', $code)->first();
                    if ($promo) {
                        $promo->incrementUsage();

                        $benefit = $promo->benefit_type ?? 'discount';
                        if ($benefit === 'cashback') {
                            $cashback = 0;
                            if ($promo->discount_type === 'fixed') {
                                $cashback = min($promo->discount_value, $transaction->amount);
                            } else {
                                $cashback = ($transaction->amount * $promo->discount_value) / 100;
                            }

                            if ($cashback > 0) {
                                $wallet->addBalanceWithoutTransaction($cashback);
                                WalletTransaction::create([
                                    'user_id' => $transaction->user_id,
                                    'type' => 'cashback',
                                    'amount' => $cashback,
                                    'balance_before' => $wallet->balance - $cashback,
                                    'balance_after' => $wallet->balance,
                                    'description' => 'Cashback promo: ' . $promo->code,
                                    'payment_method' => 'system',
                                    'status' => 'completed',
                                ]);
                            }
                        }
                    }
                }

                // Add loyalty points

                // Loyalty: compute and add cashback (if tier gives cashback), and award points
                $loyaltyPoints = $transaction->user->loyaltyPoints ?? LoyaltyPoint::create([
                    'user_id' => $transaction->user_id,
                    'total_points' => 0,
                    'earned_points' => 0,
                    'redeemed_points' => 0,
                    'current_tier' => 'Bronze',
                ]);

                // Loyalty cashback based on final credited amount (transaction->amount)
                $tierBenefits = $loyaltyPoints->getTierBenefits();
                $loyaltyCashbackPercent = $tierBenefits['cashback'] ?? 0;
                if ($loyaltyCashbackPercent > 0) {
                    $loyaltyCashback = round(($transaction->amount * $loyaltyCashbackPercent) / 100);
                    if ($loyaltyCashback > 0) {
                        $wallet->addBalanceWithoutTransaction($loyaltyCashback);
                        WalletTransaction::create([
                            'user_id' => $transaction->user_id,
                            'type' => 'cashback',
                            'amount' => $loyaltyCashback,
                            'balance_before' => $wallet->balance - $loyaltyCashback,
                            'balance_after' => $wallet->balance,
                            'description' => 'Cashback loyalty',
                            'payment_method' => 'system',
                            'status' => 'completed',
                        ]);
                    }
                }

                // Calculate points: prefer original amount if present in description
                $originalAmount = null;
                $desc = $transaction->description ?? '';
                if (preg_match('/original_amount:(\d+)/', $desc, $m)) {
                    $originalAmount = intval($m[1]);
                }

                $pointsBasis = $originalAmount ?: $transaction->amount;
                $pointsEarned = intval($pointsBasis / 100);
                $loyaltyPoints->addPoints($pointsEarned, 'Bonus poin dari top-up wallet');
                $loyaltyPoints->update(['current_tier' => $loyaltyPoints->getTierName()]);

                \Log::info('Wallet Topup Completed via Callback', [
                    'user_id' => $transaction->user_id,
                    'amount' => $transaction->amount,
                    'points_earned' => $pointsEarned,
                    'invoice_id' => $data['id'],
                ]);
            }
        }

        return response()->json(['success' => true]);
    }

    public function history()
    {
        $user = Auth::user();
        // Refresh wallet data from database
        $wallet = $user->wallet()->first() ?? Wallet::create(['user_id' => $user->id]);
        $transactions = $wallet->transactions()->latest()->paginate(10);

        return view('wallet.history', compact('wallet', 'transactions'));
    }

    public function getBalance()
    {
        $user = Auth::user();
        $wallet = $user->wallet()->first() ?? Wallet::create(['user_id' => $user->id]);

        return response()->json([
            'balance' => $wallet->balance,
            'formatted_balance' => $wallet->formatted_balance,
        ]);
    }
}
