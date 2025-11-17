<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use App\Models\LoyaltyPoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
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

        return redirect(route('dashboard'))->with('success', 'Akun berhasil dibuat!');
    }
}
