<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('prompterpayments')) {
            Schema::create('prompterpayments', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email');
                $table->string('phone');
                $table->decimal('amount', 10, 2);
                $table->string('razorpay_payment_id')->nullable();
                $table->string('order_id')->nullable();
                $table->boolean('status')->default(0); // 0 = Pending, 1 = Success
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('prompterpayments');
    }
};
