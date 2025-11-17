# 🚀 Quick Reference - Voucher & Promo System

## 📌 File Checklist

### ✅ Models (3)
- [x] `app/Models/Promo.php` - Promo management model
- [x] `app/Models/UserVoucher.php` - User voucher tracking model
- [x] `app/Models/User.php` - Enhanced dengan userVouchers() relationship

### ✅ Controllers (3)
- [x] `app/Http/Controllers/PromoController.php` - Promo CRUD & claim
- [x] `app/Http/Controllers/VoucherController.php` - Voucher display & validation
- [x] `app/Http/Controllers/WalletController.php` - Updated untuk support voucher

### ✅ Views (3)
- [x] `resources/views/promo/index.blade.php` - Promo list dengan AJAX claim
- [x] `resources/views/voucher/index.blade.php` - Voucher management dengan tabs
- [x] `resources/views/wallet/topup.blade.php` - Integrated topup dengan voucher dropdown

### ✅ Migrations (2)
- [x] `database/migrations/*_create_promos_table.php`
- [x] `database/migrations/*_create_user_vouchers_table.php`

### ✅ Seeders (2)
- [x] `database/seeders/PromoSeeder.php` - 6 sample promos
- [x] `database/seeders/DatabaseSeeder.php` - Updated untuk include PromoSeeder

### ✅ Routes
- [x] `routes/web.php` - Added promo & voucher routes

### ✅ Documentation (2)
- [x] `VOUCHER_PROMO_DOCUMENTATION.md` - Comprehensive guide
- [x] `VOUCHER_PROMO_IMPLEMENTATION_SUMMARY.md` - Implementation details

---

## 🎯 Database Tables

### `promos` table
```sql
id | code | name | description | discount_type | discount_value | max_usage | usage_count | start_date | end_date | is_active | created_at | updated_at
```

**Sample Data:**
```
WELCOME10 | percentage | 10 | 100 users | Active
PAYDAY50 | fixed | 50000 | 50 users | Active
JUMBO25 | fixed | 100000 | 30 users | Active
```

### `user_vouchers` table
```sql
id | user_id | promo_id | voucher_code | used_at | expired_at | created_at | updated_at
```

**Sample Data:**
```
5 | 1 | ABC12345 | NULL | 2025-05-17 | Active
5 | 2 | XYZ98765 | 2024-11-15 10:30 | 2025-01-15 | Used
```

---

## 🔗 Routes

### Public Routes (No Auth)
```
GET  /promo                      → List promos
GET  /promo/search?q=keyword     → Search promos
```

### Protected Routes (Auth Required)
```
GET  /promo                      → Promo list (with claim capability)
GET  /promo/{id}                 → Promo detail
POST /promo/{id}/claim           → Claim promo (AJAX, returns JSON)

GET  /voucher                    → My vouchers list
GET  /voucher/available          → Get active vouchers (AJAX JSON)
POST /voucher/validate           → Validate voucher code (AJAX JSON)
```

---

## 💻 Key Functions

### PromoController

**`index()`** - Get all active promos
```php
// Route: GET /promo
// Return: View 'promo.index' dengan $promos & $userVouchers
```

**`claim()`** - Claim promo & get voucher
```php
// Route: POST /promo/{promo}/claim (AJAX)
// Request: { }
// Return: {
//   "success": true,
//   "voucher": { "code": "ABC12345", "promo_name": "...", "discount": "..." }
// }
```

### VoucherController

**`index()`** - Get user vouchers by status
```php
// Route: GET /voucher
// Return: View with activeVouchers, usedVouchers, expiredVouchers
```

**`validate()`** - Validate voucher for topup
```php
// Route: POST /voucher/validate (AJAX)
// Request: { "voucher_code": "ABC12345", "amount": 500000 }
// Return: {
//   "valid": true,
//   "discount_amount": 50000,
//   "final_amount": 450000
// }
```

### WalletController (Updated)

**`storeTopup()`** - Process topup dengan optional voucher
```php
// Handle voucher:
// 1. Validate voucher belongs to user
// 2. Calculate discount
// 3. Create transaction dengan final amount
// 4. Redirect to Xendit
// 5. On success: markAsUsed & increment promo usage
```

---

## 🎨 Frontend Components

### Promo Card (promo/index.blade.php)
```html
<!-- Grid 3-column responsive -->
<!-- Color gradient header (red for fixed, cyan for percentage) -->
<!-- Diskon value display -->
<!-- Validity period -->
<!-- Claim button dengan AJAX -->
<!-- Modal untuk show kode voucher setelah claim -->
```

### Voucher Tabs (voucher/index.blade.php)
```html
<!-- 3 Tabs: Active | Used | Expired -->
<!-- Per voucher card dengan:
  - Diskon value & color coding
  - Voucher code dengan copy button
  - Status badge
  - Expiry/used date
```

### Topup Form (wallet/topup.blade.php)
```html
<!-- Amount selection: preset buttons + custom input -->
<!-- Voucher dropdown dengan data-attributes -->
<!-- Real-time calculation display:
  - Nominal
  - Diskon (if voucher selected)
  - Total pembayaran
  - New balance -->
```

---

## 🔄 User Flow Diagram

