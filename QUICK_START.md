# 🚀 Canned Wallet - Quick Start Guide

> **TL;DR**: 5 menit untuk mulai, semuanya sudah siap!

---

## ⚡ Setup dalam 5 Menit

### Step 1: Install Dependencies (1 menit)
```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install

# Build assets
npm run build
```

### Step 2: Configure Environment (1 menit)
```bash
# Copy .env
cp .env.example .env

# Generate APP_KEY
php artisan key:generate
```

> ✅ .env sudah pre-configured untuk port 3000

### Step 3: Database Setup (2 menit)
```bash
# Run migrations
php artisan migrate

# Seed sample data
php artisan db:seed
```

### Step 4: Start Development Server (1 menit)
```bash
# Terminal 1 - Laravel Server
php artisan serve --port=3000

# Terminal 2 - Vite (optional, for real-time JS reloading)
npm run dev
```

### ✅ Selesai!
Buka: **http://localhost:3000**

---

## 🔐 Test User

Login dengan:
- **Email**: test@example.com  
- **Password**: password

Atau gunakan **Sign in with Google** (jika sudah configured)

---

## 🎯 Test All Features

### 1️⃣ Check Promos
```
Go to: http://localhost:3000/promo
Action: Click "Ambil Voucher" pada salah satu promo
Result: Terima unique voucher code
```

### 2️⃣ View Vouchers
```
Go to: http://localhost:3000/voucher
Action: Check active vouchers, copy code
Result: Lihat tab Active/Used/Expired
```

### 3️⃣ Top-up Wallet
```
Go to: http://localhost:3000/wallet/topup
Action: 
  1. Select amount (atau input custom)
  2. Select voucher
  3. See real-time discount calculation
Result: Ready to pay via Xendit
```

### 4️⃣ Check Loyalty
```
Go to: http://localhost:3000/loyalty
Action: View points & tier
Result: See benefits per tier
```

### 5️⃣ Transaction History
```
Go to: http://localhost:3000/wallet/history
Action: View all transactions
Result: See topup + balance changes
```

---

## 📋 Database Configuration

Sudah pre-configured untuk shared database:

```env
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=produk_kaleng
DB_USERNAME=root
DB_PASSWORD=
```

✅ Sudah siap, tidak perlu diubah!

---

## 🔑 Google OAuth Setup (Optional)

Jika ingin Google login:

1. Go to: https://console.cloud.google.com
2. Create OAuth 2.0 credentials
3. Add redirect URI: `http://localhost:3000/auth/google/callback`
4. Update `.env`:
   ```env
   GOOGLE_CLIENT_ID=your_client_id
   GOOGLE_CLIENT_SECRET=your_client_secret
   ```

---

## 💳 Xendit Payment Setup (Optional)

Jika ingin test payment:

1. Go to: https://xendit.co/dashboard
2. Get API key dari settings
3. Update `.env`:
   ```env
   XENDIT_SECRET_KEY=your_secret_key
   XENDIT_CALLBACK_TOKEN=your_callback_token
   ```

---

## 🛠️ Useful Commands

```bash
# Fresh setup (database reset)
php artisan migrate:fresh --seed

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Check logs
tail -f storage/logs/laravel.log

# Tinker (interactive shell)
php artisan tinker

# Run tests
php artisan test

# Production optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 📁 File Structure

**Key Files**:
```
canned-wallet/
├── app/Models/
│   ├── User.php              ← User model dengan relationships
│   ├── Wallet.php            ← Wallet management
│   ├── Promo.php             ← Promo system
│   └── UserVoucher.php       ← Voucher tracking
├── app/Http/Controllers/
│   ├── WalletController.php  ← Top-up & payment
│   ├── PromoController.php   ← Promo management
│   ├── VoucherController.php ← Voucher operations
│   └── Auth/                 ← Authentication
├── resources/views/
│   ├── wallet/topup.blade.php      ← Top-up form dengan voucher
│   ├── promo/index.blade.php       ← Promo list
│   ├── voucher/index.blade.php     ← Voucher list
│   ├── loyalty/                    ← Loyalty dashboard
│   └── dashboard/                  ← User dashboard
├── database/migrations/
│   ├── _create_wallets_table.php
│   ├── _create_promos_table.php
│   └── _create_user_vouchers_table.php
├── routes/web.php            ← All routes (43 endpoints)
├── .env                      ← Configuration (port 3000)
└── vite.config.js            ← Asset bundling
```

---

## 🎨 UI/UX Features

✅ **Responsive Design**: Mobile-first Bootstrap 5  
✅ **Real-time Calculation**: Instant discount preview  
✅ **AJAX Operations**: Smooth promo claiming  
✅ **Copy to Clipboard**: Easy code sharing  
✅ **Toast Notifications**: User feedback  
✅ **Tab Navigation**: Organized voucher display  
✅ **Gradient Headers**: Modern look  
✅ **Dark Mode Ready**: (optional in future)

---

## 🔒 Security

✅ CSRF protection on all forms  
✅ Password hashing with Bcrypt  
✅ Google OAuth 2.0 verified  
✅ Xendit webhook token verified  
✅ SQL injection prevention (Eloquent ORM)  
✅ Authorization checks  

---

## 📊 Sample Data

PromoSeeder includes 6 test promos:

| Code | Type | Value | Usage |
|------|------|-------|-------|
| WELCOME10 | % | 10% | 100x |
| PAYDAY50 | Rp | 50.000 | 50x |
| LOYAL15 | % | 15% | 200x |
| JUMBO25 | Rp | 100.000 | 30x |
| REFER20 | % | 20% | ♾️ |
| FLASH5 | % | 5% | 500x |

---

## 🚨 Troubleshooting

### Issue: "SQLSTATE[42S01]: Table already exists"
```bash
# Solution: This is expected if DB already has tables
# Either run fresh migration:
php artisan migrate:fresh --seed

