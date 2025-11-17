<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\LoyaltyController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Welcome page
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Register
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    // Google OAuth
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback']);
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Protected routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    // Wallet
    Route::prefix('wallet')->name('wallet.')->group(function () {
        Route::get('/topup', [WalletController::class, 'topup'])->name('topup');
        Route::post('/topup', [WalletController::class, 'storeTopup'])->name('topup.store');
        Route::get('/history', [WalletController::class, 'history'])->name('history');
        Route::get('/balance', [WalletController::class, 'getBalance'])->name('balance');
        Route::get('/success', [WalletController::class, 'paymentSuccess'])->name('success');
        Route::get('/failed', [WalletController::class, 'paymentFailed'])->name('failed');
    });

    // Loyalty
    Route::prefix('loyalty')->name('loyalty.')->group(function () {
        Route::get('/', [LoyaltyController::class, 'index'])->name('index');
        Route::post('/redeem', [LoyaltyController::class, 'redeem'])->name('redeem');
    });

    // Promo
    Route::prefix('promo')->name('promo.')->group(function () {
        Route::get('/', [PromoController::class, 'index'])->name('index');
        Route::get('/search', [PromoController::class, 'search'])->name('search');
        Route::get('/{promo}', [PromoController::class, 'show'])->name('show');
        Route::post('/{promo}/claim', [PromoController::class, 'claim'])->name('claim');
    });

    // Voucher
    Route::prefix('voucher')->name('voucher.')->group(function () {
        Route::get('/available', [VoucherController::class, 'getAvailable'])->name('available');
    Route::post('/validate', [VoucherController::class, 'validateVoucher'])->name('validate');
        Route::get('/', [VoucherController::class, 'index'])->name('index');
    });

    // History (page + data)
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/history/data', [HistoryController::class, 'data'])->name('history.data');
});

// Xendit webhook (no auth needed)
Route::post('/webhook/xendit', [WalletController::class, 'handleXenditCallback'])->name('xendit.webhook');
