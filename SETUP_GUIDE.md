# Canned Wallet - Microservice untuk E-Money Management

Microservice dompet digital (e-wallet) untuk mengelola saldo, transaksi, dan program loyalitas pengguna pada platform Canned It.

## Fitur Utama

### 1. **Autentikasi**
- ✅ Login/Register dengan Email & Password
- ✅ Login dengan Google OAuth
- ✅ Manajemen Session & Token

### 2. **Wallet Management**
- ✅ Top-up Wallet via Xendit Payment Gateway
- ✅ Riwayat Transaksi Lengkap
- ✅ Tracking Saldo Real-time
- ✅ Total Top-up & Pengeluaran

### 3. **Loyalty Points System**
- ✅ Otomatis Kumpul Poin (1 poin per Rp 1.000 top-up)
- ✅ 5 Tier Membership: Bronze, Silver, Gold, Platinum, Diamond
- ✅ Tier-based Benefits (Cashback, Diskon, Priority Support)
- ✅ Riwayat Aktivitas Loyalty

### 4. **Dashboard**
- ✅ Overview Saldo & Poin Loyalty
- ✅ Recent Transactions
- ✅ Quick Actions
- ✅ Informasi Profil User

## Requirement Teknis

- PHP ^8.2
- Laravel ^12.0
- MySQL 5.7+
- Composer
- Node.js (untuk frontend assets)

## Instalasi & Setup

### 1. Clone Repository
```bash
git clone <repository-url>
cd canned-wallet
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Konfigurasi Environment
```bash
cp .env.example .env
```

Edit file `.env` dengan konfigurasi berikut:

```env
# Database (Shared with KELOMPOK6)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=produk_kaleng
DB_USERNAME=root
DB_PASSWORD=

# Google OAuth
GOOGLE_CLIENT_ID=REDACTED_GOOGLE_CLIENT_ID
GOOGLE_CLIENT_SECRET=REDACTED_GOOGLE_CLIENT_SECRET
GOOGLE_REDIRECT_URI=http://localhost/auth/google/callback

# Xendit Payment Gateway
XENDIT_SECRET_KEY=xnd_development_9WCkDA5GmHileUgLzgeDu0VAhH0a9Fja7xHRJrHupWSKTshsnxB3DhSByn32Jr
XENDIT_PUBLIC_KEY=xnd_public_development_10KsFnhPE8NVjVeJQTGUFDVCI5Lnx8oznViCX6gfQAZHqCEV43_ZoB3D_wG7yV
XENDIT_CALLBACK_TOKEN=kp2TY4bLIbbZOMPqCEWGl2jy1lnkEJZ25hQwG6pPPmxy20Wd
XENDIT_IS_PRODUCTION=false

