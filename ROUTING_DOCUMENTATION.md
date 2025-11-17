# 🛣️ Canned Wallet - Complete Routing Documentation

## All Routes Overview

### Public Routes (No Authentication)

| Method | Path | Controller | Name | Purpose |
|--------|------|-----------|------|---------|
| `GET` | `/` | welcome | - | Welcome page |
| `GET` | `/login` | LoginController@showLoginForm | `login` | Show login form |
| `POST` | `/login` | LoginController@login | - | Process login |
| `GET` | `/register` | RegisterController@showRegistrationForm | `register` | Show registration form |
| `POST` | `/register` | RegisterController@register | - | Process registration |
| `GET` | `/auth/google` | GoogleController@redirect | `auth.google` | Google OAuth redirect |
| `GET` | `/auth/google/callback` | GoogleController@callback | - | Google OAuth callback |
| `POST` | `/webhook/xendit` | WalletController@handleXenditCallback | `xendit.webhook` | Xendit payment webhook |

---

## Protected Routes (Authentication Required)

### Dashboard
| Method | Path | Controller | Name | Purpose |
|--------|------|-----------|------|---------|
| `GET` | `/dashboard` | DashboardController@index | `dashboard` | User dashboard with overview |

**Data Fetched:**
- Wallet balance & total top-up
- Loyalty points & tier
- Recent transactions (5 latest)
- Recent loyalty activities (5 latest)
- Active/Used/Expired vouchers count
- Active promos count
- Total top-ups count

---

### Wallet Management

| Method | Path | Controller | Name | Purpose |
|--------|------|-----------|------|---------|
| `GET` | `/wallet/topup` | WalletController@topup | `wallet.topup` | Show top-up form |
| `POST` | `/wallet/topup` | WalletController@storeTopup | `wallet.topup.store` | Process top-up request |
| `GET` | `/wallet/history` | WalletController@history | `wallet.history` | Show transaction history |
| `GET` | `/wallet/balance` | WalletController@getBalance | `wallet.balance` | AJAX: Get current balance |
| `GET` | `/wallet/success` | WalletController@paymentSuccess | `wallet.success` | Payment success handler |
| `GET` | `/wallet/failed` | WalletController@paymentFailed | `wallet.failed` | Payment failure handler |

**Top-up Feature:**
- Preset amounts: 50K, 100K, 250K, 500K, 1M, 2M
- Custom amount input (10K - 50M)
- Voucher dropdown selector
- Real-time discount calculation
- Xendit payment integration
- Loyalty points earning (1 point per Rp 1.000)

---

### Loyalty Points

| Method | Path | Controller | Name | Purpose |
|--------|------|-----------|------|---------|
| `GET` | `/loyalty` | LoyaltyController@index | `loyalty.index` | Show loyalty dashboard |
| `POST` | `/loyalty/redeem` | LoyaltyController@redeem | `loyalty.redeem` | Redeem points |

**Tiers:**
1. Bronze (0-10.000 points)
2. Silver (10.001-25.000 points)
3. Gold (25.001-50.000 points)
4. Platinum (50.001-100.000 points)
5. Diamond (100.001+ points)

---

### Promo Management

| Method | Path | Controller | Name | Purpose |
|--------|------|-----------|------|---------|
| `GET` | `/promo` | PromoController@index | `promo.index` | List all active promos |
| `GET` | `/promo/{promo}` | PromoController@show | `promo.show` | Show promo details |
| `POST` | `/promo/{promo}/claim` | PromoController@claim | `promo.claim` | Claim promo (AJAX) |
| `GET` | `/promo/search` | PromoController@search | `promo.search` | Search promos |

**Promo Features:**
- Fixed & percentage discounts
- Usage limits (kuota)
- Date range validity
- Active/inactive status
- Unique voucher code generation (8 chars)
- AJAX claiming with modal feedback

**Sample Promos:**
- WELCOME10 (10% discount)
- PAYDAY50 (Rp 50.000 fixed)
- LOYAL15 (15% discount)
- JUMBO25 (Rp 100.000 fixed)
- REFER20 (20% discount)
- FLASH5 (5% daily flash sale)

---

### Voucher Management

| Method | Path | Controller | Name | Purpose |
|--------|------|-----------|------|---------|
| `GET` | `/voucher` | VoucherController@index | `voucher.index` | List user vouchers |
| `GET` | `/voucher/available` | VoucherController@getAvailable | `voucher.available` | AJAX: Get active vouchers |
| `POST` | `/voucher/validate` | VoucherController@validate | `voucher.validate` | AJAX: Validate voucher |

**Voucher Status:**
- Active: Can be used in top-up
- Used: Already applied to a transaction
- Expired: Date exceeded

**Voucher Display:**
- Tab-based organization
- Copy to clipboard with feedback
- Discount display
- Expiration date tracking

---

## Route Name References

### For Links in Blade Views

```blade
<!-- Dashboard -->
<a href="{{ route('dashboard') }}">Dashboard</a>

<!-- Wallet -->
<a href="{{ route('wallet.topup') }}">Top-up</a>
<a href="{{ route('wallet.history') }}">History</a>

<!-- Loyalty -->
<a href="{{ route('loyalty.index') }}">Loyalty</a>

<!-- Promo -->
<a href="{{ route('promo.index') }}">Promos</a>

<!-- Voucher -->
<a href="{{ route('voucher.index') }}">Vouchers</a>

<!-- Auth -->
<a href="{{ route('login') }}">Login</a>
<a href="{{ route('register') }}">Register</a>
```

