<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\UserVoucher;
use App\Models\LoyaltyTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\LoyaltyPoint;

class PromoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display list of all active promos
     */
    public function index()
    {
        // Only include promos that are active and still available (max_usage == 0 means unlimited)
        $promos = Promo::active()
            ->where(function ($q) {
                $q->where('max_usage', 0)
                  ->orWhereColumn('usage_count', '<', 'max_usage');
            })
            ->latest()
            ->paginate(12);

        $userVouchers = Auth::user()->userVouchers()->pluck('promo_id')->toArray();

        $currentPoints = 0;
        $lp = Auth::user()->loyaltyPoints;
        if ($lp) {
            $currentPoints = $lp->total_points ?? 0;
        }

        return view('promo.index', compact('promos', 'userVouchers', 'currentPoints'));
    }

    /**
     * Get single promo detail
     */
    public function show(Promo $promo)
    {
        if (!$promo->isValid()) {
            return redirect()->route('promo.index')->with('error', 'Promo tidak tersedia');
        }

        $userHasVoucher = Auth::user()->userVouchers()
            ->where('promo_id', $promo->id)
            ->whereNull('used_at')
            ->exists();

        return view('promo.show', compact('promo', 'userHasVoucher'));
    }

    /**
     * Claim promo and generate voucher code
     */
    public function claim(Request $request, Promo $promo)
    {
        $user = Auth::user();

        // Validate promo
        if (!$promo->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'Promo tidak tersedia atau sudah berakhir'
            ], 400);
        }

        if (!$promo->canBeUsed()) {
            return response()->json([
                'success' => false,
                'message' => 'Kuota promo sudah habis'
            ], 400);
        }

        // Check if user already has active voucher for this promo
        $existingVoucher = $user->userVouchers()
            ->where('promo_id', $promo->id)
            ->whereNull('used_at')
            ->exists();

        if ($existingVoucher) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah memiliki voucher aktif untuk promo ini.'
            ], 400);
        }

        // Use DB transaction to make claiming atomic (points redeem + voucher creation + usage increment)
        try {
            \DB::beginTransaction();

            // If promo requires loyalty points (field may be nullable)
            // Allow override from request (e.g., claim using a custom points amount like 3000)
            $requiredPoints = (int) ($request->input('points', $promo->required_points ?? 0));

            if ($requiredPoints > 0) {
                // Obtain a row lock for the loyalty record to avoid race conditions
                $loyalty = LoyaltyPoint::where('user_id', $user->id)->lockForUpdate()->first();

                if (!$loyalty) {
                    // create then re-lock
                    $loyalty = LoyaltyPoint::create([
                        'user_id' => $user->id,
                        'total_points' => 0,
                        'earned_points' => 0,
                        'redeemed_points' => 0,
                        'current_tier' => 'Bronze',
                    ]);
                    // re-query with lock
                    $loyalty = LoyaltyPoint::where('user_id', $user->id)->lockForUpdate()->first();
                }

                $currentPoints = $loyalty->total_points ?? 0;

                if ($currentPoints < $requiredPoints) {
                    \DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'code' => 'insufficient_points',
                        'message' => 'Poin loyalty Anda tidak mencukupi untuk klaim promo ini.',
                        'required_points' => $requiredPoints,
                        'current_points' => $currentPoints,
                    ], 400);
                }

                // Apply point deduction manually inside the DB transaction and record a LoyaltyTransaction
                $balanceBefore = $loyalty->total_points;
                $loyalty->total_points = $loyalty->total_points - $requiredPoints;
                $loyalty->redeemed_points = ($loyalty->redeemed_points ?? 0) + $requiredPoints;
                $loyalty->save();

                // create explicit transaction record so we have a single source of truth
                LoyaltyTransaction::create([
                    'loyalty_point_id' => $loyalty->id,
                    'type' => 'redeem',
                    'points' => $requiredPoints,
                    'description' => 'Redeem points for promo '.$promo->code,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $loyalty->total_points,
                ]);
            }

            // Re-check promo availability inside transaction to avoid race
            if (!$promo->canBeUsed()) {
                \DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Kuota promo sudah habis'
                ], 400);
            }

            // Generate unique voucher code and prefix with user id
            $voucherCode = $this->generateVoucherCode($promo->id, $user->id);

            // Create user voucher
            $userVoucher = UserVoucher::create([
                'user_id' => $user->id,
                'promo_id' => $promo->id,
                'voucher_code' => $voucherCode,
                'expired_at' => $promo->end_date,
            ]);

            // Increment promo usage
            $promo->incrementUsage();

            \DB::commit();

            // return remaining points if available
            $remainingPoints = null;
            if (isset($loyalty)) {
                $remainingPoints = $loyalty->total_points;
            }

            return response()->json([
                'success' => true,
                'message' => 'Voucher berhasil diklaim!',
                'voucher' => [
                    'id' => $userVoucher->id,
                    'code' => $voucherCode,
                    'promo_name' => $promo->name,
                    'discount' => $promo->getFormattedDiscount(),
                ],
                'current_points' => $remainingPoints,
            ]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Error claiming promo: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengklaim promo. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * Generate unique voucher code
     */
    private function generateVoucherCode($promoId, $userId = null): string
    {
        // Generate final code with format PROMO-{USERID}-{RANDOM} and ensure uniqueness
        $prefix = 'PROMO-'.($userId ?? '0').'-';
        do {
            $code = strtoupper(Str::random(8));
            $full = $prefix.$code;
            $exists = UserVoucher::where('voucher_code', $full)->exists();
        } while ($exists);

        return $full;
    }

    /**
     * Search promos
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        $promos = Promo::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('code', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->latest()
            ->paginate(12);

        // Also pass the user's claimed promo ids and current points (same as index)
        $userVouchers = [];
        $currentPoints = 0;
        if (auth()->check()) {
            $userVouchers = auth()->user()->userVouchers()->pluck('promo_id')->toArray();
            $lp = auth()->user()->loyaltyPoints;
            if ($lp) $currentPoints = $lp->total_points ?? 0;
        }

        return view('promo.index', compact('promos', 'userVouchers', 'currentPoints'));
    }
}
