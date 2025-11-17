# 🚀 Canned Wallet - Quick Start & Deployment Guide

## 📦 Prerequisites

```bash
✅ PHP 8.2+
✅ MySQL 5.7+ (running di port 3307)
✅ Composer
✅ Node.js & npm
✅ Git
```

---

## ⚡ Quick Start (5 menit)

### 1. Install Dependencies
```bash
cd canned-wallet
composer install
npm install
```

### 2. Setup Environment
```bash
# File .env sudah dikonfigurasi:
# - APP_URL=http://localhost:3000
# - DB_PORT=3307 (shared dengan KELOMPOK6)
# - Google OAuth configured
# - Xendit payment configured
```

### 3. Generate App Key
```bash
php artisan key:generate
```

### 4. Run Database Setup
```bash
# Note: Wallets table sudah exist di KELOMPOK6
# Hanya create loyalty & promo tables
php artisan migrate
```

### 5. Seed Test Data
```bash
# Create sample promos (WELCOME10, PAYDAY50, dll)
php artisan db:seed
```

### 6. Build Assets
```bash
npm run build
```

### 7. Start Development Server (Port 3000)
```bash
php artisan serve --port=3000
```

**Access**: `http://localhost:3000`

---

## 🌐 Deployment (Port 3000)

### Option 1: PHP Built-in Server
```bash
php artisan serve --port=3000 --host=0.0.0.0
```
- ✅ Simple & quick
- ❌ Not for production
- 📍 Development only

### Option 2: Apache/Nginx (Production)

#### Apache Setup
```apache
# /etc/apache2/sites-available/canned-wallet.conf
<VirtualHost *:3000>
    ServerName localhost
    ServerAlias localhost
    DocumentRoot /path/to/canned-wallet/public

    <Directory /path/to/canned-wallet/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```

#### Nginx Setup
```nginx
# /etc/nginx/sites-available/canned-wallet
server {
    listen 3000;
    server_name localhost;
    root /path/to/canned-wallet/public;
    index index.php index.html;

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
}
```

### Option 3: Docker (Recommended)

#### Create `Dockerfile`
```dockerfile
FROM php:8.2-fpm
WORKDIR /app

# Install dependencies
RUN apt-get update && apt-get install -y \
    libpng-dev libjpeg-dev libfreetype6-dev \
    mysql-client git curl \
    && docker-php-ext-configure gd \
    && docker-php-ext-install gd pdo pdo_mysql

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy app
COPY . .
RUN composer install --no-dev
RUN npm install && npm run build

# Permissions
RUN chown -R www-data:www-data /app/storage /app/bootstrap/cache

EXPOSE 3000
CMD ["php", "-S", "0.0.0.0:3000", "-t", "public"]
```

#### Run Docker
```bash
docker build -t canned-wallet .
docker run -p 3000:3000 \
  -e DB_HOST=host.docker.internal \
  -e DB_PORT=3307 \
  canned-wallet
```

---

## 🔐 Production Checklist

Before deploying to production:

```bash
# 1. Update .env
APP_ENV=production
APP_DEBUG=false

# 2. Generate secure app key
php artisan key:generate

# 3. Create storage symlink
php artisan storage:link

# 4. Clear caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Run migrations
php artisan migrate --force

# 6. Set permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# 7. Enable HTTPS
# Configure SSL certificate & update APP_URL

# 8. Setup monitoring
# - Error logging
# - Performance monitoring
# - Database backups
```

---

## 📊 Environment Variables Reference

```env
# App Config
APP_NAME=Canned Wallet
APP_ENV=local|production
APP_DEBUG=true|false
APP_URL=http://localhost:3000

# Database (Shared with KELOMPOK6)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=produk_kaleng
DB_USERNAME=root
DB_PASSWORD=

# Session & Cache
SESSION_DRIVER=database
CACHE_STORE=database

# Google OAuth
GOOGLE_CLIENT_ID=<your-client-id>
GOOGLE_CLIENT_SECRET=<your-secret>
GOOGLE_REDIRECT_URI=http://localhost:3000/auth/google/callback

# Xendit Payment
XENDIT_SECRET_KEY=<your-secret-key>
XENDIT_PUBLIC_KEY=<your-public-key>
XENDIT_CALLBACK_TOKEN=<your-callback-token>
XENDIT_IS_PRODUCTION=false|true
```

---

## 🧪 Testing

### Test Login
```
Email: test@example.com
Password: password

URL: http://localhost:3000/login
```

### Test Promo & Voucher
```
1. Go to: http://localhost:3000/promo
2. Click "Ambil Voucher" on any promo
3. Get unique voucher code
4. Go to: http://localhost:3000/wallet/topup
5. Select nominal & voucher
6. See real-time discount calculation
```

