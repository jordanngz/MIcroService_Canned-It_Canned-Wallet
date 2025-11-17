# 📚 Canned Wallet - Complete Documentation Index

## 🎯 Start Here

Pilih dokumen berdasarkan kebutuhan Anda:

### 👤 Untuk End Users
**→ [QUICK_START_GUIDE.md](./QUICK_START_GUIDE.md)**
- Cara install & setup
- Step-by-step testing
- Troubleshooting common issues

### 👨‍💻 Untuk Developers
**→ [VOUCHER_PROMO_DOCUMENTATION.md](./VOUCHER_PROMO_DOCUMENTATION.md)**
- Database schema & relationships
- Controller logic & API endpoints
- Implementation examples
- Testing checklist

### 📊 Untuk Project Management
**→ [IMPLEMENTATION_SUMMARY.md](./IMPLEMENTATION_SUMMARY.md)**
- Complete feature checklist
- File structure
- Data flow diagrams
- Deployment steps

### 📱 Project Overview
**→ [README.md](./README.md)**
- About Canned Wallet
- Key features
- Technology stack
- Quick setup

---

## 📋 Quick Navigation

### Setup & Installation
1. [Prerequisites Check](#prerequisites)
2. [Installation Steps](./QUICK_START_GUIDE.md#installation-steps)
3. [Database Setup](./QUICK_START_GUIDE.md#database-setup)
4. [Configuration](./QUICK_START_GUIDE.md#configuration)

### Feature Documentation
- **Authentication**: Email/Password + Google OAuth
- **Wallet**: Balance management, top-up, history
- **Voucher & Promo**: Unique codes, discounts, tracking
- **Loyalty Points**: 5-tier system, auto-earning
- **Payments**: Xendit integration, webhook handling

### Testing & Validation
- [Testing Checklist](./QUICK_START_GUIDE.md#-testing-the-system)
- [Database Queries](./QUICK_START_GUIDE.md#-database-queries-untuk-testing)
- [Troubleshooting Guide](./QUICK_START_GUIDE.md#-troubleshooting)

---

## 🏗️ Project Structure

```
canned-wallet/
├── app/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Wallet.php
│   │   ├── WalletTransaction.php
│   │   ├── LoyaltyPoint.php
│   │   ├── LoyaltyTransaction.php
│   │   ├── Promo.php              ✨ NEW
│   │   └── UserVoucher.php        ✨ NEW
│   └── Http/Controllers/
│       ├── Auth/LoginController.php
│       ├── Auth/RegisterController.php
│       ├── Auth/GoogleController.php
│       ├── DashboardController.php
│       ├── WalletController.php
│       ├── LoyaltyController.php
│       ├── PromoController.php     ✨ NEW
│       └── VoucherController.php   ✨ NEW
├── resources/views/
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── dashboard/
│   │   └── index.blade.php
│   ├── wallet/
│   │   ├── topup.blade.php
│   │   └── history.blade.php
│   ├── loyalty/
│   │   └── index.blade.php
│   ├── promo/
│   │   └── index.blade.php        ✨ NEW
│   ├── voucher/
│   │   └── index.blade.php        ✨ NEW
│   └── layouts/
│       └── app.blade.php
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2024_11_17_000001_create_wallets_table.php
│   │   ├── 2024_11_17_000002_create_wallet_transactions_table.php
│   │   ├── 2024_11_17_000003_create_loyalty_points_table.php
│   │   ├── 2024_11_17_000004_create_loyalty_transactions_table.php
│   │   ├── 2024_11_17_000005_create_promos_table.php          ✨ NEW
│   │   └── 2024_11_17_000006_create_user_vouchers_table.php   ✨ NEW
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── PromoSeeder.php        ✨ NEW
├── routes/
│   └── web.php
├── config/
│   └── services.php (updated)
├── QUICK_START_GUIDE.md           ✨ NEW
├── VOUCHER_PROMO_DOCUMENTATION.md ✨ NEW
├── VOUCHER_PROMO_IMPLEMENTATION_SUMMARY.md ✨ NEW
├── IMPLEMENTATION_SUMMARY.md
├── README.md
└── .env.example

Legend: ✨ NEW = Fitur/File baru untuk Voucher & Promo system
```

---

## 🎯 Key Features

### 1. Authentication (✅ Complete)
- Email/Password registration & login
- Google OAuth 2.0 integration
- Auto wallet & loyalty account creation
- Session management

### 2. Wallet Management (✅ Complete)
- Real-time balance tracking
- Top-up with preset/custom amounts
- Transaction history with pagination
- Xendit payment integration

### 3. Voucher & Promo System (✨ NEW - Complete)
- Create & manage promos
- Unique 8-char voucher code generation
- Fixed & percentage discounts
- Active/Used/Expired status tracking
- Real-time discount calculation
- Integration dengan wallet top-up

### 4. Loyalty Points (✅ Complete)
- Auto-earn 1 point per Rp 1.000
- 5-tier membership system
- Tier-based benefits (cashback %)
- Point history tracking
- Auto tier upgrade

### 5. Payment Integration (✅ Complete)
- Xendit invoice creation
- Webhook callback handling
- Transaction status tracking
- Error handling & logging

### 6. UI/UX (✅ Complete)
- Responsive Bootstrap 5 design
- Real-time calculations (JavaScript)
- Copy-to-clipboard functionality
- Toast notifications
- Modal dialogs
- Mobile-friendly layout

---

## 🚀 Quick Commands

### Setup
```bash
# Install dependencies
composer install
npm install

# Setup database
php artisan migrate
php artisan db:seed

# Start server
php artisan serve
```

### Development
```bash
# Watch for frontend changes
npm run dev

# Watch for migration changes
php artisan migrate:fresh --seed

# Access Tinker (PHP REPL)
php artisan tinker
```

### Production
```bash
# Build frontend
npm run build

# Cache config
php artisan config:cache

# Optimize autoloader
composer dump-autoload --optimize
```

---

## 📈 Database Relationships

```
User (1) ──→ (1) Wallet
User (1) ──→ (M) WalletTransaction
User (1) ──→ (1) LoyaltyPoint
User (1) ──→ (M) LoyaltyTransaction
User (1) ──→ (M) UserVoucher

Promo (1) ──→ (M) UserVoucher

UserVoucher (M) ──← (1) Promo
```

---

## 🔄 Data Flow Diagrams

### Top-Up with Voucher Flow
```
User Form Submission
       ↓
Validate Amount & Voucher
       ↓
Calculate Discount
       ↓
Create Pending Transaction
       ↓
Create Xendit Invoice (final amount)
       ↓
Redirect to Xendit Payment
       ↓
User Completes Payment
       ↓
Xendit Webhook Callback
       ↓
Verify Callback Token
       ↓
Update Transaction Status → COMPLETED
       ↓
Add Balance to Wallet (original amount)
       ↓
Mark Voucher as Used
       ↓
Calculate & Award Loyalty Points
       ↓
Update Tier Status
       ↓
Show Success Message
```

### Voucher Lifecycle
```
Promo Created (Admin)
       ↓
User Claim Promo
       ↓
Generate Unique Voucher Code
       ↓
Create UserVoucher Record
       ↓
Voucher Status: ACTIVE
       ↓
User Top-Up with Voucher
       ↓
Payment Success
       ↓
Mark Voucher Used
       ↓
Voucher Status: USED
       ↓
Cannot Use Again
```

---

## ✅ Implementation Checklist

### Models & Relationships
- [x] Promo model dengan methods
- [x] UserVoucher model dengan status tracking
- [x] User relationships updated
- [x] Database foreign keys

### Controllers
- [x] PromoController (index, show, claim, search)
- [x] VoucherController (index, getAvailable, validate)
- [x] WalletController updated untuk voucher support

### Views
- [x] Promo listing page
- [x] Voucher management page
- [x] Topup form dengan voucher integration
- [x] Real-time calculation JS

### Database
- [x] Promos migration
- [x] UserVouchers migration
- [x] Unique constraints
- [x] Proper indexing
- [x] PromoSeeder dengan 6 sample data

### Routes
- [x] `/promo` - Promo index
- [x] `/promo/{id}` - Promo detail
- [x] `/promo/{id}/claim` - Claim promo (AJAX)
- [x] `/voucher` - Voucher list
- [x] `/voucher/available` - Get active vouchers (AJAX)
- [x] `/voucher/validate` - Validate voucher (AJAX)

### Features
- [x] Voucher code generation (8 random chars)
- [x] Fixed discount calculation
- [x] Percentage discount calculation
- [x] Discount validation (no negative amounts)
- [x] Voucher status management
- [x] Real-time UI calculation
- [x] Copy-to-clipboard functionality
- [x] Error handling & validation

### Documentation
- [x] VOUCHER_PROMO_DOCUMENTATION.md (Technical)
- [x] VOUCHER_PROMO_IMPLEMENTATION_SUMMARY.md (Overview)
- [x] QUICK_START_GUIDE.md (Setup & Testing)
- [x] DOCUMENTATION_INDEX.md (This file)

---

## 🧪 Testing Scenarios

### Happy Path
1. Register → Auto wallet & loyalty created ✅
2. View promos → 6 sample promos visible ✅
3. Claim promo → Get unique voucher code ✅
4. View vouchers → Active/Used/Expired tabs ✅
5. Top-up with voucher → Discount calculated ✅
6. Payment success → Balance updated, voucher marked used ✅
7. Points earned → From original amount ✅
8. Tier upgraded → Based on points ✅

### Error Cases
1. Duplicate voucher claim → Error message ✅
2. Already used voucher → Cannot use again ✅
3. Expired voucher → Cannot use ✅
4. Invalid amount → Validation error ✅
5. Promo kuota habis → Cannot claim ✅

---

## 🔐 Security Features

- ✅ CSRF protection pada semua forms
- ✅ Google OAuth state validation
- ✅ Xendit callback token verification
- ✅ Database-level unique constraints
- ✅ Foreign key constraints
- ✅ User ownership validation
- ✅ Transaction atomicity (database locks)
- ✅ SQL injection prevention (Eloquent ORM)

---

## 📊 Performance Considerations

- ✅ Database indexes pada frequently queried columns
- ✅ Lazy loading relationships when needed
- ✅ Real-time calculations client-side (JS)
- ✅ Pagination untuk large datasets
- ✅ Caching support ready

---

## 🚢 Deployment Checklist

- [ ] Set `APP_ENV=production` di .env
- [ ] Set `APP_DEBUG=false`
- [ ] Set `XENDIT_IS_PRODUCTION=true` untuk prod API keys
- [ ] Configure HTTPS
- [ ] Setup proper logging (laravel.log rotation)
- [ ] Configure backup strategy
- [ ] Setup monitoring & alerts
- [ ] Configure queue jobs (if needed)
- [ ] Setup email notifications (if using)
- [ ] Run production migrations: `php artisan migrate --force`
- [ ] Run production seeder: `php artisan db:seed --force`

---

## 📞 Getting Help

### Documentation Files
- **QUICK_START_GUIDE.md** - For setup & testing help
- **VOUCHER_PROMO_DOCUMENTATION.md** - For technical details
- **IMPLEMENTATION_SUMMARY.md** - For feature overview
- **README.md** - For project info

### Common Issues
Check "Troubleshooting" section in QUICK_START_GUIDE.md

### Code Examples
Available in VOUCHER_PROMO_DOCUMENTATION.md under "Usage Examples"

---

## 🎉 What's Next?

1. **Testing**: Use QUICK_START_GUIDE.md to test all features
2. **Customization**: Modify promos, tiers, discounts as needed
3. **Integration**: Connect with your email/SMS service
4. **Analytics**: Add reporting & insights dashboard
5. **Admin Panel**: Build admin interface for promo management
6. **Deployment**: Follow deployment checklist above

---

## 📝 Document Versions

| Document | Version | Last Updated | Status |
|----------|---------|--------------|--------|
| README.md | 1.0 | Nov 17, 2025 | ✅ Complete |
| QUICK_START_GUIDE.md | 1.0 | Nov 17, 2025 | ✅ Complete |
| VOUCHER_PROMO_DOCUMENTATION.md | 1.0 | Nov 17, 2025 | ✅ Complete |
| VOUCHER_PROMO_IMPLEMENTATION_SUMMARY.md | 1.0 | Nov 17, 2025 | ✅ Complete |
| DOCUMENTATION_INDEX.md | 1.0 | Nov 17, 2025 | ✅ Complete |

---

## 📄 License

Canned Wallet adalah open-sourced software licensed under the [MIT license](LICENSE).

---

## 🙏 Credits

Dikembangkan sebagai bagian dari:
- **Canned It Platform**
- **KELOMPOK6 - S1 SIKJ 23003**
- **Tugas Akhir Sistem Informasi**

---

**Project Status**: 🟢 **Production Ready**  
**Version**: 1.0.0  
**Last Updated**: November 17, 2025  

Made with ❤️ for Canned It Platform
