<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Some environments created wallet_transactions.type as enum previously.
        // Ensure it's a VARCHAR to accept new types like 'cashback'.
        DB::statement("ALTER TABLE `wallet_transactions` MODIFY `type` VARCHAR(50) NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to a generic enum if desired. We'll convert back to VARCHAR in down too,
        // as previous enum values may vary across installations. Keep as VARCHAR to be safe.
        DB::statement("ALTER TABLE `wallet_transactions` MODIFY `type` VARCHAR(50) NOT NULL");
    }
};
