<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoyaltyPoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_points',
        'earned_points',
        'redeemed_points',
        'current_tier',
    ];

    protected $casts = [
        'total_points' => 'integer',
        'earned_points' => 'integer',
        'redeemed_points' => 'integer',
    ];

    /**
     * Get the user that owns the loyalty points.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the loyalty transactions
     */
    public function transactions()
    {
        return $this->hasMany(LoyaltyTransaction::class);
    }

    /**
     * Add points to the loyalty account
     *
     * @param  int  $points
     * @param  string  $description
     * @return void
     */
    public function addPoints(int $points, string $description = 'Earn Points')
    {
        $this->total_points += $points;
        $this->earned_points += $points;
        $this->save();

        LoyaltyTransaction::create([
            'loyalty_point_id' => $this->id,
            'type' => 'earn',
            'points' => $points,
            'description' => $description,
            'balance_before' => $this->total_points - $points,
            'balance_after' => $this->total_points,
        ]);
    }

    /**
     * Redeem points from the loyalty account
     *
     * @param  int  $points
     * @param  string  $description
     * @return boolean
     */
    public function redeemPoints(int $points, string $description = 'Redeem Points'): bool
    {
        if ($this->total_points < $points) {
            return false;
        }

        $this->total_points -= $points;
        $this->redeemed_points += $points;
        $this->save();

        LoyaltyTransaction::create([
            'loyalty_point_id' => $this->id,
            'type' => 'redeem',
            'points' => $points,
            'description' => $description,
            'balance_before' => $this->total_points + $points,
            'balance_after' => $this->total_points,
        ]);

        return true;
    }

    /**
     * Get tier name based on earned points
     *
     * @return string
     */
    public function getTierName(): string
    {
        return match (true) {
            $this->earned_points >= 50000 => 'Diamond',
            $this->earned_points >= 25000 => 'Platinum',
            $this->earned_points >= 10000 => 'Gold',
            $this->earned_points >= 5000 => 'Silver',
            default => 'Bronze',
        };
    }

    /**
     * Get tier benefits
     *
     * @return array
     */
    public function getTierBenefits(): array
    {
        return match ($this->getTierName()) {
            'Diamond' => ['cashback' => 10, 'discount' => 15, 'priority_support' => true],
            'Platinum' => ['cashback' => 8, 'discount' => 12, 'priority_support' => true],
            'Gold' => ['cashback' => 6, 'discount' => 10, 'priority_support' => false],
            'Silver' => ['cashback' => 4, 'discount' => 5, 'priority_support' => false],
            default => ['cashback' => 2, 'discount' => 0, 'priority_support' => false],
        };
    }
}