# Optional - RajaOngkir
RAJAONGKIR_API_KEY=your_api_key
RAJAONGKIR_ACCOUNT_TYPE=starter
RAJAONGKIR_ORIGIN_CITY_ID=154
```

### 4. Generate App Key
```bash
php artisan key:generate
```

### 5. Run Migrations
```bash
php artisan migrate
```

### 6. Build Assets
```bash
npm run build
```

### 7. Start Development Server
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## Struktur Database

### Tabel Utama
- `users` - Data pengguna
- `wallets` - Saldo & info dompet
- `wallet_transactions` - Riwayat transaksi
- `loyalty_points` - Data poin loyalitas
- `loyalty_transactions` - Riwayat aktivitas poin

## API Endpoints

### Authentication
- `POST /login` - Login dengan email/password
- `POST /register` - Registrasi akun baru
- `GET /auth/google` - Redirect ke Google OAuth
- `GET /auth/google/callback` - Google OAuth callback
- `POST /logout` - Logout

### Dashboard
- `GET /dashboard` - View dashboard

### Wallet
- `GET /wallet/topup` - Form top-up
- `POST /wallet/topup` - Store top-up (buat invoice Xendit)
- `GET /wallet/history` - Riwayat transaksi
- `GET /wallet/balance` - Get saldo (JSON)
- `GET /wallet/success` - Callback sukses pembayaran
- `GET /wallet/failed` - Callback gagal pembayaran

### Loyalty
- `GET /loyalty` - View loyalty points & tier
- `POST /loyalty/redeem` - Tukar poin

### Webhook
- `POST /webhook/xendit` - Webhook dari Xendit

## Alur Top-Up

1. User klik "Top Up"
2. Pilih nominal atau input custom
3. Sistem create pending transaction
4. Xendit invoice dibuat dengan external_id
5. User diarahkan ke halaman pembayaran Xendit
6. Setelah pembayaran berhasil:
   - Status transaksi berubah ke "completed"
   - Saldo wallet bertambah
   - Poin loyalitas otomatis dihitung & ditambahkan
   - User diarahkan ke halaman sukses

## Alur Loyalty Points

1. **Earning Points**: Setiap top-up berhasil, user mendapat poin (1 poin = Rp 1.000)
2. **Tier Progression**: Poin yang dikumpulkan menentukan tier user
   - Bronze: 0+ points
   - Silver: 5.000+ points
   - Gold: 10.000+ points
   - Platinum: 25.000+ points
   - Diamond: 50.000+ points
3. **Tier Benefits**: Setiap tier memiliki benefit berbeda (cashback %, diskon %)
4. **Redeem Points**: User bisa menukar poin dengan rewards

## Integrasi dengan KELOMPOK6

Microservice ini menggunakan **database yang sama** dengan KELOMPOK6 (`produk_kaleng`), sehingga:
- Data user tersinkronisasi
- Saldo wallet bisa diakses dari kedua aplikasi
- Transaksi tercatat di satu database

### Database Sharing Strategy
- Table `users` digunakan bersama
- Table `wallets`, `wallet_transactions`, `loyalty_points`, `loyalty_transactions` khusus untuk microservice ini
- Foregin key ke users table untuk integrasi

## Payment Gateway - Xendit

### Konfigurasi Xendit
Xendit digunakan untuk memproses pembayaran top-up wallet.

**API Flow:**
1. Create Invoice → GET invoice URL
2. User bayar di Xendit
3. Xendit kirim webhook callback
4. Sistem verifikasi & update status transaksi
5. Saldo & poin diupdate

### Webhook Xendit
- Endpoint: `/webhook/xendit`
- Token Verification: Header `X-Callback-Token`
- Status Update: Dari PAID status

## Google OAuth

### Konfigurasi
- Client ID & Secret disimpan di `.env`
- Redirect URI: `http://localhost/auth/google/callback`

### Flow
1. User klik "Login dengan Google"
2. Redirect ke Google OAuth
3. Setelah authorize, Google redirect ke callback
4. System check/create user
5. Auto login & redirect

## Troubleshooting

### Database Connection Error
- Pastikan MySQL running di port 3307
- Verifikasi credential di `.env`

### Google OAuth Error
- Pastikan Client ID & Secret valid
- Redirect URI harus match dengan Google Console

### Xendit Payment Error
- Verifikasi API Key di `.env`
- Check webhook callback token

### Session Error
- Clear session: `php artisan tinker` → `Cache::flush()`
- Ensure SESSION_DRIVER=database di `.env`

## Development Notes

### Folder Structure
```
canned-wallet/
├── app/
│   ├── Http/Controllers/
│   │   ├── Auth/
│   │   ├── DashboardController.php
│   │   ├── WalletController.php
│   │   └── LoyaltyController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Wallet.php
│   │   ├── WalletTransaction.php
│   │   ├── LoyaltyPoint.php
│   │   └── LoyaltyTransaction.php
│   └── Services/
│       └── XenditService.php
├── database/migrations/
│   ├── *_create_wallets_table.php
│   ├── *_create_wallet_transactions_table.php
│   ├── *_create_loyalty_points_table.php
│   └── *_create_loyalty_transactions_table.php
├── resources/views/
│   ├── auth/
│   ├── dashboard/
│   ├── wallet/
│   ├── loyalty/
│   └── partials/
└── routes/web.php
```

### Model Relationships
- User → Wallet (one-to-one)
- User → WalletTransactions (one-to-many)
- User → LoyaltyPoints (one-to-one)
- LoyaltyPoints → LoyaltyTransactions (one-to-many)

## Future Enhancements

- [ ] Admin Dashboard
- [ ] Transaction Export (PDF/CSV)
- [ ] Email Notifications
- [ ] SMS Notifications
- [ ] Batch Processing
- [ ] Advanced Analytics
- [ ] Refund Management
- [ ] Multi-currency Support

## Security Considerations

1. **API Security**
   - Validate all input
   - Use CSRF tokens
   - Rate limiting on endpoints
   - Log all transactions

2. **Payment Security**
   - Verify Xendit webhook token
   - Encrypt sensitive data
   - Use HTTPS in production
   - Validate amounts server-side

3. **Data Protection**
   - Hash passwords
   - Encrypt sensitive data
   - Backup database regularly
   - Monitor suspicious activities

## Support & Contact

Untuk pertanyaan atau support, hubungi tim development:
- Email: support@cannedwallet.com
- Documentation: [Link ke dokumentasi lengkap]

## License

MIT License - See LICENSE file for details
