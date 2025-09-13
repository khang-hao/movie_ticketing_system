<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_vouchers', function (Blueprint $table) {
            $table->id();

            // Link to user
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Link to discount
            $table->foreignId('discount_id')->constrained('discounts')->cascadeOnDelete();

            // Voucher info
            $table->timestamp('claimed_at')->nullable();
            $table->enum('status', ['active','used','expired'])->default('active');
            $table->timestamp('used_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_vouchers');
    }
};
