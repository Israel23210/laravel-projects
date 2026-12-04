<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('currency', 3)->default('NGN');
            $table->string('payment_reference')->nullable()->unique();
            $table->string('paystack_transaction_id')->nullable();
            $table->string('payment_status', 30)->default('unpaid');
            $table->timestamp('paid_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['payment_reference']);
            $table->dropColumn(['currency', 'payment_reference', 'paystack_transaction_id', 'payment_status', 'paid_at']);
        });
    }
};
