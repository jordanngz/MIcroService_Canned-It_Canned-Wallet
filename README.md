# Canned Wallet - Microservice E-Money Management

<p align="center">
  <strong>Digital Wallet Microservice untuk Platform Canned It</strong><br>
  <em>Kelola saldo, transaksi, dan program loyalitas dengan mudah dan aman</em>
</p>

---

## 📱 Tentang Canned Wallet

Canned Wallet adalah microservice yang menyediakan fitur lengkap untuk pengelolaan e-money (dompet digital) pada platform Canned It. Dibangun dengan Laravel 12 dan terintegrasi penuh dengan database aplikasi utama untuk pengalaman pengguna yang seamless.

### 🎯 Visi
Memberikan solusi pembayaran digital yang aman, cepat, dan user-friendly untuk meningkatkan pengalaman berbelanja di Canned It.

---

## ✨ Fitur Utama

### 🔐 Autentikasi
- ✅ Login/Register dengan Email & Password
- ✅ Login dengan Google OAuth (One-click login)
- ✅ Session management yang aman
- ✅ Password encryption dengan Bcrypt

### 💳 Wallet Management
- ✅ Top-up saldo dengan berbagai nominal
- ✅ Riwayat transaksi lengkap dan terperinci
- ✅ Real-time balance tracking
- ✅ Support untuk pembayaran Xendit
- ✅ Automatic balance sync dengan database

### 🌟 Loyalty Points System
- ✅ Auto-earning points (1 poin per Rp 1.000 top-up)
- ✅ 5-tier membership system:
  - **Bronze**: Dasar (0+ poin)
  - **Silver**: 5.000+ poin, Cashback 4%
  - **Gold**: 10.000+ poin, Cashback 6%
  - **Platinum**: 25.000+ poin, Priority Support
  - **Diamond**: 50.000+ poin, Maximum Benefits
- ✅ Tier-based cashback & diskon
- ✅ Redeem poin untuk rewards
- ✅ Tier progression tracking

### 📊 Dashboard
- ✅ Overview saldo & poin loyalty
- ✅ Recent transactions display
- ✅ Loyalty activity history
- ✅ Quick action buttons
- ✅ User profile information

### 🔄 Payment Integration
- ✅ Xendit payment gateway integration
- ✅ Webhook callback handling
- ✅ Transaction status tracking
- ✅ Invoice management

---

## 🚀 Quick Start

### Requirement
- PHP ^8.2
- Laravel ^12.0
- MySQL 5.7+
- Composer
- Node.js (untuk assets)

### Installation

1. **Clone & Setup**
```bash
cd canned-wallet
composer install
npm install
```

2. **Configure Environment**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Database Setup**
```bash
php artisan migrate
```

4. **Start Development Server**
```bash
php artisan serve
```

Akses di: `http://localhost:8000`

---

## 📖 Dokumentasi

### Setup & Installation
Lihat file **[SETUP_GUIDE.md](./SETUP_GUIDE.md)** untuk instruksi instalasi lengkap dan konfigurasi.

### Implementation Details
Lihat file **[IMPLEMENTATION_SUMMARY.md](./IMPLEMENTATION_SUMMARY.md)** untuk detail implementasi semua fitur.

---

## 🏗️ Teknologi Stack

- **Backend**: Laravel 12, PHP 8.2
- **Database**: MySQL 5.7+
- **Authentication**: Laravel Auth + Google OAuth (Socialite)
- **Payment**: Xendit API
- **Frontend**: Bootstrap 5, HTML/CSS/JavaScript
- **Session**: Database-driven sessions

---

## 📁 Struktur Project

```
canned-wallet/
├── app/
│   ├── Http/Controllers/          # Business logic
│   ├── Models/                     # Database models
│   └── Services/                   # External services (Xendit)
├── resources/views/                # Blade templates
├── database/migrations/            # Database schema
├── routes/web.php                 # Route definitions
├── config/                        # Configuration files
├── SETUP_GUIDE.md                # Installation guide
└── IMPLEMENTATION_SUMMARY.md      # Feature documentation
```

---

## 🔐 Security Features

- ✅ CSRF protection pada semua forms
- ✅ Password hashing dengan Bcrypt
- ✅ Google OAuth 2.0 dengan state validation
- ✅ Xendit webhook token verification
- ✅ Database transaction atomicity
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ Rate limiting ready

---

## 🔗 Database Integration

### Shared Database
Menggunakan database `produk_kaleng` yang sama dengan aplikasi utama KELOMPOK6 untuk seamless data synchronization.

### New Tables
- `wallets` - User wallet balance & statistics
- `wallet_transactions` - Transaction history
- `loyalty_points` - User loyalty account
- `loyalty_transactions` - Loyalty activity log

### Enhanced Tables
- `users` - Tambah: `phone`, `google_id`, `avatar`

---

## 📊 Data Flow

### Top-Up Workflow
```
User Form → Validation → Create Transaction → Xendit Invoice → User Payment → 
Callback → Verify → Update Balance → Award Points → Success Page
```

### Loyalty Workflow
```
Top-Up Success → Calculate Points (Amount/1000) → Add to Account → 
Check Tier → Update Membership → Display Benefits
```

---

## 🎨 UI Features

- **Responsive Design** - Works seamlessly on mobile & desktop
- **Modern UI** - Gradient headers, smooth animations
- **Real-time Updates** - JavaScript for instant feedback
- **Accessibility** - WCAG compliant
- **Dark Mode Ready** - CSS variables for theming

---

## 🧪 Testing

### Manual Testing Checklist
- [ ] Register dengan email
- [ ] Login dengan email & Google
- [ ] View dashboard & balance
- [ ] Top-up wallet
- [ ] Check transaction history
- [ ] View loyalty points & tier
- [ ] Verify balance sync dengan database

---

## 🐛 Troubleshooting

### Database Connection Error
```
Error: Connection refused
→ Pastikan MySQL running di port 3307
→ Verify credentials di .env
```

### Google OAuth Error
```
Error: Redirect URI mismatch
→ Check GOOGLE_REDIRECT_URI di .env
→ Verify settings di Google Console
```

### Xendit Payment Error
```
Error: 401 Unauthorized
→ Verify XENDIT_SECRET_KEY di .env
→ Check API key masih valid
```

Lihat **[SETUP_GUIDE.md](./SETUP_GUIDE.md#troubleshooting)** untuk solusi lengkap.

---

## 🚢 Deployment

### Production Checklist
1. Set `APP_ENV=production` di .env
2. Set `APP_DEBUG=false`
3. Run migrations: `php artisan migrate --force`
4. Setup HTTPS
5. Configure Xendit production keys
6. Setup proper logging & monitoring
7. Configure backup strategy

---

## 📞 Support & Contact

Untuk pertanyaan atau masalah:
- Email: support@cannedwallet.com
- Issues: [GitHub Issues](https://github.com/yourusername/canned-wallet/issues)
- Documentation: [Full Documentation](./IMPLEMENTATION_SUMMARY.md)

---

## 📝 License

Canned Wallet is open-sourced software licensed under the [MIT license](LICENSE).

---

## 🙏 Credits

Dikembangkan untuk platform Canned It sebagai bagian dari:
- **KELOMPOK6 - S1 SIKJ 23003**
- **Tugas Akhir Sistem Informasi**

---

**Status**: ✅ Production Ready  
**Version**: 1.0.0  
**Last Updated**: November 17, 2025

---

<p align="center">
  Made with ❤️ for Canned It Platform
</p>
