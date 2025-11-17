# 🚀 Canned Wallet - Quick Start & Setup Guide

## 📋 Table of Contents
1. [Prerequisites](#prerequisites)
2. [Installation Steps](#installation-steps)
3. [Database Setup](#database-setup)
4. [Configuration](#configuration)
5. [Testing the System](#testing-the-system)
6. [Troubleshooting](#troubleshooting)

---

## ✅ Prerequisites

Sebelum mulai, pastikan Anda memiliki:
- PHP 8.2+ (sudah terinstall)
- MySQL 5.7+ running di port 3307
- Composer (sudah ada)
- Node.js & npm (untuk asset compilation)
- Postman atau tool testing API (optional)

---

## 📦 Installation Steps

### Step 1: Navigate ke Project Directory
```bash
cd "c:\Users\BRAVO\Documents\Kuliah semster 5\tubes ae\tubes ae\canned-wallet"
```

### Step 2: Install PHP Dependencies
```bash
composer install
```

### Step 3: Install Frontend Dependencies
```bash
npm install
```

### Step 4: Generate App Key (jika belum ada)
```bash
php artisan key:generate
```

### Step 5: Run Migrations
```bash
php artisan migrate
```

Ini akan create:
- `loyalty_points` table
- `loyalty_transactions` table
- `promos` table
- `user_vouchers` table
- `wallets` & `wallet_transactions` tables (jika belum ada, shared dari KELOMPOK6)

### Step 6: Seed Database
```bash
php artisan db:seed
```

Ini akan populate:
- 6 sample promos (WELCOME10, PAYDAY50, LOYAL15, JUMBO25, REFER20, FLASH5)
- Test user (test@example.com, password: password)

### Step 7: Build Frontend Assets
```bash
npm run build
```

Atau untuk development dengan watch:
```bash
npm run dev
```

### Step 8: Start Development Server
```bash
php artisan serve
```

Server akan start di: **http://localhost:8000**

---

## 💾 Database Setup

### Database Configuration

Pastikan `.env` file dikonfigurasi dengan benar:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=produk_kaleng
DB_USERNAME=root
DB_PASSWORD=
```

### Shared Database Consideration

⚠️ **IMPORTANT**: Database `produk_kaleng` adalah **shared** dengan KELOMPOK6. 

**Tabel yang sudah ada di KELOMPOK6:**
- `users`
- `wallets` (1-to-1 relationship)
- `wallet_transactions` (1-to-many relationship)

**Tabel baru di Canned Wallet:**
- `loyalty_points` (1-to-1 relationship)
- `loyalty_transactions` (1-to-many relationship)
- `promos` (master data untuk promosi)
- `user_vouchers` (user's claimed vouchers)

### Migration Strategy

Migrations di canned-wallet dirancang untuk:
1. ✅ Check jika tabel sudah exist sebelum create
2. ✅ Use `firstOrCreate` untuk prevent duplicate inserts
3. ✅ Compatible dengan tabel yang sudah ada dari KELOMPOK6

---

## ⚙️ Configuration

### Google OAuth Setup (Required)

1. **Get Google OAuth Credentials**
   - Go to [Google Cloud Console](https://console.cloud.google.com)
   - Create new OAuth 2.0 credentials
   - Get `Client ID` dan `Client Secret`

2. **Update `.env` file**
   ```env
   GOOGLE_CLIENT_ID=your_client_id_here
   GOOGLE_CLIENT_SECRET=your_client_secret_here
   GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
   ```

### Xendit Payment Integration (Required)

1. **Get Xendit API Keys**
   - Go to [Xendit Dashboard](https://dashboard.xendit.co)
   - Get Development API keys from API Keys section

2. **Update `.env` file**
   ```env
   XENDIT_SECRET_KEY=xnd_development_xxxxx
   XENDIT_PUBLIC_KEY=xnd_public_development_xxxxx
   XENDIT_CALLBACK_TOKEN=your_webhook_token
   XENDIT_IS_PRODUCTION=false
   ```

### Email Configuration (Optional)

Untuk testing emails locally:
```env
MAIL_DRIVER=log
# atau gunakan mailtrap.io untuk development
```

---

## 🧪 Testing the System

### Test 1: Authentication Flow

#### Register (Email/Password)
```
1. Go to http://localhost:8000/register
2. Fill form:
   - Name: "John Doe"
   - Email: "john@example.com"
   - Password: "password123"
   - Confirm: "password123"
3. Click "Register"
✅ Should redirect to dashboard dengan auto-created wallet & loyalty account
```

#### Login (Email/Password)
```
1. Go to http://localhost:8000/login
2. Fill form:
   - Email: "john@example.com"
   - Password: "password123"
3. Click "Login"
✅ Should login successfully
```

#### Login with Google OAuth
```
1. Go to http://localhost:8000/login
2. Click "Login with Google"
3. Complete Google authentication
✅ Should create/login user with Google profile data
```

### Test 2: Promo & Voucher System

#### View Available Promos
```
1. After login, click "Navbar → Promo"
2. See list of 6 sample promos
✅ Should show:
   - WELCOME10 (10% discount)
   - PAYDAY50 (Rp 50.000 discount)
   - LOYAL15 (15% discount)
   - JUMBO25 (Rp 100.000 discount)
   - REFER20 (20% discount)
   - FLASH5 (5% discount)
```

#### Claim Promo (Get Voucher Code)
```
1. On promo list, click "Ambil Voucher" button
2. See success modal with voucher code (e.g., "ABC12345")
✅ Voucher code should be:
   - 8 random characters
   - Unique per user per promo
   - Copyable to clipboard
```

#### View My Vouchers
```
1. After claiming promo, click "Navbar → Voucher"
2. See 3 tabs: Active / Used / Expired
✅ Should show:
   - Active vouchers (with copy button)
   - Used vouchers (marked as used)
   - Expired vouchers (grayed out)
```

### Test 3: Wallet Top-Up with Voucher

#### Simple Top-Up (No Voucher)
```
1. Click "Navbar → Top Up"
2. Select nominal: "Rp 500.000" (click preset button)
3. See real-time calculation:
   - Nominal Top-Up: Rp 500.000
   - Total Pembayaran: Rp 500.000
   - Saldo Setelah: Rp X (current + 500.000)
4. Click "Lanjut ke Pembayaran"
5. Redirected to Xendit payment page
✅ Xendit should show invoice for Rp 500.000
```

#### Top-Up with Voucher (Fixed Discount)
```
1. Click "Navbar → Top Up"
2. Select nominal: "Rp 500.000"
3. Select voucher: "PAYDAY50" (Rp 50.000 discount)
4. Real-time calculation shows:
   - Nominal Top-Up: Rp 500.000
   - Diskon Voucher: - Rp 50.000
   - Total Pembayaran: Rp 450.000
   - Saldo Setelah: Rp Y (current + 450.000)
✅ Calculation should be correct
```

#### Top-Up with Voucher (Percentage Discount)
```
1. Click "Navbar → Top Up"
2. Select nominal: "Rp 500.000"
3. Select voucher: "WELCOME10" (10% discount = Rp 50.000)
4. Real-time calculation shows:
   - Nominal Top-Up: Rp 500.000
   - Diskon Voucher: - Rp 50.000
   - Total Pembayaran: Rp 450.000
   - Saldo Setelah: Rp Z (current + 450.000)
✅ Percentage calculation correct
```

### Test 4: Loyalty Points System

#### Earn Points on Top-Up
```
1. Complete top-up payment (Rp 500.000)
2. Payment success → redirect to wallet history
3. Click "Navbar → Loyalty"
4. See loyalty dashboard:
   - Total Points earned: 500 (500.000 / 1.000)
   - Current Tier: Bronze (if first topup)
   - Recent transactions showing point earning
✅ Points should calculate from ORIGINAL amount (pre-discount)
   Even if paid Rp 450.000, should get 500 points
```

#### Tier Progression
```
1. View loyalty page
2. See tier card showing:
   - Current tier: Bronze (0-4.999 points)
3. After earning 5.000+ points → tier becomes Silver
4. Benefits at each tier:
   - Bronze: No extra benefits
   - Silver: 4% cashback
   - Gold: 6% cashback
   - Platinum: Priority support
   - Diamond: Maximum benefits
✅ Tier should auto-update
```

### Test 5: Transaction History

#### Wallet History
```
1. Click "Navbar → Top Up" → "History" (or direct link)
2. See transaction table with:
   - Date & time
   - Transaction ID
   - Amount topup
   - Discount applied (if any)
   - Final amount paid
   - Payment method
   - Status (Pending/Completed/Failed)
✅ All transactions should show with correct calculations
```

#### Loyalty History
```
1. Click "Navbar → Loyalty"
2. Scroll down to "Recent Transactions"
3. See history of:
   - Points earned
   - Points redeemed
   - Date & time
   - Reason (e.g., "Top-up wallet", "Redeem reward")
✅ Should track all loyalty activities
```

---

## 🐛 Troubleshooting

### Issue: Database Connection Error

**Error:** `SQLSTATE[HY000]: General error: 2006 MySQL server has gone away`

**Solution:**
1. Verify MySQL running di port 3307
2. Check credentials di `.env`
3. Restart MySQL service
4. Try: `php artisan migrate --fresh --seed` (if development only)

---

### Issue: Google OAuth Redirect Error

**Error:** `Invalid redirect_uri parameter`

**Solution:**
1. Go to Google Cloud Console
2. Edit OAuth consent screen → Authorized redirect URIs
3. Add: `http://localhost:8000/auth/google/callback`
4. Update `.env` GOOGLE_REDIRECT_URI to match exactly

---

### Issue: Voucher Code Not Showing

**Error:** Voucher claimed tapi tidak muncul di dropdown topup

**Solution:**
1. Refresh page browser (F5)
2. Check database: `SELECT * FROM user_vouchers WHERE user_id = X`
3. Verify voucher `used_at` is NULL dan `expired_at` > now()
4. Clear Laravel cache: `php artisan cache:clear`

---

### Issue: Xendit Payment Not Processing

**Error:** Xendit invoice created tapi callback not received

**Solution:**
1. Verify XENDIT_CALLBACK_TOKEN di `.env`
2. Ensure webhook URL registered di Xendit dashboard
3. Check Xendit logs for callback failures
4. For development, use Xendit sandbox environment

---

### Issue: Duplicate Entry Error

**Error:** `Duplicate entry 'WELCOME10' for key 'promos_code_unique'`

**Solution:**
- Database already has this data (shared dengan KELOMPOK6)
- Migration/Seeder designed to use `firstOrCreate` to prevent this
- If still occurs, check database directly and clean duplicates

---

### Issue: Wallet Not Created on Registration

**Error:** After register, user has no wallet

**Solution:**
1. Middleware `EnsureUserWalletExists` should auto-create wallet
2. Verify middleware registered di `bootstrap/app.php`
3. Check `users` table - user should exist
4. Manually create wallet:
   ```bash
   php artisan tinker
   >>> $user = \App\Models\User::find(1);
   >>> \App\Models\Wallet::create(['user_id' => $user->id, 'balance' => 0]);
   >>> exit
   ```

---

## 📊 Database Queries untuk Testing

### Check User Wallets
```php
// Via tinker
php artisan tinker

// List all users with wallets
>>> \App\Models\User::with('wallet')->get();

// Get specific user's wallet
>>> $user = \App\Models\User::find(1);
>>> $user->wallet;
```

### Check Promos
```php
>>> \App\Models\Promo::all();
>>> \App\Models\Promo::active()->get();
```

### Check User Vouchers
```php
>>> $user = \App\Models\User::find(1);
>>> $user->userVouchers()->get();
>>> $user->userVouchers()->whereNull('used_at')->get(); // Active only
```

### Check Loyalty Points
```php
>>> $user = \App\Models\User::find(1);
>>> $user->loyaltyPoints;
```

---

## 🔄 Reset & Cleanup

### Full Reset (Development Only)
```bash
# Delete all data and recreate
php artisan migrate:fresh --seed

# Or
php artisan migrate:reset
php artisan migrate
php artisan db:seed
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:cache
```

### Reset User's Wallet
```php
php artisan tinker
>>> $user = \App\Models\User::find(1);
>>> $user->wallet->update(['balance' => 0, 'total_topup' => 0, 'total_spent' => 0]);
>>> exit
```

---

## ✨ Features Checklist

### Authentication
- [x] Email/Password registration
- [x] Email/Password login
- [x] Google OAuth login
- [x] Auto wallet creation on register
- [x] Auto loyalty account creation on register

### Wallet Management
- [x] View balance
- [x] Top-up with preset amounts
- [x] Top-up with custom amount
- [x] Transaction history
- [x] Real-time balance update

### Voucher & Promo System
- [x] View all active promos
- [x] Claim promo → get unique voucher code
- [x] View my vouchers (Active/Used/Expired)
- [x] Copy voucher code
- [x] Use voucher in top-up form
- [x] Real-time discount calculation
- [x] Fixed & percentage discounts

### Loyalty Points
- [x] Auto-earn points on top-up (1 point per Rp 1.000)
- [x] 5-tier system (Bronze/Silver/Gold/Platinum/Diamond)
- [x] Tier-based benefits (cashback %)
- [x] View tier status
- [x] View loyalty history
- [x] Auto tier upgrade

### Payment Integration
- [x] Xendit invoice creation
- [x] Payment processing
- [x] Webhook callback handling
- [x] Transaction status tracking

### UI/UX
- [x] Responsive design (mobile-friendly)
- [x] Modern Bootstrap 5 styling
- [x] Real-time calculations
- [x] Copy-to-clipboard functionality
- [x] Toast notifications
- [x] Modal dialogs

---

## 🚀 Next Steps

1. **Test all features** using above Testing Guide
2. **Configure production environment** (.env.production)
3. **Setup email notifications** (optional)
4. **Deploy to server** when ready
5. **Monitor Xendit transactions** in dashboard

---

## 📞 Support

Jika ada masalah:
1. Check **Troubleshooting** section di atas
2. Review **VOUCHER_PROMO_DOCUMENTATION.md** untuk detail teknis
3. Check **IMPLEMENTATION_SUMMARY.md** untuk overview fitur
4. View **README.md** untuk project overview

---

**Last Updated**: November 17, 2025  
**Status**: ✅ Production Ready  
**Version**: 1.0