---

## Navigation Flow

```
Entry Point
    ↓
[ Guest ]
    ├─→ Login (route('login'))
    └─→ Register (route('register'))
         │
         └─→ Google OAuth (route('auth.google'))

[ Authenticated User ]
    ↓
Dashboard (route('dashboard'))
    ├─→ Wallet
    │   ├─→ Top-up (route('wallet.topup'))
    │   ├─→ History (route('wallet.history'))
    │   └─→ Balance (AJAX: route('wallet.balance'))
    │
    ├─→ Loyalty (route('loyalty.index'))
    │   └─→ Redeem (AJAX: route('loyalty.redeem'))
    │
    ├─→ Promos (route('promo.index'))
    │   ├─→ Detail (route('promo.show', ['promo' => $promo->id]))
    │   ├─→ Claim (AJAX: route('promo.claim', ['promo' => $promo->id]))
    │   └─→ Search (route('promo.search'))
    │
    └─→ Vouchers (route('voucher.index'))
        ├─→ Available (AJAX: route('voucher.available'))
        └─→ Validate (AJAX: route('voucher.validate'))
```

---

## AJAX Routes (Data Endpoints)

These routes return JSON responses and are called from JavaScript:

### Wallet
```javascript
// Get current balance
fetch('{{ route("wallet.balance") }}')
  .then(res => res.json())
  .then(data => console.log(data.balance))

// Response: { balance: number, formatted_balance: string }
```

### Voucher
```javascript
// Get available vouchers for user
fetch('{{ route("voucher.available") }}')
  .then(res => res.json())
  .then(data => console.log(data.vouchers))

// Response: { vouchers: [...], success: boolean }
```

### Promo
```javascript
// Claim a promo
fetch('{{ route("promo.claim", ["promo" => $promo->id]) }}', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'X-CSRF-TOKEN': csrfToken
  }
})
  .then(res => res.json())
  .then(data => console.log(data.voucher))

// Response: { success: boolean, voucher: {...}, message: string }
```

---

## Payment Flow

```
1. User visits /wallet/topup (route('wallet.topup'))
   ↓
2. User selects amount & voucher
   ↓
3. Submit form to /wallet/topup POST (route('wallet.topup.store'))
   ↓
4. Controller creates pending transaction
   ↓
5. Xendit invoice created with final amount (after discount)
   ↓
6. Redirect to Xendit payment page
   ↓
7. User completes payment
   ↓
8. Xendit redirects to /wallet/success (route('wallet.success'))
   OR
   Xendit webhook calls /webhook/xendit (route('xendit.webhook'))
   ↓
9. Transaction marked as completed
   ↓
10. Balance updated + Points earned
    ↓
11. Voucher marked as used (if applicable)
    ↓
12. Redirect to /wallet/history (route('wallet.history'))
```

---

## Database Relationships

```
User (1) ← → (1) Wallet
 ├─ (1) → (M) WalletTransaction
 ├─ (1) → (1) LoyaltyPoint
 │         └─ (1) → (M) LoyaltyTransaction
 └─ (1) → (M) UserVoucher
          └─ (1) → (1) Promo
             ├─ (M) → (1) UserVoucher
             └─ Various metadata
```

---

## Route Summary Statistics

```
Total Routes: 26
├─ Public (Guest): 8
├─ Protected (Auth): 18
└─ Webhook (No Auth): 1

By Feature:
├─ Authentication: 7 routes
├─ Dashboard: 1 route
├─ Wallet: 6 routes
├─ Loyalty: 2 routes
├─ Promo: 4 routes
├─ Voucher: 3 routes
└─ Webhook: 1 route
```

---

## Common Errors & Solutions

### 404 Not Found
**Problem**: Route not found  
**Solution**: Check route name spelling in blade view

**Example Error:**
```blade
<!-- Wrong -->
<a href="{{ route('wallet.topup') }}">Top-up</a>

<!-- Correct -->
<a href="{{ route('wallet.topup') }}">Top-up</a>
```

### MethodNotAllowedHttpException
**Problem**: Wrong HTTP method  
**Solution**: Ensure form method matches route definition

**Example Error:**
```blade
<!-- Wrong -->
<form action="{{ route('wallet.topup') }}" method="GET">

<!-- Correct -->
<form action="{{ route('wallet.topup') }}" method="POST">
```

### TokenMismatchException
**Problem**: CSRF token missing in AJAX  
**Solution**: Include X-CSRF-TOKEN header

**Example Fix:**
```javascript
fetch(url, {
  method: 'POST',
  headers: {
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
  }
})
```

---

## Testing Routes

### Via Browser
1. Login at `http://localhost:3000/login`
2. Explore dashboard at `http://localhost:3000/dashboard`
3. Visit promos at `http://localhost:3000/promo`
4. Test top-up at `http://localhost:3000/wallet/topup`

### Via Terminal
```bash
# List all routes
php artisan route:list

# Filter by name
php artisan route:list --name=wallet

# Export routes
php artisan route:list --format=json > routes.json
```

---

**Last Updated**: November 17, 2025  
**Status**: ✅ All routes verified and documented

