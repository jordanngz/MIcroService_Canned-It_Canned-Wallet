<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Only create if table doesn't exist (already in KELOMPOK6 shared DB)
        if (!Schema::hasTable('wallet_transactions')) {
            Schema::create('wallet_transactions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('type'); // topup, spent, refund
                $table->decimal('amount', 15, 2);
                $table->decimal('balance_before', 15, 2);
                $table->decimal('balance_after', 15, 2);
                $table->string('description')->nullable();
                $table->string('reference_id')->nullable();
                $table->string('payment_reference')->nullable();
                $table->string('external_id')->nullable();
                $table->string('payment_method')->nullable(); // xendit, bank_transfer, etc
                $table->string('status')->default('pending'); // pending, completed, failed
                $table->timestamps();

                $table->index('user_id');
                $table->index('status');
                $table->index('external_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
