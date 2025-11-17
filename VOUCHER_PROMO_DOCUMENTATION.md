# Sistem Voucher & Promo - Dokumentasi Lengkap

## 📋 Daftar Isi
1. [Pengenalan Sistem](#pengenalan-sistem)
2. [Database Schema](#database-schema)
3. [Model & Relationships](#model--relationships)
4. [Controller Logic](#controller-logic)
5. [Views & UI](#views--ui)
6. [Voucher Code Generation](#voucher-code-generation)
7. [Discount Logic](#discount-logic)
8. [Usage Examples](#usage-examples)
9. [API Endpoints](#api-endpoints)

---

## 🎯 Pengenalan Sistem

### Fitur Utama

#### 1. **Promo Management**
- Admin dapat membuat promo dengan diskon fixed atau percentage
- Setiap promo memiliki periode aktif (start_date - end_date)
- Dapat membatasi jumlah pengguna yang dapat menggunakan promo
- Tracking penggunaan promo secara real-time

#### 2. **Voucher System**
- Setiap pengguna dapat mengklaim promo dan mendapat unique voucher code
- Voucher code 8 karakter random dan unik per pengguna per promo
- Status voucher: Active, Used, Expired
- Otomatis tracking kapan voucher digunakan

#### 3. **Discount Calculation**
- Dua tipe diskon:
  - **Fixed**: Potongan nominal tetap (Rp X)
  - **Percentage**: Potongan persentase (X%)
- Discount tidak bisa melebihi nominal awal
- Integrasi seamless dengan top-up wallet

---

## 💾 Database Schema

### Tabel `promos`
```sql
CREATE TABLE promos (
    id BIGINT PRIMARY KEY,
    code VARCHAR(255) UNIQUE,
    name VARCHAR(255),
    description TEXT,
    discount_type ENUM('fixed', 'percentage'),
    discount_value DECIMAL(15,2),
    max_usage INT DEFAULT 0,          -- 0 = unlimited
    usage_count INT DEFAULT 0,         -- Current usage
    start_date DATETIME,
    end_date DATETIME,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    INDEX (code),
    INDEX (is_active),
    INDEX (start_date),
    INDEX (end_date)
);
```

### Tabel `user_vouchers`
```sql
CREATE TABLE user_vouchers (
    id BIGINT PRIMARY KEY,
    user_id BIGINT FOREIGN KEY,
    promo_id BIGINT FOREIGN KEY,
    voucher_code VARCHAR(255) UNIQUE,
    used_at DATETIME NULLABLE,
    expired_at DATETIME,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    INDEX (user_id),
    INDEX (promo_id),
    INDEX (voucher_code),
    INDEX (used_at),
    INDEX (expired_at)
);
```

---

## 🏗️ Model & Relationships

### Promo Model

```php
class Promo extends Model {
    // Relationships
    public function userVouchers() // 1:M
    
    // Helper Methods
    public function isValid()           // Cek promo belum expired
    public function canBeUsed()         // Cek kuota belum habis
    public function calculateDiscount() // Hitung diskon untuk amount
    public function incrementUsage()    // Increment usage count
    public function getFormattedDiscount() // Format display diskon
    
    // Scopes
    public static function active()     // Get active promos only
}
```

### UserVoucher Model

```php
class UserVoucher extends Model {
    // Relationships
    public function user()      // BelongsTo User
    public function promo()     // BelongsTo Promo
    
    // Status Checkers
    public function isActive()   // Not used && not expired
    public function isUsed()     // Check used_at not null
    public function isExpired()  // Check expired_at < now
    
    // Operations
    public function markAsUsed() // Set used_at & increment promo usage
    
    // Scopes (User-based)
    public static function activeForUser($userId)
    public static function usedForUser($userId)
    public static function expiredForUser($userId)
}
```

### User Model Enhancement

```php
class User extends Authenticatable {
    // New Relationship
    public function userVouchers() // 1:M HasMany
}
```

---

## 🎮 Controller Logic

### PromoController

**Public Methods:**

1. **`index()`** - Display semua active promos dengan pagination
   - Input: GET request
   - Output: View 'promo.index' dengan list promos
   - Fitur: Menandai voucher yang sudah diklaim user

2. **`show($promo)`** - Detail single promo
   - Input: Promo model
   - Output: View 'promo.show'
   - Validasi: Cek promo masih valid

3. **`claim(Request $request, Promo $promo)`** - AJAX claim promo
   - Input: POST JSON request dengan promo_id
   - Output: JSON response dengan voucher details
   - Validasi:
     - Promo harus valid (tidak expired)
     - Kuota harus tersedia
     - User tidak boleh punya voucher active untuk promo yang sama
   - Response Success:
     ```json
     {
       "success": true,
       "voucher": {
         "code": "ABC12345",
         "promo_name": "Promo Name",
         "discount": "Rp 50.000"
       }
     }
     ```

4. **`search(Request $request)`** - Search promos
   - Input: Query parameter 'q'
   - Output: Filtered promo list

**Helper Methods:**

- **`generateVoucherCode($promoId)`** - Generate unique 8-char code
  - Algoritma: Str::random(8) + uniqueness check
  - Ensures: No duplicate across all vouchers

### VoucherController

**Public Methods:**

1. **`index()`** - Display user's all vouchers dengan tabs
   - Active vouchers
   - Used vouchers
   - Expired vouchers

2. **`getAvailable()`** - AJAX get active vouchers
   - Output: JSON array dengan voucher details
   - Gunakan: Untuk populate dropdown di topup form

3. **`validate(Request $request)`** - AJAX validate voucher code
   - Input:
     ```json
     {
       "voucher_code": "ABC12345",
       "amount": 500000
     }
     ```
   - Output:
     ```json
     {
       "valid": true,
       "discount_amount": 50000,
       "final_amount": 450000
     }
     ```
   - Validasi:
     - Voucher exists & belongs to user
     - Not already used
     - Not expired
     - Calculate discount

---

## 🎨 Views & UI

### 1. **Promo Index** (`resources/views/promo/index.blade.php`)
- Grid display dengan card per promo
- Menampilkan:
  - Nama & deskripsi promo
  - Tipe dan nilai diskon
  - Status validity
  - Tombol claim (AJAX)
- Filter & search functionality
- Pagination

### 2. **Voucher Index** (`resources/views/voucher/index.blade.php`)
- Tab navigation:
  - **Active**: Voucher siap pakai
  - **Used**: Voucher yang sudah digunakan
  - **Expired**: Voucher kadaluarsa
- Per voucher card menampilkan:
  - Diskon value
  - Voucher code (copy button)
  - Promo name & description
  - Status dengan color coding
  - Tanggal berlaku/kadaluarsa
- JavaScript untuk copy to clipboard

### 3. **Topup Form Integration**
- Dropdown selector untuk memilih voucher
- Real-time calculation:
  ```
  Nominal Top-Up:    Rp 500.000
  - Diskon Voucher:  - Rp 50.000
  ──────────────────────────────
  Total Pembayaran:  Rp 450.000
  ```
- Display new balance setelah diskon diterapkan
- Validation untuk memastikan final amount valid

---

## 🔐 Voucher Code Generation

### Algoritma

```php
private function generateVoucherCode($promoId): string
{
    do {
        // Generate 8 random uppercase characters
        $code = strtoupper(Str::random(8));
        
        // Check if code already exists
        $exists = UserVoucher::where('voucher_code', $code)->exists();
    } while ($exists);

    return $code;
}
```

### Format & Characteristics
- **Length**: 8 karakter
- **Format**: Uppercase letters A-Z + numbers 0-9
- **Uniqueness**: Database-level unique constraint
- **Readability**: User-friendly untuk copy/paste

### Example Codes
```
ABC12345
XYZ98765
PROMO001
DISC5000
```

---

## 💰 Discount Logic

### Fixed Discount (Rp-based)
```php
// Example: Diskon Rp 50.000
$discount = $promo->discount_value;  // 50000
$finalAmount = $originalAmount - $discount;

// Validation: Discount tidak bisa > original amount
if ($discount > $originalAmount) {
    $discount = $originalAmount;
    $finalAmount = 0;
}
```

### Percentage Discount (%-based)
```php
// Example: Diskon 15%
$discount = ($originalAmount * $promo->discount_value) / 100;
$finalAmount = $originalAmount - $discount;

// Calculation:
// Rp 500.000 * 15% = Rp 75.000 diskon
// Final: Rp 500.000 - Rp 75.000 = Rp 425.000
```

### Integration dengan Wallet Topup

```php
// In WalletController@storeTopup()
if ($request->has('voucher_id')) {
    $userVoucher = $user->userVouchers()->find($voucherId);
    $discount = $userVoucher->promo->calculateDiscount($amount);
    $finalAmount = $amount - $discount;
    
    // Create Xendit invoice dengan final amount (setelah diskon)
    $result = $this->xenditService->createTopupInvoice($user, $finalAmount);
}

// On payment success
$userVoucher->markAsUsed(); // Set used_at & increment promo usage
```

### Points Calculation (Loyalty)
```
// Poin dihitung dari nominal ASLI, bukan final amount
$pointsEarned = intval($originalAmount / 1000);

// Example:
// Nominal: Rp 500.000, Diskon: Rp 50.000
// Pembayaran: Rp 450.000
// Tapi Poin: 500 (bukan 450)
```

---

## 📝 Usage Examples

### User Flow: Claim Promo & Topup dengan Voucher

#### Step 1: User Lihat Promo List
```
GET /promo
Response: Render promo/index.blade.php dengan:
- List semua active promos
- Tombol "Claim" untuk setiap promo
```

#### Step 2: User Klaim Promo (AJAX)
```javascript
POST /promo/{promoId}/claim
Response JSON:
{
  "success": true,
  "voucher": {
    "code": "ABC12345",
    "promo_name": "Selamat Datang",
    "discount": "10%"
  }
}
```

#### Step 3: User Lihat Voucher Aktif
```
GET /voucher
Response: Render voucher/index.blade.php dengan:
- Tabs: Active, Used, Expired
- Kartu per voucher dengan code & copy button
```

#### Step 4: User Topup dengan Voucher
```html
<!-- Form di wallet/topup.blade.php -->
<form action="{{ route('wallet.topup.store') }}" method="POST">
  <input type="number" name="amount" value="500000">
  
  <select name="voucher_id">
    <option value="">-- Tanpa Voucher --</option>
    @foreach($userVouchers as $voucher)
      <option value="{{ $voucher->id }}"
              data-discount-type="{{ $voucher->promo->discount_type }}"
              data-discount-value="{{ $voucher->promo->discount_value }}">
        {{ $voucher->voucher_code }} - {{ $voucher->promo->name }}
      </option>
    @endforeach
  </select>
</form>
```

#### Step 5: Real-time Calculation (JavaScript)
```javascript
// Ketika user select voucher:
const discount = calculateDiscount(amount, discountType, discountValue);
const finalAmount = amount - discount;
const newBalance = currentBalance + finalAmount;

// Update display:
// Total Pembayaran: Rp 450.000
// Saldo Setelah: Rp 1.450.000
```

#### Step 6: Payment Processing
```php
// WalletController@storeTopup()
$transaction = WalletTransaction::create([
    'amount' => 500000,  // Original amount
    'description' => 'Top-up wallet (dengan voucher: ABC12345)'
]);

// Redirect ke Xendit dengan finalAmount (450000)
return redirect($xenditInvoiceUrl);
```

#### Step 7: Payment Success
```php
// WalletController@paymentSuccess()
$transaction->update(['status' => 'completed']);
$wallet->addBalanceWithoutTransaction(500000); // Add original amount!
$userVoucher->markAsUsed();  // Update voucher status
$loyaltyPoints->addPoints(500);  // 500.000 / 1.000 = 500 poin
```

---

## 🔗 API Endpoints

### Promo Endpoints

| Method | Route | Middleware | Return |
|--------|-------|-----------|--------|
| GET | `/promo` | auth | View (Promo List) |
| GET | `/promo/{id}` | auth | View (Promo Detail) |
| POST | `/promo/{id}/claim` | auth | JSON (Voucher) |
| GET | `/promo/search?q=keyword` | auth | View (Search Result) |

### Voucher Endpoints

| Method | Route | Middleware | Return |
|--------|-------|-----------|--------|
| GET | `/voucher` | auth | View (Voucher List) |
| GET | `/voucher/available` | auth | JSON (Active Vouchers) |
| POST | `/voucher/validate` | auth | JSON (Validation) |

### Voucher Validation Endpoint Details

**Request:**
```json
POST /voucher/validate
Content-Type: application/json

{
  "voucher_code": "ABC12345",
  "amount": 500000
}
```

**Success Response (200):**
```json
{
  "valid": true,
  "voucher_id": 1,
  "promo_id": 5,
  "discount_type": "fixed",
  "discount_value": 50000,
  "original_amount": 500000,
  "discount_amount": 50000,
  "final_amount": 450000
}
```

**Error Response (404/400):**
```json
{
  "valid": false,
  "message": "Voucher tidak ditemukan"
}
```

---

## 🧪 Testing Checklist

- [ ] Buat promo dengan diskon fixed
- [ ] Buat promo dengan diskon percentage
- [ ] Klaim promo → generate unique code
- [ ] Lihat active vouchers di halaman voucher
- [ ] Copy voucher code ke clipboard
- [ ] Topup dengan memilih voucher
- [ ] Real-time discount calculation
- [ ] Diskon diterapkan ke payment
- [ ] Voucher status berubah jadi "Used" setelah payment
- [ ] Tidak bisa pakai voucher 2x
- [ ] Tidak bisa pakai expired voucher
- [ ] Poin loyalty dihitung dari nominal asli
- [ ] Promo kuota tidak bisa terlampaui

---

## 📊 Database Query Examples

### Get All Active Vouchers for User
```php
$vouchers = UserVoucher::activeForUser(auth()->id());
```

### Validate Voucher Before Topup
```php
$voucher = UserVoucher::where('user_id', auth()->id())
    ->where('voucher_code', $code)
    ->whereNull('used_at')
    ->where('expired_at', '>', now())
    ->with('promo')
    ->first();
```

### Get Active Promos for Display
```php
$promos = Promo::active()
    ->where('can_be_used', true)
    ->latest()
    ->paginate(12);
```

---

## 🔄 Migration & Setup

### Step 1: Run Migrations
```bash
php artisan migrate
```

Akan create:
- `promos` table
- `user_vouchers` table

### Step 2: Seed Test Data
```bash
php artisan db:seed --class=PromoSeeder
```

Akan create 6 sample promos:
- WELCOME10 (10%)
- PAYDAY50 (Rp 50.000)
- LOYAL15 (15%)
- JUMBO25 (Rp 100.000)
- REFER20 (20%)
- FLASH5 (5%)

### Step 3: Test Routes

```bash
# Access promo list
http://localhost:8000/promo

# Access my vouchers
http://localhost:8000/voucher

# Topup dengan voucher
http://localhost:8000/wallet/topup
```

---

## 🚨 Error Handling

### Voucher Invalid Cases

1. **Voucher Not Found**
   - Status: 404
   - Message: "Voucher tidak ditemukan"

2. **Voucher Already Used**
   - Status: 400
   - Message: "Voucher sudah digunakan"

3. **Voucher Expired**
   - Status: 400
   - Message: "Voucher sudah kadaluarsa"

4. **Promo Kuota Habis**
   - Status: 400
   - Message: "Kuota promo sudah habis"

5. **User Already Has Active Voucher for Promo**
   - Status: 400
   - Message: "Anda sudah memiliki voucher untuk promo ini"

---

## 📈 Future Enhancements

1. **Admin Dashboard**
   - Create/Edit promo
   - View usage statistics
   - Set expiry dates automatically
   - Track conversion rates

2. **Referral System**
   - Track referral vouchers
   - Auto-generate referral codes
   - Commission tracking

3. **Time-Based Promos**
   - Flash sales (specific hours)
   - Peak hour discounts
   - Seasonal promotions

4. **User Segmentation**
   - Target promos ke user groups
   - VIP member exclusive vouchers
   - First-time user special offers

5. **Analytics**
   - Most used promo reports
   - User redemption patterns
   - Revenue impact analysis

---

## 📚 Related Files

**Models:**
- `app/Models/Promo.php`
- `app/Models/UserVoucher.php`
- `app/Models/User.php` (updated)

**Controllers:**
- `app/Http/Controllers/PromoController.php`
- `app/Http/Controllers/VoucherController.php`
- `app/Http/Controllers/WalletController.php` (updated)

**Views:**
- `resources/views/promo/index.blade.php`
- `resources/views/voucher/index.blade.php`
- `resources/views/wallet/topup.blade.php` (updated)

**Migrations:**
- `database/migrations/*_create_promos_table.php`
- `database/migrations/*_create_user_vouchers_table.php`

**Seeders:**
- `database/seeders/PromoSeeder.php`
- `database/seeders/DatabaseSeeder.php` (updated)

**Routes:**
- `routes/web.php` (updated)

---

**Last Updated**: November 17, 2025  
**Status**: ✅ Production Ready