### Test Topup
```
1. Select nominal: Rp 500.000
2. Select payment method
3. Choose voucher (optional)
4. Click "Lanjut ke Pembayaran"
5. Redirect to Xendit
6. Confirm payment (test mode)
7. Check balance updated
```

---

## 🔧 Troubleshooting

### Port 3000 Already in Use
```bash
# Find process using port 3000
netstat -ano | findstr :3000

# Kill process (Windows)
taskkill /PID <process-id> /F

# Or use different port
php artisan serve --port=3001
```

### Database Connection Error
```bash
# Check MySQL running on 3307
mysql -h 127.0.0.1 -P 3307 -u root

# Check .env DATABASE variables
cat .env | grep DB_

# Test connection
php artisan tinker
> DB::connection()->getPdo();
```

### Missing Migration Tables
```bash
# Check migrations status
php artisan migrate:status

# Run pending migrations
php artisan migrate

# Rollback & re-run
php artisan migrate:reset
php artisan migrate --seed
```

### Google OAuth Issues
```
Error: Invalid redirect URI

Solution:
1. Go to Google Cloud Console
2. Update OAuth redirect URI
3. Match exactly with GOOGLE_REDIRECT_URI in .env
4. Include http:// and port number
```

### Xendit Payment Issues
```
Error: 401 Unauthorized

Solution:
1. Verify XENDIT_SECRET_KEY in .env
2. Check API key is valid
3. Make sure XENDIT_IS_PRODUCTION matches mode
4. Check callback token matches webhook setup
```

---

## 📈 Performance Optimization

### Enable Caching
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Database Optimization
```sql
-- Add indexes
ALTER TABLE wallet_transactions ADD INDEX idx_user_id (user_id);
ALTER TABLE user_vouchers ADD INDEX idx_user_id (user_id);
ALTER TABLE promos ADD INDEX idx_is_active (is_active);

-- Check slow queries
EXPLAIN SELECT * FROM wallet_transactions WHERE user_id = 1;
```

### Asset Optimization
```bash
# Minify & bundle assets
npm run build

# CSS/JS will be optimized automatically
```

---

## 📝 Common Commands

```bash
# Development
php artisan serve --port=3000          # Start dev server
php artisan tinker                     # Interactive shell
npm run dev                            # Watch assets

# Database
php artisan migrate                    # Run migrations
php artisan db:seed                    # Seed data
php artisan migrate:rollback           # Rollback migrations

# Cache
php artisan cache:clear                # Clear app cache
php artisan config:cache               # Cache config
php artisan view:cache                 # Cache views

# Logs
tail -f storage/logs/laravel.log      # Watch logs
php artisan log:clear                  # Clear logs

# Maintenance
php artisan down                       # Enable maintenance mode
php artisan up                         # Disable maintenance mode
```

---

## 🔗 Important URLs

```
Login: http://localhost:3000/login
Register: http://localhost:3000/register
Dashboard: http://localhost:3000/dashboard
Wallet Topup: http://localhost:3000/wallet/topup
Wallet History: http://localhost:3000/wallet/history
Loyalty: http://localhost:3000/loyalty
Promo: http://localhost:3000/promo
Voucher: http://localhost:3000/voucher
```

---

## 📚 Documentation Files

- **README.md** - Project overview
- **SETUP_GUIDE.md** - Detailed setup instructions
- **IMPLEMENTATION_SUMMARY.md** - Feature documentation
- **VOUCHER_PROMO_DOCUMENTATION.md** - Voucher system docs
- **VOUCHER_PROMO_IMPLEMENTATION_SUMMARY.md** - Quick reference

---

## 💡 Tips & Tricks

### Enable Query Logging
```php
// In routes/web.php or middleware
DB::listen(function($query) {
    \Log::info($query->sql, $query->bindings);
});
```

### Debug Payment Flow
```bash
# Check webhook logs
tail -f storage/logs/laravel.log | grep Xendit

# Check pending transactions
php artisan tinker
> App\Models\WalletTransaction::where('status', 'pending')->get();
```

### Reset Database for Testing
```bash
php artisan migrate:reset
php artisan migrate --seed
```

---

## 🚀 Next Steps

1. ✅ Install & setup (done)
2. ✅ Configure environment (done)
3. ✅ Run migrations & seeds (done)
4. 🔄 Start development server
5. 🔄 Test all features
6. 🔄 Deploy to production
7. 🔄 Monitor & maintain

---

## 📞 Support & Issues

If you encounter issues:

1. Check logs: `storage/logs/laravel.log`
2. Check `.env` configuration
3. Verify database connection
4. Check documentation files
5. Review error messages carefully

---

**Version**: 1.0  
**Last Updated**: November 17, 2025  
**Status**: ✅ Production Ready

Ready to start? Run: `php artisan serve --port=3000` 🚀
