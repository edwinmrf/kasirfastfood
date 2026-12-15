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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('order_code', 32)->unique();
            $table->uuid('checkout_token');
            $table->string('order_type', 20);
            $table->string('customer_name', 100)->nullable();
            $table->string('payment_method', 20);
            $table->unsignedBigInteger('total_price');
            $table->unsignedBigInteger('paid_amount');
            $table->unsignedBigInteger('change_amount')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'checkout_token']);
            $table->index(['user_id', 'created_at']);
            $table->index(['created_at', 'payment_method']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
