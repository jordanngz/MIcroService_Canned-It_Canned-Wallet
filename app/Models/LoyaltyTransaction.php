<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoyaltyTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'loyalty_point_id',
        'type',
        'points',
        'description',
        'balance_before',
        'balance_after',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the loyalty point that owns the transaction.
     */
    public function loyaltyPoint()
    {
        return $this->belongsTo(LoyaltyPoint::class);
    }

    /**
     * Get type label in Indonesian
     */
    public function getTypeLabelAttribute()
    {
        return match ($this->type) {
            'earn' => 'Kumpul Poin',
            'redeem' => 'Tukar Poin',
            default => 'Tidak Diketahui',
        };
    }
}
