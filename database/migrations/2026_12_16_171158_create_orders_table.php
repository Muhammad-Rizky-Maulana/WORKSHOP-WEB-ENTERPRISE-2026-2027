<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('customer_id');

            $table->dateTime('order_date')
                ->useCurrent()
                ->nullable();

            $table->decimal('total_amount', 12, 2);

            $table->enum('payment_method', [
                'Cash',
                'QRIS',
                'Transfer'
            ])->default('Cash')->nullable();

            $table->enum('payment_status', [
                'Pending',
                'Paid',
                'Failed'
            ])->default('Pending')->nullable();

            $table->enum('status', [
                'Diproses',
                'Selesai',
                'Dibatalkan'
            ])->default('Diproses')->nullable();

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('customer_id')
                ->references('id')
                ->on('customers')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};