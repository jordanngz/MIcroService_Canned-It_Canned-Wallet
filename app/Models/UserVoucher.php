<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserVoucher extends Model
{
    use HasFactory;

    protected $table = 'user_vouchers';

    protected $fillable = [
        'user_id',
        'promo_id',
        'voucher_code',
        'used_at',
        'expired_at',
    ];

    protected $casts = [
        'used_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    /**
     * Relationship: UserVoucher belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: UserVoucher belongs to Promo
     */
    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }

    /**
     * Check if voucher is still active (not used and not expired)
     */
    public function isActive(): bool
    {
        return is_null($this->used_at) && $this->expired_at->isFuture();
    }

    /**
     * Check if voucher has been used
     */
    public function isUsed(): bool
    {
        return !is_null($this->used_at);
    }

    /**
     * Check if voucher is expired
     */
    public function isExpired(): bool
    {
        return $this->expired_at->isPast();
    }

    /**
     * Mark voucher as used
     */
    public function markAsUsed(): void
    {
        $this->update(['used_at' => now()]);
        $this->promo->incrementUsage();
    }

    /**
     * Get all active vouchers for a user
     */
    public static function activeForUser($userId)
    {
        return static::where('user_id', $userId)
            ->whereNull('used_at')
            ->where('expired_at', '>', now())
            ->with('promo')
            ->get();
    }

    /**
     * Get all used vouchers for a user
     */
    public static function usedForUser($userId)
    {
        return static::where('user_id', $userId)
            ->whereNotNull('used_at')
            ->with('promo')
            ->latest('used_at')
            ->get();
    }

    /**
     * Get all expired vouchers for a user
     */
    public static function expiredForUser($userId)
    {
        return static::where('user_id', $userId)
            ->where('expired_at', '<=', now())
            ->with('promo')
            ->latest('expired_at')
            ->get();
    }
}
