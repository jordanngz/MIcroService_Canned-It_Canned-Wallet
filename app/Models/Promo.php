<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Promo extends Model
{
    use HasFactory;

    protected $table = 'promos';

    protected $fillable = [
        'code',
        'name',
        'description',
        'discount_type',
        'discount_value',
        'required_points',
        'benefit_type',
        'max_usage',
        'usage_count',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'required_points' => 'integer',
    ];

    /**
     * Relationship: Promo has many User Vouchers
     */
    public function userVouchers()
    {
        return $this->hasMany(UserVoucher::class);
    }

    /**
     * Get formatted discount display
     */
    public function getFormattedDiscount()
    {
        if ($this->discount_type === 'fixed') {
            return 'Rp ' . number_format($this->discount_value, 0, ',', '.');
        }
        return $this->discount_value . '%';
    }

    /**
     * Check if promo is still active (not expired)
     */
    public function isValid(): bool
    {
        return $this->is_active &&
               now()->isBetween($this->start_date, $this->end_date);
    }

    /**
     * Check if promo can still be used (not reached max usage)
     */
    public function canBeUsed(): bool
    {
        if ($this->max_usage === 0) {
            return true; // Unlimited usage
        }
        return $this->usage_count < $this->max_usage;
    }

    /**
     * Calculate discount amount for given price
     */
    public function calculateDiscount(float $amount): float
    {
        if ($this->discount_type === 'fixed') {
            $discount = $this->discount_value;
            // Ensure discount doesn't exceed original amount
            return min($discount, $amount);
        }

        // Percentage-based discount
        return ($amount * $this->discount_value) / 100;
    }

    /**
     * Increment usage count
     */
    public function incrementUsage(): void
    {
        $this->increment('usage_count');
    }

    /**
     * Get active promos
     */
    public static function active()
    {
        // Return a query builder so callers can chain additional clauses (order, paginate, etc.)
        return static::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now());
    }
}