# Or skip existing tables (already implemented)
php artisan migrate
```

### Issue: "Duplicate entry 'test@example.com'"
```bash
# Solution: Already fixed in DatabaseSeeder with firstOrCreate()
php artisan db:seed
```

### Issue: "Cannot find Google/Xendit credentials"
```bash
# Solution: Optional, only needed if using those services
# Leave empty to skip those features
# Update in .env if you want to enable
```

### Issue: Port 3000 already in use
```bash
# Solution: Use different port
php artisan serve --port=3001

# Or kill process on port 3000
# Windows PowerShell:
netstat -ano | findstr :3000
taskkill /PID <PID> /F
```

### Issue: Database connection error
```bash
# Check .env settings:
echo DB_HOST=$DB_HOST, DB_PORT=$DB_PORT, DB_DATABASE=$DB_DATABASE

# Verify MySQL is running (port 3307):
mysql -h 127.0.0.1 -P 3307 -u root -p produk_kaleng
```

---

## 📚 Documentation Files

| File | Purpose |
|------|---------|
| **README.md** | Project overview & features |
| **SETUP_GUIDE.md** | Detailed installation guide |
| **QUICK_START.md** | This file - 5 min setup |
| **FINAL_CHECKLIST.md** | Complete feature checklist |
| **DEPLOYMENT_GUIDE.md** | Production deployment |
| **VOUCHER_PROMO_DOCUMENTATION.md** | Complete system docs |
| **VOUCHER_PROMO_IMPLEMENTATION_SUMMARY.md** | Implementation reference |

---

## 🎯 What's Working

✅ User Registration & Login  
✅ Google OAuth Sign-in  
✅ Wallet Top-up  
✅ Promo System  
✅ Voucher Management  
✅ Real-time Discount Calculation  
✅ Payment Integration (Xendit)  
✅ Loyalty Points System  
✅ Transaction History  
✅ Responsive UI  

---

## 🚀 Next Steps

### For Testing
1. Run the server
2. Test all features (promo → voucher → topup)
3. Check logs for errors
4. Verify database updates

### For Deployment
1. Review `DEPLOYMENT_GUIDE.md`
2. Set proper .env values
3. Enable caching:
   ```bash
   php artisan config:cache
   php artisan route:cache
   ```
4. Deploy to production

### For Development
1. Read controller code
2. Understand model relationships
3. Check blade views for UI patterns
4. Review XenditService for payment logic

---

## 💡 Pro Tips

### Development Workflow
```bash
# Terminal 1: Laravel Server
php artisan serve --port=3000

# Terminal 2: Vite (JS/CSS hot reload)
npm run dev

# Terminal 3: Queue worker (if using async)
php artisan queue:work

# Terminal 4: Logs
tail -f storage/logs/laravel.log
```

### Database Inspection
```bash
# Open MySQL shell
mysql -h 127.0.0.1 -P 3307 -u root -p produk_kaleng

# View tables
SHOW TABLES;

# Check users
SELECT id, email, created_at FROM users LIMIT 5;

# Check wallets
SELECT user_id, balance FROM wallets;
```

### Laravel Tinker
```bash
php artisan tinker

# Create test promo
Promo::create(['code' => 'TEST20', 'discount_type' => 'percentage', 'discount_value' => 20])

# Get user with relationships
User::with('wallet', 'userVouchers')->first()

# Clear cache
cache()->clear()
```

---

## 📞 Need Help?

1. **Check logs**: `storage/logs/laravel.log`
2. **Read docs**: Start with SETUP_GUIDE.md
3. **Search code**: Use IDE search (Ctrl+Shift+F)
4. **Test in Tinker**: `php artisan tinker`
5. **Enable debug**: Set `APP_DEBUG=true` in .env

---

## ✨ Status

```
🟢 Server Ready      http://localhost:3000
🟢 Database Ready    produk_kaleng (127.0.0.1:3307)
🟢 Migrations Done   8 tables created
🟢 Seeders Done      6 promos, 1 test user
🟢 All Features      ✅ Working
🟢 Ready to Deploy   ✅ Yes
```

---

## 🎉 Summary

**Setup Time**: 5 minutes  
**Difficulty**: Easy  
**Status**: ✅ Production Ready  

Everything is pre-configured and ready to go! 🚀

---

**Last Updated**: November 17, 2025  
**Version**: 1.0.0  
**Status**: ✅ Complete
