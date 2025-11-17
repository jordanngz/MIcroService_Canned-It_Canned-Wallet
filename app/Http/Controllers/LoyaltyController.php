<?php

namespace App\Http\Controllers;

use App\Models\LoyaltyPoint;
use App\Models\LoyaltyTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoyaltyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $loyaltyPoints = $user->loyaltyPoints ?? LoyaltyPoint::create([
            'user_id' => $user->id,
            'total_points' => 0,
            'earned_points' => 0,
            'redeemed_points' => 0,
            'current_tier' => 'Bronze',
        ]);

        $transactions = $loyaltyPoints->transactions()->latest()->paginate(10);
        $tierBenefits = $loyaltyPoints->getTierBenefits();

        return view('loyalty.index', compact('loyaltyPoints', 'transactions', 'tierBenefits'));
    }

    public function redeem(Request $request)
    {
        $request->validate([
            'points' => 'required|numeric|min:100',
        ]);

        $user = Auth::user();
        try {
            \DB::beginTransaction();

            // Lock the loyalty row
            $loyalty = LoyaltyPoint::where('user_id', $user->id)->lockForUpdate()->first();

            if (!$loyalty) {
                \DB::rollBack();
                return back()->with('error', 'Anda belum memiliki poin loyalitas');
            }

            $points = (int) $request->points;

            if (($loyalty->total_points ?? 0) < $points) {
                \DB::rollBack();
                return back()->with('error', 'Poin tidak cukup untuk ditukar');
            }

            $balanceBefore = $loyalty->total_points;
            $loyalty->total_points = $loyalty->total_points - $points;
            $loyalty->redeemed_points = ($loyalty->redeemed_points ?? 0) + $points;
            $loyalty->save();

            // Create transaction record
            LoyaltyTransaction::create([
                'loyalty_point_id' => $loyalty->id,
                'type' => 'redeem',
                'points' => $points,
                'description' => 'Tukar poin dengan rewards',
                'balance_before' => $balanceBefore,
                'balance_after' => $loyalty->total_points,
            ]);

            \DB::commit();

            return back()->with('success', 'Poin berhasil ditukar!');
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Error redeeming points: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Terjadi kesalahan saat menukar poin. Silakan coba lagi.');
        }
    }
}
