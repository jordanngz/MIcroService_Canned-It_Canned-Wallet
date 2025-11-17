<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        'total_topup',
        'total_spent',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'total_topup' => 'decimal:2',
        'total_spent' => 'decimal:2',
    ];

    /**
     * Get the user that owns the wallet.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the transactions for the wallet (via user relationship).
     */
    public function transactions()
    {
        return $this->hasManyThrough(
            WalletTransaction::class,
            User::class,
            'id',           // Foreign key on users table
            'user_id',      // Foreign key on wallet_transactions table
            'user_id',      // Local key on wallets table
            'id'            // Local key on users table
        );
    }

    /**
     * Get formatted balance for display
     */
    public function getFormattedBalanceAttribute()
    {
        return 'Rp ' . number_format((float) $this->balance, 0, ',', '.');
    }

    /**
     * Atomically add balance to the wallet and record a completed transaction.
     *
     * @param  float  $amount
     * @param  string|null  $description
     * @param  string|null  $referenceId
     * @return $this
     */
    public function addBalance(float $amount, ?string $description = null, ?string $referenceId = null)
    {
        return DB::transaction(function () use ($amount, $description, $referenceId) {
            // Reload and lock row to avoid race conditions
            $wallet = static::where('id', $this->id)->lockForUpdate()->first();

            $before = (float) $wallet->balance;
            $wallet->balance = $before + $amount;
            $wallet->total_topup = (float) $wallet->total_topup + $amount;
            $wallet->save();

            WalletTransaction::create([
                'user_id' => $wallet->user_id,
                'type' => 'topup',
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $wallet->balance,
                'description' => $description,
                'reference_id' => $referenceId,
                'payment_method' => null,
                'status' => 'completed',
            ]);

            return $wallet;
        });
    }

    /**
     * Atomically add balance to the wallet WITHOUT creating a new transaction.
     * Used for topup confirmation when transaction already exists.
     *
     * @param  float  $amount
     * @return $this
     */
    public function addBalanceWithoutTransaction(float $amount)
    {
        return DB::transaction(function () use ($amount) {
            // Reload and lock row to avoid race conditions
            $wallet = static::where('id', $this->id)->lockForUpdate()->first();

            $wallet->balance = (float) $wallet->balance + $amount;
            $wallet->total_topup = (float) $wallet->total_topup + $amount;
            $wallet->save();

            return $wallet;
        });
    }
}
