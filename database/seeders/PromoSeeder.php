<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $promos = [
            [
                'code' => 'WELCOME10',
                'name' => 'Selamat Datang - Diskon 10%',
                'description' => 'Dapatkan diskon 10% untuk top-up pertama Anda',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'max_usage' => 100,
                'usage_count' => 0,
                'start_date' => now()->subMonths(6),
                'end_date' => now()->addMonths(6),
                'is_active' => true,
            ],
            [
                'code' => 'PAYDAY50',
                'name' => 'Payday Bonus - Rp 50.000',
                'description' => 'Diskon Rp 50.000 untuk setiap top-up minimal Rp 500.000',
                'discount_type' => 'fixed',
                'discount_value' => 50000,
                'max_usage' => 50,
                'usage_count' => 0,
                'start_date' => now()->subMonths(3),
                'end_date' => now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'code' => 'LOYAL15',
                'name' => 'Member Setia - 15% OFF',
                'description' => 'Dapatkan 15% cashback untuk setiap transaksi',
                'discount_type' => 'percentage',
                'discount_value' => 15,
                'max_usage' => 200,
                'usage_count' => 0,
                'start_date' => now()->subMonths(2),
                'end_date' => now()->addMonths(4),
                'is_active' => true,
            ],
            [
                'code' => 'JUMBO25',
                'name' => 'Jumbo Topup - Rp 100.000',
                'description' => 'Dapatkan diskon Rp 100.000 untuk top-up Rp 1.000.000 ke atas',
                'discount_type' => 'fixed',
                'discount_value' => 100000,
                'max_usage' => 30,
                'usage_count' => 0,
                'start_date' => now(),
                'end_date' => now()->addMonths(1),
                'is_active' => true,
            ],
            [
                'code' => 'REFER20',
                'name' => 'Program Referral - 20%',
                'description' => 'Ajak teman dan dapatkan 20% bonus untuk masing-masing referral',
                'discount_type' => 'percentage',
                'discount_value' => 20,
                'max_usage' => 0, // Unlimited
                'usage_count' => 0,
                'start_date' => now()->subMonths(1),
                'end_date' => now()->addMonths(12),
                'is_active' => true,
            ],
            [
                'code' => 'FLASH5',
                'name' => 'Flash Sale - 5%',
                'description' => 'Dapatkan diskon 5% untuk setiap top-up hari ini',
                'discount_type' => 'percentage',
                'discount_value' => 5,
                'max_usage' => 500,
                'usage_count' => 0,
                'start_date' => now(),
                'end_date' => now()->endOfDay(),
                'is_active' => true,
            ],
        ];

        foreach ($promos as $promo) {
            // Use firstOrCreate to prevent duplicate errors in shared database
            Promo::firstOrCreate(
                ['code' => $promo['code']],
                $promo
            );
        }
    }
}