```
┌─ /promo
├─ List active promos dengan card layout
├─ User click "Ambil Voucher" button
├─ AJAX POST /promo/{id}/claim
├─ Response: { code: "ABC12345", ... }
├─ Show modal dengan kode voucher
└─ User can copy code

┌─ /voucher
├─ List user vouchers dalam 3 tabs
├─ Active: show copy button
├─ Used: show saat digunakan
├─ Expired: grayed out
└─ Navigate to /wallet/topup

┌─ /wallet/topup
├─ Select amount
├─ Select voucher dari dropdown
├─ Real-time calculation:
│  - Nominal: Rp 500.000
│  - Diskon: Rp 50.000 (10%)
│  - Total: Rp 450.000
├─ Submit form
├─ Create pending transaction
├─ Redirect to Xendit
├─ After payment:
│  ├─ Mark voucher as used
│  ├─ Add balance (nominal asli)
│  ├─ Add loyalty points (nominal asli)
│  └─ Show success message
```

---

## 🧪 Testing Commands

### Run Migrations
```bash
php artisan migrate
# Creates promos & user_vouchers tables
```

### Seed Sample Data
```bash
php artisan db:seed
# Seeds 6 sample promos
```

### Test API Endpoints
```bash
# List promos
curl http://localhost:8000/promo

# Claim promo (AJAX)
curl -X POST http://localhost:8000/promo/1/claim \
  -H "Content-Type: application/json" \
  -H "X-CSRF-TOKEN: {token}"

# Validate voucher
curl -X POST http://localhost:8000/voucher/validate \
  -H "Content-Type: application/json" \
  -d '{"voucher_code":"ABC12345","amount":500000}'
```

---

## 🔐 Security Checks

- [x] CSRF protection on all forms
- [x] Auth middleware on protected routes
- [x] User ownership validation (voucher belongs to user)
- [x] Voucher status validation (not used, not expired)
- [x] Promo validity checks (date range, kuota)
- [x] Discount calculation safety (no negative amounts)
- [x] Database transaction atomicity (payment + voucher marking)

---

## 📊 Database Relationships

```
Promo (1) ──── (M) UserVoucher
  ↓
  ├─ hasMany userVouchers()

UserVoucher (M) ──── (1) Promo
  ├─ belongsTo promo()

UserVoucher (M) ──── (1) User
  ├─ belongsTo user()

User (1) ──── (M) UserVoucher
  ├─ hasMany userVouchers()
```

---

## 🚀 Deployment Checklist

- [ ] Run migrations: `php artisan migrate`
- [ ] Run seeders: `php artisan db:seed`
- [ ] Update .env dengan CSRF token jika needed
- [ ] Clear config cache: `php artisan config:cache`
- [ ] Clear route cache: `php artisan route:cache`
- [ ] Test promo list: GET /promo
- [ ] Test voucher list: GET /voucher
- [ ] Test topup dengan voucher: POST /wallet/topup
- [ ] Test payment callback
- [ ] Verify voucher marked as used after payment
- [ ] Check balance updated correctly

---

## 💡 Implementation Highlights

### 1. Smart Voucher Code Generation
```php
// 8 random uppercase alphanumeric codes
// Database-level uniqueness constraint
// No duplicates across all users
```

### 2. Flexible Discount Types
```php
// Fixed: Rp X discount
// Percentage: X% discount
// Safe calculation (discount <= original amount)
```

### 3. Real-time Calculation
```javascript
// Client-side instant feedback
// No page reloads
// User sees final amount before payment
```

### 4. Fair Loyalty Points
```php
// Points dari nominal ASLI (pre-discount)
// Incentivizes larger topups
// User benefit from discount + points
```

### 5. Atomic Transactions
```php
// Payment + Voucher marking dalam 1 transaction
// Ensures data consistency
// No orphaned records
```

---

## 📚 File Locations Quick Reference

```
app/
  ├── Models/
  │   ├── Promo.php ..................... Promo model
  │   ├── UserVoucher.php ............... Voucher model
  │   └── User.php (updated) ............ Added userVouchers()
  └── Http/Controllers/
      ├── PromoController.php ........... Promo management
      ├── VoucherController.php ......... Voucher management
      └── WalletController.php (upd.) .. Added voucher support

database/
  ├── migrations/
  │   ├── *_create_promos_table.php
  │   └── *_create_user_vouchers_table.php
  └── seeders/
      ├── PromoSeeder.php ............... Sample data
      └── DatabaseSeeder.php (upd.) .... Include PromoSeeder

resources/views/
  ├── promo/
  │   └── index.blade.php .............. Promo list & claim
  ├── voucher/
  │   └── index.blade.php .............. Voucher management
  └── wallet/
      └── topup.blade.php (upd.) ....... Voucher integration

routes/
  └── web.php (upd.) ................... Promo & voucher routes

docs/
  ├── VOUCHER_PROMO_DOCUMENTATION.md ... Comprehensive guide
  └── VOUCHER_PROMO_IMPLEMENTATION_SUMMARY.md ... Summary
```

---

## 🎓 Learning Resources

1. **Promo System**: VOUCHER_PROMO_DOCUMENTATION.md section "Promo System"
2. **Voucher Generation**: VOUCHER_PROMO_DOCUMENTATION.md section "Voucher Code Generation"
3. **Discount Logic**: VOUCHER_PROMO_DOCUMENTATION.md section "Discount Logic"
4. **API Endpoints**: VOUCHER_PROMO_DOCUMENTATION.md section "API Endpoints"
5. **Usage Examples**: VOUCHER_PROMO_DOCUMENTATION.md section "Usage Examples"

---

**Last Updated**: November 17, 2025  
**Status**: ✅ Production Ready  
**Version**: 1.0
